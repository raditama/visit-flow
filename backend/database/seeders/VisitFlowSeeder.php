<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisitFlowSeeder extends Seeder
{
    public function run(): void
    {
        $sales = User::query()->first();

        if (!$sales) {
            throw new \RuntimeException(
                'User belum tersedia. Buat user terlebih dahulu.'
            );
        }

        $entities = [
            [
                'name' => 'Alpha Corporation',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Jakarta',
                'source' => 'MASTER',
            ],
            [
                'name' => 'Beta Solutions',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Bandung',
                'source' => 'MASTER',
            ],
            [
                'name' => 'Instansi XYZ Bandung',
                'type' => 'Instansi Pemerintah',
                'segment' => 'B2G',
                'region' => 'Bandung',
                'source' => 'MASTER',
            ],
            [
                'name' => 'Hospital XYZ Surabaya',
                'type' => 'Rumah Sakit',
                'segment' => 'B2G',
                'region' => 'Surabaya',
                'source' => 'MASTER',
            ],
            [
                'name' => 'Gamma Enterprise',
                'type' => 'Perusahaan',
                'segment' => 'B2B',
                'region' => 'Yogyakarta',
                'source' => 'HISTORY',
            ],
        ];

        DB::transaction(function () use ($entities, $sales) {
            $entityIds = [];

            foreach ($entities as $entity) {
                DB::table('entities')->updateOrInsert(
                    [
                        'name' => $entity['name'],
                        'type' => $entity['type'],
                        'segment' => $entity['segment'],
                    ],
                    [
                        'region' => $entity['region'],
                        'source' => $entity['source'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $entityIds[] = DB::table('entities')
                    ->where('name', $entity['name'])
                    ->where('type', $entity['type'])
                    ->where('segment', $entity['segment'])
                    ->value('id');
            }

            $activities = [
                [
                    'entity_id' => $entityIds[0],
                    'segment' => 'B2B',
                    'visit_date' => '2026-12-10',
                    'status' => 'VISITED',
                ],
                [
                    'entity_id' => $entityIds[1],
                    'segment' => 'B2B',
                    'visit_date' => '2026-12-11',
                    'status' => 'NOT_VISITED',
                ],
                [
                    'entity_id' => $entityIds[2],
                    'segment' => 'B2G',
                    'visit_date' => '2026-12-12',
                    'status' => 'VISITED',
                ],
                [
                    'entity_id' => $entityIds[3],
                    'segment' => 'B2G',
                    'visit_date' => '2026-12-14',
                    'status' => 'NOT_VISITED',
                ],
                [
                    'entity_id' => $entityIds[4],
                    'segment' => 'B2B',
                    'visit_date' => '2026-12-15',
                    'status' => 'VISITED',
                ],
            ];

            foreach ($activities as $activity) {
                DB::table('activities')->updateOrInsert(
                    [
                        'entity_id' => $activity['entity_id'],
                        'sales_id' => $sales->id,
                        'visit_date' => $activity['visit_date'],
                    ],
                    [
                        'segment' => $activity['segment'],
                        'status' => $activity['status'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });
    }
}
