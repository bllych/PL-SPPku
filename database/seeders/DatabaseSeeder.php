<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Student;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ski.sch.id'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Daftar siswa Kelas 12 (33 siswa)
        $grade12Students = [
            ['Alfredy Rudi', '12 TKJ 1'],
            ['Alice Holly Kristy', '12 TKJ 1'],
            ['Amos Mikhael', '12 TKJ 2'],
            ['Arianto Widodo Putro', '12 TKJ 2'],
            ['Aricks Wijaya', '12 TKJ 2'],
            ['Arthur Sebastian Felix', '12 BiD'],
            ['Audrey Evelyn', '12 TKJ 3'],
            ['Axelle Questine F. T.', '12 TKJ 2'],
            ['Charles', '12 AKL'],
            ['Daniel Riady', '12 TKJ 3'],
            ['David Aditya Wijaya', '12 TKJ 3'],
            ['Davin Aurelio Yu', '12 AKL'],
            ['Eduardo Gunawan', '12 TKJ 1'],
            ['Edward Cornelius', '12 TKJ 3'],
            ['Elvan Emmanuel Firdellia', '12 TKJ 1'],
            ['Enrico Samura', '12 TKJ 2'],
            ['Ericxander', '12 BiD'],
            ['Ethan Francis', '12 BiD'],
            ['Gevin Lionel', '12 TKJ 3'],
            ['Gracia Queen Anastacia', '12 AKL'],
            ['Juan Felix Kantoro', '12 AKL'],
            ['Justin Geraldo', '12 TKJ 3'],
            ['Louis Chai', '12 BiD'],
            ['Michael Robert Yandi', '12 TKJ 3'],
            ['Nicholas Richie Rainhart', '12 TKJ 1'],
            ['Nichole Angelly', '12 BiD'],
            ['Ryo Marvel', '12 TKJ 2'],
            ['Silvio Christian Lim', '12 BiD'],
            ['Vido Faresky', '12 AKL'],
            ['Vinno Alvian Chow', '12 AKL'],
            ['Vincent William', '12 TKJ 1'],
            ['Virgilio Lawrence', '12 AKL'],
            ['Yansen', '12 TKJ 1'],
        ];

        // Daftar siswa Kelas 11 (21 siswa)
        $grade11Students = [
            ['Britania Fisichella', '11 TKJ 2'],
            ['Adrian Pratama', '11 TKJ 1'],
            ['Beatrice Natalia', '11 TKJ 1'],
            ['Calvin Wijaya', '11 TKJ 2'],
            ['Clarissa Angelica', '11 TKJ 2'],
            ['Darren Alexander', '11 TKJ 3'],
            ['Felicia Tan', '11 AKL'],
            ['Gabriel Christian', '11 AKL'],
            ['Hanna Putri', '11 AKL'],
            ['Ivan Kurniawan', '11 BiD'],
            ['Jessica Lim', '11 BiD'],
            ['Kevin Sebastian', '11 TKJ 1'],
            ['Laura Anastasia', '11 TKJ 2'],
            ['Matthew Gunawan', '11 TKJ 3'],
            ['Natasha Evelyn', '11 AKL'],
            ['Owen Hartono', '11 BiD'],
            ['Patricia Aurelia', '11 TKJ 1'],
            ['Rafael Susanto', '11 TKJ 2'],
            ['Stephanie Chandra', '11 AKL'],
            ['Timothy Halim', '11 BiD'],
            ['Valencia Gozali', '11 TKJ 3'],
        ];

        // Daftar siswa Kelas 10 (21 siswa)
        $grade10Students = [
            ['Billy', '10 BiD'],
            ['Alden Wijaya', '10 TKJ 1'],
            ['Bianca Florencia', '10 TKJ 1'],
            ['Christian Saputra', '10 TKJ 2'],
            ['Devin Tantono', '10 TKJ 2'],
            ['Eleanor Grace', '10 TKJ 3'],
            ['Fabian Nugroho', '10 AKL'],
            ['Giselle Angeline', '10 AKL'],
            ['Hendrik Setiawan', '10 AKL'],
            ['Irene Kusuma', '10 BiD'],
            ['Jason Lie', '10 BiD'],
            ['Keiko Santoso', '10 TKJ 1'],
            ['Leonard Chandra', '10 TKJ 2'],
            ['Michelle Tjandra', '10 TKJ 3'],
            ['Nathaniel Ong', '10 AKL'],
            ['Olivia Salim', '10 BiD'],
            ['Patrick Winata', '10 TKJ 1'],
            ['Queenie Tanzil', '10 TKJ 2'],
            ['Raymond Surya', '10 AKL'],
            ['Sharon Widjaja', '10 BiD'],
            ['Tristan Darmawan', '10 TKJ 3'],
        ];

        $allStudents = array_merge($grade12Students, $grade11Students, $grade10Students);

        $paymentMethods = ['BCA Virtual Account', 'Transfer Bank', 'Tunai Tata Usaha'];
        $seededTransactionNotes = [
            'Pembayaran terverifikasi',
            'Menunggu verifikasi admin',
            'Transaksi ditolak',
        ];
        $usedEmails = [];

        foreach ($allStudents as $index => [$studentName, $class]) {
            $nisn = sprintf('005%07d', ($index + 1) * 197351 % 10000000);
            $nis  = sprintf('2%05d', ($index + 1) * 2791 % 100000);

            $firstName = Str::slug(Str::before(trim($studentName), ' '));
            $code = ($index % 5) + 1;
            $email = sprintf('%s.%03d@ski.sch.id', $firstName, $code);

            while (isset($usedEmails[$email])) {
                $code = ($code % 5) + 1;
                $email = sprintf('%s.%03d@ski.sch.id', $firstName, $code);
            }
            $usedEmails[$email] = true;

            $major = match (true) {
                str_contains($class, 'TKJ') => 'Teknik Komputer dan Jaringan',
                str_contains($class, 'AKL') => 'Akuntansi dan Keuangan Lembaga',
                str_contains($class, 'BiD') => 'Bisnis Digital',
                default => 'Umum',
            };

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $studentName,
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]
            );

            $student = Student::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nisn'        => $nisn,
                    'nis'         => $nis,
                    'class'       => $class,
                    'major'       => $major,
                    'school_year' => '2026/2027',
                ]
            );

            // Variasi bulan mulai menunggak per siswa (7=Jul .. 12=Des / lunas s.d. Nov)
            $firstUnpaidMonth = match ($index % 6) {
                0 => 12, // Lunas penuh Jul - Nov
                1 => 11, // Lunas Jul - Okt, menunggak Nov
                2 => 10, // Lunas Jul - Sep, menunggak Okt - Nov
                3 => 9,  // Lunas Jul - Agu, menunggak Sep - Nov
                4 => 8,  // Lunas Jul, menunggak Agu - Nov
                default => 7, // Menunggak sejak Jul
            };

            $isPendingNovember = $firstUnpaidMonth <= 11 && ($index % 5 === 1);
            $isRejectedNovember = $firstUnpaidMonth <= 11 && ($index % 9 === 4);

            $bills = $this->createAcademicYearBills($student, $firstUnpaidMonth);
            $billIds = array_map(static fn (Bill $bill): int => $bill->id, $bills);

            Transaction::query()
                ->whereIn('bill_id', $billIds)
                ->whereIn('note', $seededTransactionNotes)
                ->delete();

            foreach ($bills as $month => $bill) {
                $transactionStatus = match (true) {
                    $bill->status === 'paid' => 'verified',
                    $month === 11 && $isPendingNovember => 'pending',
                    $month === 11 && $isRejectedNovember => 'rejected',
                    default => null,
                };

                if ($transactionStatus === null) {
                    continue;
                }

                $transactionDate = $bill->due_date->copy();

                if ($transactionStatus === 'verified') {
                    $transactionDate->subDays(($index + $month) % 10 + 1);
                } else {
                    $transactionDate->addDays(($index + $month) % 4 + 1);
                }

                $transactionDate->setTime(9 + ($index % 8), ($index * 11 + $month) % 60);
                $methodIndex = ($index + $month) % count($paymentMethods);

                Transaction::updateOrCreate(
                    ['bill_id' => $bill->id],
                    [
                        'user_id' => $user->id,
                        'amount' => $bill->amount,
                        'payment_method' => $paymentMethods[$methodIndex],
                        'transaction_date' => $transactionDate,
                        'proof_image' => 'images/receipt.png',
                        'status' => $transactionStatus,
                        'verified_at' => $transactionStatus === 'verified'
                            ? $transactionDate->copy()->addHours(($index % 2) + 1)
                            : null,
                        'note' => match ($transactionStatus) {
                            'verified' => 'Pembayaran terverifikasi',
                            'pending' => 'Menunggu verifikasi admin',
                            'rejected' => 'Transaksi ditolak',
                        },
                    ]
                );
            }
        }
    }

    /**
     * @return array<int, Bill>
     */
    private function createAcademicYearBills(Student $student, int $firstUnpaidMonth): array
    {
        $schoolYear = '2026/2027';
        $billingPeriods = [];

        foreach (range(7, 12) as $month) {
            $billingPeriods[] = [
                'month' => $month,
                'calendar_year' => 2026,
            ];
        }

        foreach (range(1, 6) as $month) {
            $billingPeriods[] = [
                'month' => $month,
                'calendar_year' => 2027,
            ];
        }

        $bills = [];

        foreach ($billingPeriods as $period) {
            $month = $period['month'];

            if ($month >= 7 && $month <= 11) {
                $status = $month < $firstUnpaidMonth ? 'paid' : 'unpaid';
            } else {
                $status = 'unpaid';
            }

            $bills[$month] = Bill::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'month' => $month,
                    'school_year' => $schoolYear,
                ],
                [
                    'amount' => 840000,
                    'due_date' => sprintf('%04d-%02d-15', $period['calendar_year'], $month),
                    'status' => $status,
                ]
            );
        }

        return $bills;
    }
}