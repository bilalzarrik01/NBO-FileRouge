<?php

namespace Database\Seeders;

use App\Models\TransportLine;
use App\Models\TransportLineStop;
use App\Models\TransportStop;
use Illuminate\Database\Seeder;

class TransportNetworkSeeder extends Seeder
{
    public function run(): void
    {
        $stops = [
            ['code' => 'NDR-CEN', 'name' => 'Nador Centre', 'address' => 'Centre-ville, Nador'],
            ['code' => 'NDR-OUT', 'name' => 'Oulad Boutayeb', 'address' => 'Nador'],
            ['code' => 'NDR-BAR', 'name' => 'Barraka', 'address' => 'Nador'],
            ['code' => 'NDR-ARI', 'name' => 'Arid', 'address' => 'Nador'],
            ['code' => 'NDR-MAT', 'name' => 'Matar', 'address' => 'Nador (Airport area)'],
            ['code' => 'NDR-TAO', 'name' => 'Taouima', 'address' => 'Taouima'],
            ['code' => 'NDR-KAR', 'name' => 'Kariat Arkmane', 'address' => 'Kariat Arkmane'],
            ['code' => 'NDR-ZEG', 'name' => 'Zeghanghane', 'address' => 'Zeghanghane'],
            ['code' => 'NDR-BEN', 'name' => 'Beni Ensar', 'address' => 'Beni Ensar'],
            ['code' => 'NDR-FAR', 'name' => 'Farkhana', 'address' => 'Farkhana'],
            ['code' => 'NDR-SEL', 'name' => 'Selouane', 'address' => 'Selouane'],
            ['code' => 'NDR-ARO', 'name' => 'Aroui', 'address' => 'Aroui'],
            ['code' => 'NDR-ZAI', 'name' => 'Zaio', 'address' => 'Zaio'],
        ];

        TransportLineStop::query()->delete();
        TransportLine::query()->delete();
        TransportStop::query()->delete();

        foreach ($stops as $stop) {
            TransportStop::create([
                'code' => $stop['code'],
                'name' => $stop['name'],
                'address' => $stop['address'],
                'active' => true,
            ]);
        }

        $lines = [
            [
                'code' => '01',
                'name' => 'Nador -> Oulad Boutayeb',
                'origin' => 'Nador Centre',
                'destination' => 'Oulad Boutayeb',
                'description' => 'Urban service from Nador to Oulad Boutayeb.',
                'fare_single' => 3.00,
                'fare_day_pass' => 7.00,
                'fare_student' => 2.00,
                'sort_order' => 1,
                'stops' => ['NDR-CEN', 'NDR-OUT'],
            ],
            [
                'code' => '02',
                'name' => 'Nador -> Barraka',
                'origin' => 'Nador Centre',
                'destination' => 'Barraka',
                'description' => 'Urban service from Nador to Barraka.',
                'fare_single' => 3.00,
                'fare_day_pass' => 7.00,
                'fare_student' => 2.00,
                'sort_order' => 2,
                'stops' => ['NDR-CEN', 'NDR-BAR'],
            ],
            [
                'code' => '03',
                'name' => 'Nador -> Arid',
                'origin' => 'Nador Centre',
                'destination' => 'Arid',
                'description' => 'Urban service from Nador to Arid.',
                'fare_single' => 3.00,
                'fare_day_pass' => 7.00,
                'fare_student' => 2.00,
                'sort_order' => 3,
                'stops' => ['NDR-CEN', 'NDR-ARI'],
            ],
            [
                'code' => '04',
                'name' => 'Nador -> Matar',
                'origin' => 'Nador Centre',
                'destination' => 'Matar',
                'description' => 'Urban service from Nador to Matar.',
                'fare_single' => 3.00,
                'fare_day_pass' => 7.00,
                'fare_student' => 2.00,
                'sort_order' => 4,
                'stops' => ['NDR-CEN', 'NDR-MAT'],
            ],
            [
                'code' => '07',
                'name' => 'Nador -> Taouima',
                'origin' => 'Nador Centre',
                'destination' => 'Taouima',
                'description' => 'Longer line connecting Nador to Taouima.',
                'fare_single' => 4.00,
                'fare_day_pass' => 9.00,
                'fare_student' => 3.00,
                'sort_order' => 5,
                'stops' => ['NDR-CEN', 'NDR-TAO'],
            ],
            [
                'code' => '08',
                'name' => 'Nador -> Kariat Arkmane',
                'origin' => 'Nador Centre',
                'destination' => 'Kariat Arkmane',
                'description' => 'Longer line connecting Nador to Kariat Arkmane.',
                'fare_single' => 4.00,
                'fare_day_pass' => 9.00,
                'fare_student' => 3.00,
                'sort_order' => 6,
                'stops' => ['NDR-CEN', 'NDR-KAR'],
            ],
            [
                'code' => '15',
                'name' => 'Nador -> Zeghanghane',
                'origin' => 'Nador Centre',
                'destination' => 'Zeghanghane',
                'description' => 'Connection to Zeghanghane.',
                'fare_single' => 4.00,
                'fare_day_pass' => 9.00,
                'fare_student' => 3.00,
                'sort_order' => 7,
                'stops' => ['NDR-CEN', 'NDR-ZEG'],
            ],
            [
                'code' => '19',
                'name' => 'Nador -> Beni Ensar',
                'origin' => 'Nador Centre',
                'destination' => 'Beni Ensar',
                'description' => 'Frequent line to Beni Ensar.',
                'fare_single' => 3.00,
                'fare_day_pass' => 7.00,
                'fare_student' => 2.00,
                'sort_order' => 8,
                'stops' => ['NDR-CEN', 'NDR-BEN'],
            ],
            [
                'code' => '20',
                'name' => 'Nador -> Farkhana',
                'origin' => 'Nador Centre',
                'destination' => 'Farkhana',
                'description' => 'Long route toward Farkhana.',
                'fare_single' => 5.00,
                'fare_day_pass' => 12.00,
                'fare_student' => 4.00,
                'sort_order' => 9,
                'stops' => ['NDR-CEN', 'NDR-FAR'],
            ],
            [
                'code' => '21',
                'name' => 'Nador -> Selouane',
                'origin' => 'Nador Centre',
                'destination' => 'Selouane',
                'description' => 'Long route toward Selouane.',
                'fare_single' => 6.00,
                'fare_day_pass' => 14.00,
                'fare_student' => 5.00,
                'sort_order' => 10,
                'stops' => ['NDR-CEN', 'NDR-SEL'],
            ],
            [
                'code' => '22',
                'name' => 'Nador -> Aroui',
                'origin' => 'Nador Centre',
                'destination' => 'Aroui',
                'description' => 'Long route toward Aroui.',
                'fare_single' => 6.00,
                'fare_day_pass' => 14.00,
                'fare_student' => 5.00,
                'sort_order' => 11,
                'stops' => ['NDR-CEN', 'NDR-ARO'],
            ],
            [
                'code' => '26',
                'name' => 'Nador -> Zaio',
                'origin' => 'Nador Centre',
                'destination' => 'Zaio',
                'description' => 'The longest line toward Zaio.',
                'fare_single' => 7.00,
                'fare_day_pass' => 16.00,
                'fare_student' => 6.00,
                'sort_order' => 12,
                'stops' => ['NDR-CEN', 'NDR-ZAI'],
            ],
        ];

        foreach ($lines as $lineData) {
            $line = TransportLine::create([
                'code' => $lineData['code'],
                'name' => $lineData['name'],
                'origin' => $lineData['origin'],
                'destination' => $lineData['destination'],
                'description' => $lineData['description'],
                'fare_single' => $lineData['fare_single'],
                'fare_day_pass' => $lineData['fare_day_pass'],
                'fare_student' => $lineData['fare_student'],
                'sort_order' => $lineData['sort_order'],
                'active' => true,
            ]);

            foreach ($lineData['stops'] as $position => $stopCode) {
                $stop = TransportStop::where('code', $stopCode)->first();

                if (!$stop) {
                    continue;
                }

                TransportLineStop::create([
                    'transport_line_id' => $line->id,
                    'transport_stop_id' => $stop->id,
                    'position' => $position + 1,
                    'estimated_minutes' => $position * 12,
                    'is_main' => $position === 0 || $position === array_key_last($lineData['stops']),
                ]);
            }
        }
    }
}
