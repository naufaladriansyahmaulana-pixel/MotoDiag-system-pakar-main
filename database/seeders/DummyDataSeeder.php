<?php

namespace Database\Seeders;

use App\Models\Diagnosis;
use App\Models\DiagnosisDetail;
use App\Models\DiagnosisResult;
use App\Models\Motorcycle;
use App\Models\OdometerLog;
use App\Models\OilChange;
use App\Models\Reminder;
use App\Models\Rule;
use App\Models\ServiceRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::firstOrCreate(
            ['email' => 'user@motordiag.local'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make('User123!'),
                'phone' => '081100000003',
                'role' => User::ROLE_USER,
            ]
        );

        $naufal = User::updateOrCreate(
            ['email' => 'naufaladriansyahmaulana7@gmail.com'],
            [
                'name' => 'Naufal Adriansyah Maulana',
                'password' => Hash::make('naufal756'),
                'role' => User::ROLE_USER,
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@motordiag.local'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('Password123!'),
                'phone' => '081234567801',
                'role' => User::ROLE_USER,
            ]
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari@motordiag.local'],
            [
                'name' => 'Sari Wijaya',
                'password' => Hash::make('Password123!'),
                'phone' => '081234567802',
                'role' => User::ROLE_USER,
            ]
        );

        $andi = User::updateOrCreate(
            ['email' => 'andi@motordiag.local'],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make('Password123!'),
                'phone' => '081234567803',
                'role' => User::ROLE_USER,
            ]
        );

        $motorcyclesSpec = [
            [
                'user' => $naufal,
                'plate_no' => 'B 5120 NFL',
                'brand' => 'Honda',
                'model' => 'Vario 160',
                'year' => 2024,
                'last_odometer_km' => 8450,
                'is_active' => true,
                'oil_brand' => 'AHM Oil',
                'oil_product' => 'MPX2 Matic',
                'oil_viscosity' => '10W-30',
            ],
            [
                'user' => $naufal,
                'plate_no' => 'B 7741 ADR',
                'brand' => 'Yamaha',
                'model' => 'NMAX 155',
                'year' => 2022,
                'last_odometer_km' => 19200,
                'is_active' => false,
                'oil_brand' => 'Yamalube',
                'oil_product' => 'Super Matic 4T',
                'oil_viscosity' => '10W-40',
            ],
            [
                'user' => $demoUser,
                'plate_no' => 'B 4567 ABC',
                'brand' => 'Yamaha',
                'model' => 'NMAX 155',
                'year' => 2023,
                'last_odometer_km' => 12450,
                'is_active' => false,
                'oil_brand' => 'Yamalube',
                'oil_product' => 'Super Matic 4T',
                'oil_viscosity' => '10W-40',
            ],
            [
                'user' => $budi,
                'plate_no' => 'B 3321 KLM',
                'brand' => 'Honda',
                'model' => 'Vario 160',
                'year' => 2023,
                'last_odometer_km' => 14500,
                'is_active' => true,
                'oil_brand' => 'AHM Oil',
                'oil_product' => 'MPX2 Matic',
                'oil_viscosity' => '10W-30',
            ],
            [
                'user' => $budi,
                'plate_no' => 'B 8890 XYZ',
                'brand' => 'Honda',
                'model' => 'PCX 160',
                'year' => 2024,
                'last_odometer_km' => 6200,
                'is_active' => false,
                'oil_brand' => 'Motul',
                'oil_product' => 'Scooter Power LE',
                'oil_viscosity' => '5W-40',
            ],
            [
                'user' => $sari,
                'plate_no' => 'D 4120 VBN',
                'brand' => 'Yamaha',
                'model' => 'Aerox 155',
                'year' => 2022,
                'last_odometer_km' => 21800,
                'is_active' => true,
                'oil_brand' => 'Shell Advance',
                'oil_product' => 'AX7 Scooter',
                'oil_viscosity' => '10W-40',
            ],
            [
                'user' => $andi,
                'plate_no' => 'F 2098 QWE',
                'brand' => 'Suzuki',
                'model' => 'Nex II',
                'year' => 2021,
                'last_odometer_km' => 31400,
                'is_active' => true,
                'oil_brand' => 'Castrol',
                'oil_product' => 'Power1 Scooter',
                'oil_viscosity' => '10W-40',
            ],
        ];

        $rules = Rule::with(['damage', 'ruleDetails.symptom'])
            ->inferable()
            ->orderBy('priority')
            ->get()
            ->values();

        // Also include existing demo motorcycle (Honda beat) if present
        $existingDemoMoto = Motorcycle::where('user_id', $demoUser->id)->first();
        $seededMotorcycles = collect();

        if ($existingDemoMoto) {
            $seededMotorcycles->push([
                'model' => $existingDemoMoto,
                'oil_brand' => 'AHM Oil',
                'oil_product' => 'MPX2 Matic',
                'oil_viscosity' => '10W-30',
            ]);
        }

        foreach ($motorcyclesSpec as $spec) {
            $moto = Motorcycle::updateOrCreate(
                [
                    'user_id' => $spec['user']->id,
                    'plate_no' => $spec['plate_no'],
                ],
                [
                    'brand' => $spec['brand'],
                    'model' => $spec['model'],
                    'year' => $spec['year'],
                    'last_odometer_km' => $spec['last_odometer_km'],
                    'is_active' => $spec['is_active'],
                ]
            );

            $seededMotorcycles->push([
                'model' => $moto,
                'oil_brand' => $spec['oil_brand'],
                'oil_product' => $spec['oil_product'],
                'oil_viscosity' => $spec['oil_viscosity'],
            ]);
        }

        $complaints = [
            'Motor sulit dinyalakan di pagi hari, kadang harus dicoba berkali-kali.',
            'Tarikan awal terasa bergetar (gredeg) saat macet dan akselerasi melambat.',
            'Mesin terasa brebet saat digas mendadak dan konsumsi BBM terasa lebih boros.',
            'Tuas rem depan terasa terlalu dalam saat mengerem di turunan.',
            'Lampu utama redup dan starter terasa lemah saat tombol ditekan.',
            'Terdengar bunyi klik saat starter ditekan namun mesin tidak mau berputar.',
        ];

        $serviceItems = [
            [
                'service_type' => 'Servis Rutin & CVT',
                'component_name' => 'Belt CVT, Roller & Kampas Ganda',
                'description' => 'Pembersihan ruang CVT, penggantian roller set, dan pengecekan V-belt.',
                'cost' => 185000,
            ],
            [
                'service_type' => 'Tune Up Injeksi',
                'component_name' => 'Throttle Body & Filter Udara',
                'description' => 'Pembersihan throttle body, injektor, dan penggantian filter udara.',
                'cost' => 145000,
            ],
            [
                'service_type' => 'Perbaikan Pengereman',
                'component_name' => 'Kampas Rem Depan & Minyak Rem',
                'description' => 'Penggantian kampas rem cakram depan dan bleeding minyak rem DOT 4.',
                'cost' => 120000,
            ],
        ];

        foreach ($seededMotorcycles as $idx => $entry) {
            /** @var Motorcycle $moto */
            $moto = $entry['model'];
            $baseKm = max(2000, (int) $moto->last_odometer_km);

            // 1. Odometer logs (3 entries)
            $kmPoints = [
                max(500, $baseKm - 3200),
                max(1000, $baseKm - 1500),
                $baseKm,
            ];

            $odoLogs = [];
            foreach ($kmPoints as $i => $km) {
                $daysAgo = (2 - $i) * 35 + 2;
                $odoLogs[] = OdometerLog::firstOrCreate(
                    [
                        'motorcycle_id' => $moto->id,
                        'reading_km' => $km,
                    ],
                    [
                        'recorded_at' => now()->subDays($daysAgo),
                        'input_source' => $i === 2 ? OdometerLog::SOURCE_PHOTO_CONFIRMED : OdometerLog::SOURCE_MANUAL,
                        'is_correction' => false,
                        'notes' => $i === 0 ? 'Catatan odometer awal servis' : ($i === 1 ? 'Pengecekan rutin bulanan' : 'Update odometer terbaru'),
                    ]
                );
            }

            // 2. Oil changes (2 entries)
            $oil1 = OilChange::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'odometer_km' => $kmPoints[0],
                ],
                [
                    'odometer_log_id' => $odoLogs[0]->id,
                    'brand' => $entry['oil_brand'],
                    'product_name' => $entry['oil_product'],
                    'viscosity' => $entry['oil_viscosity'],
                    'volume_ml' => 800,
                    'price' => 75000,
                    'change_date' => now()->subDays(72)->toDateString(),
                    'next_target_km' => $kmPoints[0] + 2000,
                    'next_target_date' => now()->subDays(12)->toDateString(),
                    'notes' => 'Ganti oli mesin rutin + cek oli gardan.',
                ]
            );

            $oil2 = OilChange::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'odometer_km' => $kmPoints[1],
                ],
                [
                    'odometer_log_id' => $odoLogs[1]->id,
                    'brand' => $entry['oil_brand'],
                    'product_name' => $entry['oil_product'],
                    'viscosity' => $entry['oil_viscosity'],
                    'volume_ml' => 800,
                    'price' => 80000,
                    'change_date' => now()->subDays(37)->toDateString(),
                    'next_target_km' => $kmPoints[1] + 2000,
                    'next_target_date' => now()->addDays(23)->toDateString(),
                    'notes' => 'Tarikan mesin kembali halus setelah penggantian oli.',
                ]
            );

            // 3. Diagnosis + Details + Results (using real active rules)
            $diagnosis = null;
            $matchedDamageId = null;

            if ($rules->isNotEmpty()) {
                $rule = $rules[$idx % $rules->count()];
                $matchedDamageId = $rule->damage_id;
                $complaintText = $complaints[$idx % count($complaints)];

                $diagnosis = Diagnosis::firstOrCreate(
                    [
                        'motorcycle_id' => $moto->id,
                        'user_id' => $moto->user_id,
                        'complaint' => $complaintText,
                    ],
                    [
                        'diagnosis_date' => now()->subDays(10 + $idx * 3),
                        'km_at_diagnosis' => $kmPoints[1],
                        'status' => Diagnosis::STATUS_COMPLETED,
                    ]
                );

                $matchedCodes = [];
                foreach ($rule->ruleDetails as $detail) {
                    if (!$detail->symptom) {
                        continue;
                    }
                    DiagnosisDetail::updateOrCreate(
                        [
                            'diagnosis_id' => $diagnosis->id,
                            'symptom_id' => $detail->symptom_id,
                        ],
                        [
                            'answer' => $detail->expected_answer,
                        ]
                    );
                    $matchedCodes[] = $detail->symptom->code;
                }

                DiagnosisResult::updateOrCreate(
                    [
                        'diagnosis_id' => $diagnosis->id,
                        'damage_id' => $rule->damage_id,
                        'rule_id' => $rule->id,
                    ],
                    [
                        'result_rank' => 1,
                        'evidence_summary' => [
                            'rule_code' => $rule->code,
                            'rule_name' => $rule->name,
                            'matched_symptoms' => $matchedCodes,
                        ],
                        'result_status' => $rule->damage->severity === 'critical'
                            ? DiagnosisResult::STATUS_REFER_TO_MECHANIC
                            : DiagnosisResult::STATUS_POSSIBLE,
                    ]
                );
            }

            // 4. Service records (2 entries)
            $svcSpec1 = $serviceItems[$idx % count($serviceItems)];
            $svcSpec2 = $serviceItems[($idx + 1) % count($serviceItems)];

            $svc1 = ServiceRecord::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'service_type' => $svcSpec1['service_type'],
                    'service_date' => now()->subDays(30 + $idx)->toDateString(),
                ],
                [
                    'diagnosis_id' => $diagnosis?->id,
                    'damage_id' => $matchedDamageId,
                    'component_name' => $svcSpec1['component_name'],
                    'description' => $svcSpec1['description'],
                    'odometer_km' => $kmPoints[1],
                    'cost' => $svcSpec1['cost'],
                    'status' => ServiceRecord::STATUS_COMPLETED,
                    'verification_status' => ServiceRecord::VERIFICATION_MECHANIC_CONFIRMED,
                ]
            );

            $svc2 = ServiceRecord::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'service_type' => $svcSpec2['service_type'],
                    'service_date' => now()->addDays(14 + $idx)->toDateString(),
                ],
                [
                    'diagnosis_id' => null,
                    'damage_id' => null,
                    'component_name' => $svcSpec2['component_name'],
                    'description' => 'Jadwal perawatan berkala berikutnya.',
                    'odometer_km' => $baseKm + 1500,
                    'cost' => $svcSpec2['cost'],
                    'status' => ServiceRecord::STATUS_PLANNED,
                    'verification_status' => ServiceRecord::VERIFICATION_UNVERIFIED,
                ]
            );

            // 5. Reminders (3 entries with varied statuses)
            Reminder::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'title' => 'Ganti Oli Mesin Berikutnya (' . $moto->model . ')',
                ],
                [
                    'oil_change_id' => $oil2->id,
                    'service_record_id' => null,
                    'reminder_type' => Reminder::TYPE_BOTH,
                    'target_km' => $oil2->next_target_km,
                    'target_date' => $oil2->next_target_date,
                    'lead_km' => 300,
                    'lead_days' => 7,
                    'status' => $idx % 2 === 0 ? Reminder::STATUS_UPCOMING : Reminder::STATUS_ACTIVE,
                ]
            );

            Reminder::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'title' => 'Pengecekan ' . $svcSpec2['service_type'],
                ],
                [
                    'oil_change_id' => null,
                    'service_record_id' => $svc2->id,
                    'reminder_type' => Reminder::TYPE_DATE,
                    'target_km' => $baseKm + 1500,
                    'target_date' => now()->addDays(14 + $idx)->toDateString(),
                    'lead_km' => 500,
                    'lead_days' => 5,
                    'status' => $idx === 0 ? Reminder::STATUS_DUE : Reminder::STATUS_ACTIVE,
                ]
            );

            Reminder::firstOrCreate(
                [
                    'motorcycle_id' => $moto->id,
                    'title' => 'Ganti Oli Sebelumnya (Selesai)',
                ],
                [
                    'oil_change_id' => $oil1->id,
                    'service_record_id' => $svc1->id,
                    'reminder_type' => Reminder::TYPE_KILOMETER,
                    'target_km' => $oil1->next_target_km,
                    'target_date' => $oil1->next_target_date,
                    'lead_km' => 250,
                    'lead_days' => 5,
                    'status' => Reminder::STATUS_COMPLETED,
                ]
            );
        }
    }
}
