<?php

namespace Database\Seeders;

use App\Models\BookingApproval;
use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\Region;
use App\Models\ServiceSchedule;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use App\Models\VehicleUsageLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === REGIONS ===
        $regions = [
            Region::create(['name' => 'Kantor Pusat Jakarta', 'type' => 'headquarters', 'address' => 'Jl. Sudirman No. 1, Jakarta Selatan']),
            Region::create(['name' => 'Kantor Cabang Makassar', 'type' => 'branch', 'address' => 'Jl. Pettarani No. 45, Makassar']),
            Region::create(['name' => 'Tambang Morowali', 'type' => 'mine', 'address' => 'Kec. Bahodopi, Morowali, Sulawesi Tengah']),
            Region::create(['name' => 'Tambang Konawe', 'type' => 'mine', 'address' => 'Kec. Tinanggea, Konawe Selatan, Sulawesi Tenggara']),
            Region::create(['name' => 'Tambang Kolaka', 'type' => 'mine', 'address' => 'Kec. Pomalaa, Kolaka, Sulawesi Tenggara']),
            Region::create(['name' => 'Tambang Halmahera', 'type' => 'mine', 'address' => 'Kec. Weda, Halmahera Tengah, Maluku Utara']),
            Region::create(['name' => 'Tambang Sorowako', 'type' => 'mine', 'address' => 'Kec. Nuha, Luwu Timur, Sulawesi Selatan']),
            Region::create(['name' => 'Tambang Obi', 'type' => 'mine', 'address' => 'Kec. Obi, Halmahera Selatan, Maluku Utara']),
        ];

        // === USERS ===
        $admin = User::create([
            'name' => 'Admin Pool',
            'email' => 'admin@nikelindo.co.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'region_id' => $regions[0]->id,
        ]);

        $approver1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'approver1@nikelindo.co.id',
            'password' => Hash::make('password123'),
            'role' => 'approver',
            'region_id' => $regions[0]->id,
        ]);

        $approver2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'approver2@nikelindo.co.id',
            'password' => Hash::make('password123'),
            'role' => 'approver',
            'region_id' => $regions[0]->id,
        ]);

        $approver3 = User::create([
            'name' => 'Ahmad Wijaya',
            'email' => 'approver3@nikelindo.co.id',
            'password' => Hash::make('password123'),
            'role' => 'approver',
            'region_id' => $regions[1]->id,
        ]);

        $approver4 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'approver4@nikelindo.co.id',
            'password' => Hash::make('password123'),
            'role' => 'approver',
            'region_id' => $regions[2]->id,
        ]);

        // === VEHICLES ===
        $vehicleData = [
            ['registration_number' => 'B 1234 NKL', 'brand' => 'Toyota', 'model' => 'Fortuner', 'type' => 'passenger', 'ownership' => 'company', 'region_id' => $regions[0]->id],
            ['registration_number' => 'B 5678 NKL', 'brand' => 'Toyota', 'model' => 'Innova Zenix', 'type' => 'passenger', 'ownership' => 'company', 'region_id' => $regions[0]->id],
            ['registration_number' => 'B 9012 NKL', 'brand' => 'Mitsubishi', 'model' => 'L300', 'type' => 'cargo', 'ownership' => 'company', 'region_id' => $regions[0]->id],
            ['registration_number' => 'DD 3456 NKL', 'brand' => 'Toyota', 'model' => 'HiAce', 'type' => 'passenger', 'ownership' => 'rental', 'rental_company' => 'PT Sewa Kendaraan Nusantara', 'region_id' => $regions[1]->id],
            ['registration_number' => 'DD 7890 NKL', 'brand' => 'Isuzu', 'model' => 'Elf NMR', 'type' => 'cargo', 'ownership' => 'company', 'region_id' => $regions[1]->id],
            ['registration_number' => 'DN 1111 NKL', 'brand' => 'Toyota', 'model' => 'Land Cruiser', 'type' => 'passenger', 'ownership' => 'company', 'region_id' => $regions[2]->id],
            ['registration_number' => 'DN 2222 NKL', 'brand' => 'Mitsubishi', 'model' => 'Colt Diesel', 'type' => 'cargo', 'ownership' => 'company', 'region_id' => $regions[2]->id],
            ['registration_number' => 'DT 3333 NKL', 'brand' => 'Toyota', 'model' => 'Hilux', 'type' => 'passenger', 'ownership' => 'rental', 'rental_company' => 'CV Mitra Rental', 'region_id' => $regions[3]->id],
            ['registration_number' => 'DT 4444 NKL', 'brand' => 'Hino', 'model' => 'Dutro', 'type' => 'cargo', 'ownership' => 'company', 'region_id' => $regions[3]->id],
            ['registration_number' => 'DT 5555 NKL', 'brand' => 'Mitsubishi', 'model' => 'Pajero Sport', 'type' => 'passenger', 'ownership' => 'company', 'region_id' => $regions[4]->id],
            ['registration_number' => 'DG 6666 NKL', 'brand' => 'Toyota', 'model' => 'Dyna', 'type' => 'cargo', 'ownership' => 'rental', 'rental_company' => 'PT Trans Logistik', 'region_id' => $regions[5]->id],
            ['registration_number' => 'DG 7777 NKL', 'brand' => 'Nissan', 'model' => 'Navara', 'type' => 'passenger', 'ownership' => 'company', 'region_id' => $regions[5]->id],
            ['registration_number' => 'DP 8888 NKL', 'brand' => 'Toyota', 'model' => 'Avanza', 'type' => 'passenger', 'ownership' => 'company', 'region_id' => $regions[6]->id],
            ['registration_number' => 'DP 9999 NKL', 'brand' => 'Isuzu', 'model' => 'Giga', 'type' => 'cargo', 'ownership' => 'company', 'region_id' => $regions[6]->id],
            ['registration_number' => 'DG 1010 NKL', 'brand' => 'Daihatsu', 'model' => 'Gran Max', 'type' => 'cargo', 'ownership' => 'rental', 'rental_company' => 'CV Rental Sejahtera', 'region_id' => $regions[7]->id],
        ];

        $vehicles = [];
        foreach ($vehicleData as $v) {
            $vehicles[] = Vehicle::create($v);
        }

        // === DRIVERS ===
        $driverData = [
            ['name' => 'Pak Joko', 'phone' => '081234567001', 'license_number' => 'SIM-A-001', 'region_id' => $regions[0]->id],
            ['name' => 'Pak Hendra', 'phone' => '081234567002', 'license_number' => 'SIM-A-002', 'region_id' => $regions[0]->id],
            ['name' => 'Pak Dedi', 'phone' => '081234567003', 'license_number' => 'SIM-B1-003', 'region_id' => $regions[0]->id],
            ['name' => 'Pak Rudi', 'phone' => '081234567004', 'license_number' => 'SIM-A-004', 'region_id' => $regions[1]->id],
            ['name' => 'Pak Agus', 'phone' => '081234567005', 'license_number' => 'SIM-B1-005', 'region_id' => $regions[1]->id],
            ['name' => 'Pak Sutris', 'phone' => '081234567006', 'license_number' => 'SIM-A-006', 'region_id' => $regions[2]->id],
            ['name' => 'Pak Irwan', 'phone' => '081234567007', 'license_number' => 'SIM-B2-007', 'region_id' => $regions[2]->id],
            ['name' => 'Pak Yusuf', 'phone' => '081234567008', 'license_number' => 'SIM-A-008', 'region_id' => $regions[3]->id],
            ['name' => 'Pak Bambang', 'phone' => '081234567009', 'license_number' => 'SIM-B1-009', 'region_id' => $regions[4]->id],
            ['name' => 'Pak Supardi', 'phone' => '081234567010', 'license_number' => 'SIM-A-010', 'region_id' => $regions[5]->id],
            ['name' => 'Pak Wahyu', 'phone' => '081234567011', 'license_number' => 'SIM-B2-011', 'region_id' => $regions[6]->id],
            ['name' => 'Pak Slamet', 'phone' => '081234567012', 'license_number' => 'SIM-A-012', 'region_id' => $regions[7]->id],
        ];

        $drivers = [];
        foreach ($driverData as $d) {
            $drivers[] = Driver::create($d);
        }

        // === SAMPLE BOOKINGS ===
        $bookings = [];
        $approvers = [$approver1, $approver2, $approver3, $approver4];

        // Booking 1: Fully approved
        $b1 = VehicleBooking::create([
            'booking_number' => 'BK202603010001',
            'user_id' => $admin->id,
            'vehicle_id' => $vehicles[0]->id,
            'driver_id' => $drivers[0]->id,
            'purpose' => 'Kunjungan ke site tambang Morowali untuk inspeksi bulanan',
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-03',
            'status' => 'approved',
            'notes' => 'Perjalanan dinas direksi',
        ]);
        BookingApproval::create(['booking_id' => $b1->id, 'approver_id' => $approver1->id, 'approval_level' => 1, 'status' => 'approved', 'notes' => 'Disetujui', 'responded_at' => '2026-02-28 10:00:00']);
        BookingApproval::create(['booking_id' => $b1->id, 'approver_id' => $approver2->id, 'approval_level' => 2, 'status' => 'approved', 'notes' => 'Disetujui, harap gunakan kendaraan dengan hati-hati', 'responded_at' => '2026-02-28 14:00:00']);

        // Booking 2: Pending level 2
        $b2 = VehicleBooking::create([
            'booking_number' => 'BK202603050001',
            'user_id' => $admin->id,
            'vehicle_id' => $vehicles[1]->id,
            'driver_id' => $drivers[1]->id,
            'purpose' => 'Pengangkutan material dari warehouse ke site Konawe',
            'start_date' => '2026-03-05',
            'end_date' => '2026-03-06',
            'status' => 'pending',
        ]);
        BookingApproval::create(['booking_id' => $b2->id, 'approver_id' => $approver1->id, 'approval_level' => 1, 'status' => 'approved', 'notes' => 'OK', 'responded_at' => '2026-03-04 09:00:00']);
        BookingApproval::create(['booking_id' => $b2->id, 'approver_id' => $approver2->id, 'approval_level' => 2, 'status' => 'pending']);

        // Booking 3: Rejected
        $b3 = VehicleBooking::create([
            'booking_number' => 'BK202603100001',
            'user_id' => $admin->id,
            'vehicle_id' => $vehicles[3]->id,
            'driver_id' => $drivers[3]->id,
            'purpose' => 'Perjalanan meeting klien di Makassar',
            'start_date' => '2026-03-10',
            'end_date' => '2026-03-11',
            'status' => 'rejected',
            'notes' => 'Kendaraan sedang dalam perawatan',
        ]);
        BookingApproval::create(['booking_id' => $b3->id, 'approver_id' => $approver3->id, 'approval_level' => 1, 'status' => 'rejected', 'notes' => 'Kendaraan tidak tersedia pada tanggal tersebut', 'responded_at' => '2026-03-09 16:00:00']);
        BookingApproval::create(['booking_id' => $b3->id, 'approver_id' => $approver2->id, 'approval_level' => 2, 'status' => 'pending']);

        // Booking 4: Pending level 1
        $b4 = VehicleBooking::create([
            'booking_number' => 'BK202603150001',
            'user_id' => $admin->id,
            'vehicle_id' => $vehicles[5]->id,
            'driver_id' => $drivers[5]->id,
            'purpose' => 'Survey lokasi tambang baru di area Morowali',
            'start_date' => '2026-03-15',
            'end_date' => '2026-03-17',
            'status' => 'pending',
        ]);
        BookingApproval::create(['booking_id' => $b4->id, 'approver_id' => $approver1->id, 'approval_level' => 1, 'status' => 'pending']);
        BookingApproval::create(['booking_id' => $b4->id, 'approver_id' => $approver4->id, 'approval_level' => 2, 'status' => 'pending']);

        // Booking 5: Completed
        $b5 = VehicleBooking::create([
            'booking_number' => 'BK202602200001',
            'user_id' => $admin->id,
            'vehicle_id' => $vehicles[9]->id,
            'driver_id' => $drivers[8]->id,
            'purpose' => 'Pengiriman peralatan ke tambang Kolaka',
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
            'status' => 'completed',
        ]);
        BookingApproval::create(['booking_id' => $b5->id, 'approver_id' => $approver1->id, 'approval_level' => 1, 'status' => 'approved', 'responded_at' => '2026-02-19 10:00:00']);
        BookingApproval::create(['booking_id' => $b5->id, 'approver_id' => $approver2->id, 'approval_level' => 2, 'status' => 'approved', 'responded_at' => '2026-02-19 15:00:00']);

        // More bookings for richer data
        for ($month = 1; $month <= 3; $month++) {
            for ($i = 1; $i <= 3; $i++) {
                $vIdx = ($month * 3 + $i) % count($vehicles);
                $dIdx = ($month * 2 + $i) % count($drivers);
                $statuses = ['approved', 'completed', 'approved'];
                $booking = VehicleBooking::create([
                    'booking_number' => sprintf('BK2026%02d%02d%04d', $month, 10 + $i, $i),
                    'user_id' => $admin->id,
                    'vehicle_id' => $vehicles[$vIdx]->id,
                    'driver_id' => $drivers[$dIdx]->id,
                    'purpose' => "Kegiatan operasional bulan {$month} - trip {$i}",
                    'start_date' => "2026-{$month}-" . str_pad(10 + $i, 2, '0', STR_PAD_LEFT),
                    'end_date' => "2026-{$month}-" . str_pad(12 + $i, 2, '0', STR_PAD_LEFT),
                    'status' => $statuses[$i - 1],
                ]);
                BookingApproval::create(['booking_id' => $booking->id, 'approver_id' => $approvers[$i % count($approvers)]->id, 'approval_level' => 1, 'status' => 'approved', 'responded_at' => now()->subDays(30 * (4 - $month))]);
                BookingApproval::create(['booking_id' => $booking->id, 'approver_id' => $approvers[($i + 1) % count($approvers)]->id, 'approval_level' => 2, 'status' => 'approved', 'responded_at' => now()->subDays(30 * (4 - $month))]);
            }
        }

        // === FUEL LOGS ===
        foreach ($vehicles as $idx => $vehicle) {
            $baseOdometer = 10000 + ($idx * 5000);
            for ($month = 1; $month <= 3; $month++) {
                for ($fill = 1; $fill <= 2; $fill++) {
                    $baseOdometer += rand(200, 800);
                    FuelLog::create([
                        'vehicle_id' => $vehicle->id,
                        'log_date' => "2026-{$month}-" . str_pad($fill * 12, 2, '0', STR_PAD_LEFT),
                        'amount_liters' => rand(30, 80),
                        'cost' => rand(400000, 1000000),
                        'odometer_km' => $baseOdometer,
                        'notes' => $fill === 1 ? 'Pengisian rutin awal bulan' : 'Pengisian tambahan',
                    ]);
                }
            }
        }

        // === SERVICE SCHEDULES ===
        $serviceTypes = ['Ganti Oli', 'Service Berkala 10.000km', 'Ganti Ban', 'Tune Up', 'Service AC', 'Ganti Filter'];
        foreach (array_slice($vehicles, 0, 10) as $idx => $vehicle) {
            ServiceSchedule::create([
                'vehicle_id' => $vehicle->id,
                'scheduled_date' => now()->addDays($idx * 7),
                'service_type' => $serviceTypes[$idx % count($serviceTypes)],
                'status' => $idx < 3 ? 'completed' : ($idx < 7 ? 'scheduled' : 'overdue'),
                'description' => "Service rutin untuk kendaraan {$vehicle->registration_number}",
            ]);
        }

        // === VEHICLE USAGE LOGS ===
        VehicleUsageLog::create(['booking_id' => $b1->id, 'vehicle_id' => $b1->vehicle_id, 'driver_id' => $b1->driver_id, 'usage_date' => '2026-03-01', 'distance_km' => 120, 'notes' => 'Jakarta - Bandara Soekarno Hatta PP']);
        VehicleUsageLog::create(['booking_id' => $b1->id, 'vehicle_id' => $b1->vehicle_id, 'driver_id' => $b1->driver_id, 'usage_date' => '2026-03-02', 'distance_km' => 85, 'notes' => 'Antar jemput di area site']);
        VehicleUsageLog::create(['booking_id' => $b5->id, 'vehicle_id' => $b5->vehicle_id, 'driver_id' => $b5->driver_id, 'usage_date' => '2026-02-20', 'distance_km' => 250, 'notes' => 'Pengiriman peralatan dari gudang ke tambang']);
        VehicleUsageLog::create(['booking_id' => $b5->id, 'vehicle_id' => $b5->vehicle_id, 'driver_id' => $b5->driver_id, 'usage_date' => '2026-02-21', 'distance_km' => 180, 'notes' => 'Distribusi peralatan antar unit']);
    }
}
