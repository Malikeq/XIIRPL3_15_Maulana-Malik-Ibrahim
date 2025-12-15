<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventMatch;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;

class BookingController extends Controller
{
    protected string $timezone = 'Asia/Jakarta';

    public function __construct()
    {
        // Set Midtrans configuration
        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');
        
        if (empty($serverKey)) {
            Log::error('Midtrans Server Key is not configured. Please check your .env file.');
            throw new \Exception('Midtrans Server Key tidak dikonfigurasi. Silakan periksa file .env');
        }
        
        Config::$serverKey = $serverKey;
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Create booking and initiate payment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'match_id' => 'required|exists:matches,id',
            'ticket_category_id' => 'required|exists:ticket_categories,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        try {
            DB::beginTransaction();

            $match = EventMatch::with('event')->findOrFail($validated['match_id']);
            $category = TicketCategory::findOrFail($validated['ticket_category_id']);
            $quantity = $validated['quantity'];

            // Verify category belongs to event
            if ($category->event_id !== $match->event_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kategori tiket tidak sesuai dengan event',
                ], 400);
            }

            // Check if ticket sales are active
            if (!$match->isSalesActive()) {
                $statusMessage = $match->getSalesStatusMessage();
                return response()->json([
                    'status' => 'error',
                    'message' => $statusMessage ?? 'Penjualan tiket untuk pertandingan ini tidak tersedia saat ini',
                ], 400);
            }

            // Check availability
            if ($category->available_count < $quantity) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tiket tidak tersedia. Tersisa ' . $category->available_count . ' tiket',
                ], 400);
            }

            // Check purchase limit per user
            $maxPurchasePerUser = $category->max_purchase_per_user ?? 10;
            
            // Count tickets that are actually purchased (sold/used) or reserved from pending/success transactions
            // Exclude cancelled tickets and tickets from failed/expired/cancelled transactions
            $userPurchasedCount = Ticket::whereHas('transaction', function ($query) {
                $query->where('user_id', Auth::id())
                    ->whereIn('status', ['pending', 'success']);
            })
            ->where('ticket_category_id', $category->id)
            ->whereIn('status', ['reserved', 'sold', 'used'])
            ->count();

            $remainingPurchaseLimit = $maxPurchasePerUser - $userPurchasedCount;
            
            // Log for debugging (remove in production if needed)
            if (config('app.debug')) {
                Log::info('Purchase limit check', [
                    'user_id' => Auth::id(),
                    'category_id' => $category->id,
                    'max_purchase_per_user' => $maxPurchasePerUser,
                    'user_purchased_count' => $userPurchasedCount,
                    'remaining_limit' => $remainingPurchaseLimit,
                    'requested_quantity' => $quantity,
                ]);
            }
            
            // If user has reached or exceeded the limit
            if ($remainingPurchaseLimit <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda telah mencapai batas pembelian maksimal (' . $maxPurchasePerUser . ' tiket) untuk kategori ini. Anda sudah memiliki ' . $userPurchasedCount . ' tiket.',
                ], 400);
            }

            // Check if requested quantity exceeds remaining limit
            if ($quantity > $remainingPurchaseLimit) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda hanya dapat membeli maksimal ' . $remainingPurchaseLimit . ' tiket lagi untuk kategori ini (Batas: ' . $maxPurchasePerUser . ' tiket). Anda sudah memiliki ' . $userPurchasedCount . ' tiket.',
                ], 400);
            }

            // Calculate total amount
            $totalAmount = $category->price * $quantity;

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'match_id' => $match->id,
                'transaction_code' => Transaction::generateTransactionCode(),
                'total_amount' => $totalAmount,
                'payment_method' => 'midtrans',
                'status' => 'pending',
            ]);

            // Create tickets
            $ticketsCollection = collect();
            for ($i = 0; $i < $quantity; $i++) {
                $ticket = Ticket::create([
                    'transaction_id' => $transaction->id,
                    'ticket_category_id' => $category->id,
                    'ticket_code' => Ticket::generateTicketCode($match->event_id, $category->id),
                    'price' => $category->price,
                    'gate' => null,
                    'status' => 'reserved',
                ]);

                // Generate QR code
                try {
                    $ticket->generateQrCode();
                } catch (\Exception $qrError) {
                    Log::warning('QR Code generation failed for ticket ' . $ticket->ticket_code . ': ' . $qrError->getMessage());
                    // Continue without QR code for now
                }
                $ticketsCollection->push($ticket);
            }

            // Prepare Midtrans Snap parameters
            $params = [
                'transaction_details' => [
                    'order_id' => $transaction->transaction_code,
                    'gross_amount' => (int) $totalAmount,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'phone' => Auth::user()->phone ?? '081234567890',
                ],
                'item_details' => [
                    [
                        'id' => (string) $category->id,
                        'price' => (int) $category->price,
                        'quantity' => (int) $quantity,
                        'name' => $category->name . ' - ' . $match->event->name,
                    ],
                ],
            ];

            // Get Snap Token
            try {
                // Log configuration for debugging (remove in production)
                if (config('app.debug')) {
                    Log::info('Midtrans Config - Server Key: ' . substr(Config::$serverKey, 0, 20) . '...');
                    Log::info('Midtrans Config - Is Production: ' . (Config::$isProduction ? 'true' : 'false'));
                }
                
                $snapToken = Snap::getSnapToken($params);
            } catch (\Exception $snapError) {
                Log::error('Midtrans Snap Token error: ' . $snapError->getMessage());
                Log::error('Midtrans Snap Token error trace: ' . $snapError->getTraceAsString());
                throw new \Exception('Gagal membuat token pembayaran: ' . $snapError->getMessage());
            }

            // Update transaction with Midtrans order ID
            $transaction->update([
                'midtrans_order_id' => $transaction->transaction_code,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pemesanan berhasil dibuat',
                'data' => [
                    'transaction_code' => $transaction->transaction_code,
                    'snap_token' => $snapToken,
                    'total_amount' => $totalAmount,
                    'tickets' => $ticketsCollection->map(function ($ticket) {
                        return [
                            'ticket_code' => $ticket->ticket_code,
                            'qr_code_url' => $ticket->qr_code_url,
                        ];
                    }),
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking error: ' . $e->getMessage());
            Log::error('Booking error trace: ' . $e->getTraceAsString());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat membuat pemesanan: ' . (config('app.debug') ? $e->getMessage() : 'Silakan coba lagi atau hubungi customer service'),
                'error' => config('app.debug') ? [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ] : null,
            ], 500);
        }
    }

    /**
     * Handle Midtrans payment notification
     */
    public function paymentNotification(Request $request)
    {
        try {
            $notification = $request->all();

            // Verify signature
            $serverKey = config('services.midtrans.server_key');
            $orderId = $notification['order_id'];
            $statusCode = $notification['status_code'];
            $grossAmount = $notification['gross_amount'];
            $signatureKey = $notification['signature_key'];

            $mySignatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

            if ($signatureKey !== $mySignatureKey) {
                return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
            }

            // Find transaction
            $transaction = Transaction::where('transaction_code', $orderId)->firstOrFail();

            // Log notification for debugging
            Log::info('Midtrans notification received', [
                'order_id' => $orderId,
                'transaction_id' => $notification['transaction_id'] ?? null,
                'transaction_status' => $notification['transaction_status'] ?? null,
                'payment_type' => $notification['payment_type'] ?? null,
            ]);

            // Update transaction status
            $transactionStatus = $notification['transaction_status'];
            $fraudStatus = $notification['fraud_status'] ?? null;

            // Prepare update data with all Midtrans fields
            $updateData = [
                'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                'midtrans_payment_type' => $notification['payment_type'] ?? null,
                'midtrans_callback_data' => $notification,
            ];

            // Add VA number if available (for bank transfer)
            if (isset($notification['va_numbers']) && is_array($notification['va_numbers']) && count($notification['va_numbers']) > 0) {
                $updateData['midtrans_va_number'] = $notification['va_numbers'][0]['va_number'] ?? null;
            } elseif (isset($notification['va_number'])) {
                $updateData['midtrans_va_number'] = $notification['va_number'];
            }

            // Add expiry time if available
            if (isset($notification['expiry_time'])) {
                try {
                    $updateData['midtrans_expiry_time'] = Carbon::parse($notification['expiry_time'])->setTimezone($this->timezone);
                } catch (\Exception $e) {
                    Log::warning('Failed to parse expiry_time: ' . $e->getMessage());
                }
            }

            // Add redirect URL if available
            if (isset($notification['redirect_url'])) {
                $updateData['midtrans_redirect_url'] = $notification['redirect_url'];
            }

            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                if ($fraudStatus == 'accept' || !$fraudStatus) {
                    // Payment successful (allow without fraud_status for development)
                    $updateData['status'] = 'success';
                    $updateData['paid_at'] = Carbon::now($this->timezone);
                    $transaction->update($updateData);

                    // Log successful update
                    Log::info('Transaction updated to success', [
                        'transaction_code' => $transaction->transaction_code,
                        'midtrans_transaction_id' => $updateData['midtrans_transaction_id'],
                        'payment_type' => $updateData['midtrans_payment_type'],
                    ]);

                    // Update tickets status
                    $transaction->tickets()->update(['status' => 'sold']);
                }
            } elseif ($transactionStatus == 'pending') {
                $updateData['status'] = 'pending';
                $transaction->update($updateData);
                
                Log::info('Transaction updated to pending', [
                    'transaction_code' => $transaction->transaction_code,
                ]);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $updateData['status'] = 'failed';
                if ($transactionStatus == 'expire') {
                    $updateData['expired_at'] = Carbon::now($this->timezone);
                }
                $transaction->update($updateData);

                Log::info('Transaction updated to failed', [
                    'transaction_code' => $transaction->transaction_code,
                    'transaction_status' => $transactionStatus,
                ]);

                // Update tickets status
                $transaction->tickets()->update(['status' => 'cancelled']);
            }

            // Log final transaction state
            $transaction->refresh();
            Log::info('Transaction saved to database', [
                'transaction_code' => $transaction->transaction_code,
                'status' => $transaction->status,
                'midtrans_transaction_id' => $transaction->midtrans_transaction_id,
                'midtrans_payment_type' => $transaction->midtrans_payment_type,
                'midtrans_va_number' => $transaction->midtrans_va_number,
                'paid_at' => $transaction->paid_at,
            ]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Payment notification error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Display transaction history for authenticated user
     */
    public function history()
    {
        $user = Auth::user();

        $baseQuery = Transaction::query()->where('user_id', $user->id);

        $transactions = (clone $baseQuery)
            ->with([
                'match.event',
                'tickets.ticketCategory.event',
            ])
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        // Ensure every ticket has QR code generated
        $transactions->getCollection()->each(function ($transaction) {
            $transaction->tickets->each(function ($ticket) {
                if (!$ticket->qr_code) {
                    try {
                        $ticket->generateQrCode();
                    } catch (\Exception $e) {
                        Log::warning('Failed generating QR code for ticket ' . $ticket->id . ': ' . $e->getMessage());
                    }
                }
            });
        });

        $summary = [
            'totalSpent' => (clone $baseQuery)->where('status', 'success')->sum('total_amount'),
            'totalTickets' => (clone $baseQuery)->withCount('tickets')->get()->sum('tickets_count'),
            'lastPurchase' => optional((clone $baseQuery)->where('status', 'success')->orderByDesc('created_at')->first())->created_at,
            'pendingCount' => (clone $baseQuery)->where('status', 'pending')->count(),
        ];

        return view('user.transactions', compact('transactions', 'summary', 'user'));
    }

    /**
     * Get transaction details
     */
    public function show($transactionCode)
    {
        $transaction = Transaction::with(['tickets.ticketCategory.event', 'user', 'match.event'])
            ->where('transaction_code', $transactionCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $transaction,
        ]);
    }

    /**
     * Check transaction status from Midtrans API
     */
    public function checkTransactionStatus($transactionCode)
    {
        try {
            $transaction = Transaction::where('transaction_code', $transactionCode)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // Get transaction status from Midtrans API
            $midtransStatus = MidtransTransaction::status($transactionCode);
            
            Log::info('Midtrans API status check', [
                'transaction_code' => $transactionCode,
                'midtrans_status' => $midtransStatus->transaction_status ?? null,
                'status_code' => $midtransStatus->status_code ?? null,
            ]);

            $transactionStatus = $midtransStatus->transaction_status ?? null;
            $fraudStatus = $midtransStatus->fraud_status ?? null;

            // Prepare update data
            $updateData = [
                'midtrans_transaction_id' => $midtransStatus->transaction_id ?? null,
                'midtrans_payment_type' => $midtransStatus->payment_type ?? null,
                'midtrans_callback_data' => (array) $midtransStatus,
            ];

            // Add VA number if available
            if (isset($midtransStatus->va_numbers) && is_array($midtransStatus->va_numbers) && count($midtransStatus->va_numbers) > 0) {
                $updateData['midtrans_va_number'] = $midtransStatus->va_numbers[0]->va_number ?? null;
            } elseif (isset($midtransStatus->va_number)) {
                $updateData['midtrans_va_number'] = $midtransStatus->va_number;
            }

            // Add expiry time if available
            if (isset($midtransStatus->expiry_time)) {
                try {
                    $updateData['midtrans_expiry_time'] = Carbon::parse($midtransStatus->expiry_time)->setTimezone($this->timezone);
                } catch (\Exception $e) {
                    Log::warning('Failed to parse expiry_time: ' . $e->getMessage());
                }
            }

            // Update transaction status based on Midtrans status
            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                if ($fraudStatus == 'accept' || !$fraudStatus) {
                    $updateData['status'] = 'success';
                    $updateData['paid_at'] = Carbon::now($this->timezone);
                    $transaction->update($updateData);
                    $transaction->tickets()->update(['status' => 'sold']);
                    
                    Log::info('Transaction status updated to success via API check', [
                        'transaction_code' => $transaction->transaction_code,
                    ]);
                }
            } elseif ($transactionStatus == 'pending') {
                $updateData['status'] = 'pending';
                $transaction->update($updateData);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $updateData['status'] = 'failed';
                if ($transactionStatus == 'expire') {
                    $updateData['expired_at'] = Carbon::now($this->timezone);
                }
                $transaction->update($updateData);
                $transaction->tickets()->update(['status' => 'cancelled']);
            }

            $transaction->refresh();

            return response()->json([
                'status' => 'success',
                'data' => [
                    'transaction_code' => $transaction->transaction_code,
                    'status' => $transaction->status,
                    'midtrans_status' => $transactionStatus,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Check transaction status error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memeriksa status transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel transaction when user closes Midtrans popup
     */
    public function cancelTransaction(Request $request, $transactionCode)
    {
        try {
            $transaction = Transaction::where('transaction_code', $transactionCode)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // Only allow cancellation if status is pending
            if ($transaction->status !== 'pending') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaksi tidak dapat dibatalkan. Status: ' . $transaction->status,
                ], 400);
            }

            DB::beginTransaction();

            // Update transaction status to cancelled
            $transaction->update([
                'status' => 'cancelled',
            ]);

            // Update tickets status to cancelled
            $transaction->tickets()->update(['status' => 'cancelled']);

            DB::commit();

            Log::info('Transaction cancelled by user', [
                'transaction_code' => $transaction->transaction_code,
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil dibatalkan',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Cancel transaction error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membatalkan transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Complete payment manually (Development only)
     * This function simulates a successful payment for testing purposes
     */
    public function completePayment($transactionCode)
    {
        // Only allow in development environment
        if (config('app.env') !== 'local' && !config('app.debug')) {
            abort(403, 'This feature is only available in development mode');
        }

        try {
            $transaction = Transaction::where('transaction_code', $transactionCode)
                ->with('tickets')
                ->firstOrFail();

            // Check if already paid
            if ($transaction->status === 'success') {
                return response()->json([
                    'status' => 'info',
                    'message' => 'Pembayaran sudah diselesaikan sebelumnya',
                ]);
            }

            // Create simulated Midtrans notification
            $serverKey = config('services.midtrans.server_key');
            $orderId = $transaction->transaction_code;
            $statusCode = '200';
            $grossAmount = (int) $transaction->total_amount;
            $transactionId = 'DEV-' . $transactionCode . '-' . time();
            
            // Generate signature key (Midtrans format: order_id + status_code + gross_amount + server_key)
            $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

            $simulatedNotification = [
                'transaction_time' => Carbon::now($this->timezone)->toIso8601String(),
                'transaction_status' => 'settlement',
                'transaction_id' => $transactionId,
                'status_message' => 'midtrans payment notification',
                'status_code' => $statusCode,
                'signature_key' => $signatureKey,
                'payment_type' => 'qris', // or 'credit_card', 'bank_transfer', etc.
                'order_id' => $orderId,
                'gross_amount' => (string) $grossAmount,
                'currency' => 'IDR',
                'fraud_status' => 'accept',
            ];

            // Process notification directly (not via HTTP request to avoid issues)
            DB::beginTransaction();
            try {
                // Verify signature
                $mySignatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
                
                if ($signatureKey !== $mySignatureKey) {
                    throw new \Exception('Invalid signature');
                }

                // Update transaction status
                $transaction->update([
                    'status' => 'success',
                    'midtrans_transaction_id' => $transactionId,
                    'midtrans_payment_type' => 'qris',
                    'paid_at' => Carbon::now($this->timezone),
                    'midtrans_callback_data' => $simulatedNotification,
                ]);

                // Update tickets status
                $transaction->tickets()->update(['status' => 'sold']);

                DB::commit();

                // Refresh transaction to get updated data
                $transaction->refresh();

                // Note: Midtrans doesn't provide API to directly approve transactions
                // For development, the local database is updated correctly
                // To update status in Midtrans Dashboard, you need to:
                // 1. Approve manually in Midtrans Dashboard, OR
                // 2. Use Midtrans testing tools/simulator

                return response()->json([
                    'status' => 'success',
                    'message' => 'Pembayaran berhasil diselesaikan (Development Mode)',
                    'data' => [
                        'transaction_code' => $transaction->transaction_code,
                        'status' => $transaction->status,
                        'paid_at' => $transaction->paid_at,
                        'tickets_count' => $transaction->tickets()->count(),
                        'midtrans_transaction_id' => $transaction->midtrans_transaction_id,
                    ],
                    'note' => 'Database lokal sudah terupdate dengan benar. Status di Midtrans Dashboard masih tertunda karena Midtrans tidak menyediakan API untuk approve otomatis. Untuk development, ini tidak masalah karena database lokal sudah benar. Jika ingin mengupdate status di Midtrans Dashboard, silakan approve manual di dashboard Midtrans.',
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Complete payment error: ' . $e->getMessage());
            Log::error('Complete payment error trace: ' . $e->getTraceAsString());

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyelesaikan pembayaran: ' . $e->getMessage(),
            ], 500);
        }
    }

}

