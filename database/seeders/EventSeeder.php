<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\EventMatch;
use App\Models\TicketCategory;
use App\Models\User;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin user for created_by
        $admin = User::where('role', 'admin')->first();
        $adminId = $admin ? $admin->id : null;

        // Clear existing data (using delete to respect foreign key constraints)
        EventMatch::query()->delete();
        TicketCategory::query()->delete();
        Event::query()->delete();

        $events = [
            [
                'name' => 'Manchester Derby 2025',
                'date' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'time' => '19:00:00',
                'location' => 'Old Trafford, Manchester',
                'format' => 'League',
                'status' => 'aktif',
                'description' => 'Derby Manchester yang sangat dinantikan. Pertandingan sengit antara dua raksasa Manchester.',
                'matches' => [
                    [
                        'home_team' => 'Manchester United',
                        'away_team' => 'Manchester City',
                        'match_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
                        'start_time' => '19:45:00',
                        'end_time' => '21:30:00',
                        'venue' => 'Old Trafford, Manchester',
                        'status' => 'scheduled',
                        'description' => 'Derby Manchester yang sangat dinantikan. Pertandingan sengit antara dua raksasa Manchester.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2500000, 'capacity' => 500, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1200000, 'capacity' => 2000, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 450000, 'capacity' => 5000, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 250000, 'capacity' => 3000, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'El Clásico 2025',
                'date' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'time' => '20:00:00',
                'location' => 'Santiago Bernabéu, Madrid',
                'format' => 'League',
                'status' => 'aktif',
                'description' => 'El Clásico - Pertandingan paling bergengsi di dunia sepak bola.',
                'matches' => [
                    [
                        'home_team' => 'Real Madrid',
                        'away_team' => 'FC Barcelona',
                        'match_date' => Carbon::now()->addDays(7)->format('Y-m-d'),
                        'start_time' => '20:00:00',
                        'end_time' => '21:45:00',
                        'venue' => 'Santiago Bernabéu, Madrid',
                        'status' => 'scheduled',
                        'description' => 'El Clásico - Pertandingan paling bergengsi di dunia sepak bola.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 3000000, 'capacity' => 300, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1500000, 'capacity' => 1500, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 750000, 'capacity' => 4000, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 350000, 'capacity' => 2000, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'Champions League Round of 16 - Leg 1',
                'date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'time' => '21:00:00',
                'location' => 'Parc des Princes, Paris',
                'format' => 'Cup',
                'status' => 'aktif',
                'description' => 'Babak 16 besar Liga Champions dengan pertandingan-pertandingan sengit.',
                'matches' => [
                    [
                        'home_team' => 'PSG',
                        'away_team' => 'Bayern Munich',
                        'match_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                        'start_time' => '21:00:00',
                        'end_time' => '22:45:00',
                        'venue' => 'Parc des Princes, Paris',
                        'status' => 'scheduled',
                        'description' => 'Pertandingan Liga Champions yang mempertemukan dua tim besar Eropa.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2800000, 'capacity' => 400, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1400000, 'capacity' => 1800, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 600000, 'capacity' => 4500, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 300000, 'capacity' => 2500, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'Derby d\'Italia 2025',
                'date' => Carbon::now()->addDays(12)->format('Y-m-d'),
                'time' => '19:30:00',
                'location' => 'Allianz Stadium, Turin',
                'format' => 'League',
                'status' => 'aktif',
                'description' => 'Derby d\'Italia - Pertandingan klasik Italia antara dua tim terkuat.',
                'matches' => [
                    [
                        'home_team' => 'Juventus',
                        'away_team' => 'Inter Milan',
                        'match_date' => Carbon::now()->addDays(12)->format('Y-m-d'),
                        'start_time' => '19:30:00',
                        'end_time' => '21:15:00',
                        'venue' => 'Allianz Stadium, Turin',
                        'status' => 'scheduled',
                        'description' => 'Derby d\'Italia - Pertandingan klasik Italia antara dua tim terkuat.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2200000, 'capacity' => 350, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1100000, 'capacity' => 1700, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 500000, 'capacity' => 4200, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 280000, 'capacity' => 2200, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'Premier League Showdown',
                'date' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'time' => '20:30:00',
                'location' => 'Anfield, Liverpool',
                'format' => 'League',
                'status' => 'aktif',
                'description' => 'Pertandingan sengit antara dua tim dengan sejarah panjang di Premier League.',
                'matches' => [
                    [
                        'home_team' => 'Liverpool',
                        'away_team' => 'Arsenal',
                        'match_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
                        'start_time' => '20:30:00',
                        'end_time' => '22:15:00',
                        'venue' => 'Anfield, Liverpool',
                        'status' => 'scheduled',
                        'description' => 'Pertandingan sengit antara dua tim dengan sejarah panjang di Premier League.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2400000, 'capacity' => 450, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1300000, 'capacity' => 1900, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 550000, 'capacity' => 4800, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 320000, 'capacity' => 2800, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'La Liga Classic',
                'date' => Carbon::now()->addDays(18)->format('Y-m-d'),
                'time' => '21:00:00',
                'location' => 'Camp Nou, Barcelona',
                'format' => 'League',
                'status' => 'draft',
                'description' => 'Pertandingan penting di La Liga antara Barcelona dan Atletico Madrid.',
                'matches' => [
                    [
                        'home_team' => 'Barcelona',
                        'away_team' => 'Atletico Madrid',
                        'match_date' => Carbon::now()->addDays(18)->format('Y-m-d'),
                        'start_time' => '21:00:00',
                        'end_time' => '22:45:00',
                        'venue' => 'Camp Nou, Barcelona',
                        'status' => 'scheduled',
                        'description' => 'Pertandingan penting di La Liga antara Barcelona dan Atletico Madrid.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2700000, 'capacity' => 380, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1450000, 'capacity' => 1600, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 700000, 'capacity' => 4100, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                ]
            ],
            [
                'name' => 'Serie A Rivalry',
                'date' => Carbon::now()->addDays(20)->format('Y-m-d'),
                'time' => '20:00:00',
                'location' => 'San Siro, Milan',
                'format' => 'League',
                'status' => 'draft',
                'description' => 'Pertandingan Serie A yang mempertemukan AC Milan dan Napoli.',
                'matches' => [
                    [
                        'home_team' => 'AC Milan',
                        'away_team' => 'Napoli',
                        'match_date' => Carbon::now()->addDays(20)->format('Y-m-d'),
                        'start_time' => '20:00:00',
                        'end_time' => '21:45:00',
                        'venue' => 'San Siro, Milan',
                        'status' => 'scheduled',
                        'description' => 'Pertandingan Serie A yang mempertemukan AC Milan dan Napoli.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2100000, 'capacity' => 320, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1050000, 'capacity' => 1500, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 480000, 'capacity' => 4000, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                ]
            ],
            [
                'name' => 'London Derby 2025',
                'date' => Carbon::now()->addDays(22)->format('Y-m-d'),
                'time' => '19:45:00',
                'location' => 'Stamford Bridge, London',
                'format' => 'League',
                'status' => 'draft',
                'description' => 'London Derby - Pertandingan sengit antara dua tim London.',
                'matches' => [
                    [
                        'home_team' => 'Chelsea',
                        'away_team' => 'Tottenham',
                        'match_date' => Carbon::now()->addDays(22)->format('Y-m-d'),
                        'start_time' => '19:45:00',
                        'end_time' => '21:30:00',
                        'venue' => 'Stamford Bridge, London',
                        'status' => 'scheduled',
                        'description' => 'London Derby - Pertandingan sengit antara dua tim London.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2300000, 'capacity' => 420, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1250000, 'capacity' => 1800, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 520000, 'capacity' => 4600, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 290000, 'capacity' => 2600, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'Der Klassiker 2025',
                'date' => Carbon::now()->addDays(25)->format('Y-m-d'),
                'time' => '20:30:00',
                'location' => 'Signal Iduna Park, Dortmund',
                'format' => 'League',
                'status' => 'draft',
                'description' => 'Der Klassiker - Pertandingan klasik Jerman antara Dortmund dan Bayern.',
                'matches' => [
                    [
                        'home_team' => 'Borussia Dortmund',
                        'away_team' => 'Bayern Munich',
                        'match_date' => Carbon::now()->addDays(25)->format('Y-m-d'),
                        'start_time' => '20:30:00',
                        'end_time' => '22:15:00',
                        'venue' => 'Signal Iduna Park, Dortmund',
                        'status' => 'scheduled',
                        'description' => 'Der Klassiker - Pertandingan klasik Jerman antara Dortmund dan Bayern.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2600000, 'capacity' => 400, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1350000, 'capacity' => 1700, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 580000, 'capacity' => 4400, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                    ['name' => 'Standing', 'price' => 310000, 'capacity' => 2700, 'description' => 'Area berdiri dengan suasana yang meriah'],
                ]
            ],
            [
                'name' => 'International Friendly Match',
                'date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'time' => '20:00:00',
                'location' => 'Etihad Stadium, Manchester',
                'format' => 'Friendly Match',
                'status' => 'selesai',
                'description' => 'Pertandingan persahabatan internasional yang sudah selesai.',
                'matches' => [
                    [
                        'home_team' => 'Manchester City',
                        'away_team' => 'Liverpool',
                        'match_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                        'start_time' => '20:00:00',
                        'end_time' => '21:45:00',
                        'venue' => 'Etihad Stadium, Manchester',
                        'status' => 'finished',
                        'description' => 'Pertandingan yang sudah selesai antara Manchester City dan Liverpool.',
                    ],
                ],
                'categories' => [
                    ['name' => 'VIP', 'price' => 2500000, 'capacity' => 500, 'description' => 'Akses eksklusif dengan fasilitas premium'],
                    ['name' => 'Premium', 'price' => 1200000, 'capacity' => 2000, 'description' => 'Kursi terbaik dengan pandangan optimal'],
                    ['name' => 'Reguler', 'price' => 450000, 'capacity' => 5000, 'description' => 'Kursi standar dengan pengalaman pertandingan'],
                ]
            ],
        ];

        foreach ($events as $eventData) {
            $matches = $eventData['matches'] ?? [];
            $categories = $eventData['categories'] ?? [];
            unset($eventData['matches'], $eventData['categories']);

            $eventData['created_by'] = $adminId;
            $event = Event::create($eventData);

            // Create matches for this event
            foreach ($matches as $index => $matchData) {
                $matchData['event_id'] = $event->id;
                $matchData['order'] = $index;
                EventMatch::create($matchData);
            }

            // Create ticket categories for this event
            foreach ($categories as $categoryData) {
                TicketCategory::create([
                    'event_id' => $event->id,
                    'name' => $categoryData['name'],
                    'price' => $categoryData['price'],
                    'capacity' => $categoryData['capacity'],
                    'description' => $categoryData['description'],
                ]);
            }
        }

        $this->command->info('Sample events with matches created successfully!');
    }
}
