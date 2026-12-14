<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class MemberImportController extends Controller
{
    /**
     * Lokasi file Excel dan tahun angkatan.
     */
    private function importFiles(): array
    {
        return [
            [
                'path' => storage_path('app/imports/GEN 30.xlsx'),
                'angkatan' => 2023,
            ],
            [
                'path' => storage_path('app/imports/GEN 31.xlsx'),
                'angkatan' => 2024,
            ],
        ];
    }

    /**
     * Membaca dan memvalidasi data Excel.
     */
    public function readRecords(): array
    {
        $records = [];
        $fileErrors = [];

        $seen = [
            'nim' => [],
            'email' => [],
            'registration_number' => [],
        ];

        foreach ($this->importFiles() as $file) {
            if (!file_exists($file['path'])) {
                $fileErrors[] = 'File tidak ditemukan: '
                    . basename($file['path']);

                continue;
            }

            try {
                $spreadsheet = IOFactory::load($file['path']);
                $sheet = $spreadsheet->getActiveSheet();

                $rows = $sheet->toArray(
                    null,
                    true,
                    true,
                    true
                );

                if (empty($rows[1])) {
                    $fileErrors[] = 'Header tidak ditemukan: '
                        . basename($file['path']);

                    $spreadsheet->disconnectWorksheets();

                    continue;
                }

                // Membaca header Excel.
                $headers = [];

                foreach ($rows[1] as $column => $header) {
                    if (
                        $header !== null
                        && trim((string) $header) !== ''
                    ) {
                        $headers[trim((string) $header)] = $column;
                    }
                }

                // Mengambil nilai berdasarkan nama kolom.
                $getValue = function (
                    array $row,
                    array $aliases
                ) use ($headers): string {
                    foreach ($aliases as $alias) {
                        if (isset($headers[$alias])) {
                            $value = trim(
                                (string) ($row[$headers[$alias]] ?? '')
                            );

                            if ($value !== '') {
                                return $value;
                            }
                        }
                    }

                    return '';
                };

                // Membaca setiap baris anggota.
                foreach (
                    array_slice($rows, 1, null, true)
                    as $rowNumber => $row
                ) {
                    $nim = $getValue($row, [
                        'Nomor Induk Mahasiswa (NIM)',
                    ]);

                    $email = strtolower($getValue($row, [
                        'Email',
                        'Email Address',
                    ]));

                    $registrationNumber = $getValue($row, [
                        'Nomor Registrasi',
                        'No. Registrasi',
                    ]);

                    $name = $getValue($row, [
                        'Nama Lengkap',
                    ]);

                    $phone = $getValue($row, [
                        'Nomor WhatsApp',
                        'Nomor WA',
                        'Nomor HP',
                    ]);

                    // Lewati baris kosong.
                    if (
                        !$nim
                        && !$email
                        && !$registrationNumber
                        && !$name
                    ) {
                        continue;
                    }

                    $rowErrors = [];

                    // Validasi kelengkapan data.
                    foreach ([
                        'NIM' => $nim,
                        'Email' => $email,
                        'Nomor registrasi' => $registrationNumber,
                        'Nama lengkap' => $name,
                        'Nomor telepon' => $phone,
                    ] as $label => $value) {
                        if ($value === '') {
                            $rowErrors[] = "$label kosong.";
                        }
                    }

                    // Validasi format email.
                    if (
                        $email !== ''
                        && !filter_var($email, FILTER_VALIDATE_EMAIL)
                    ) {
                        $rowErrors[] = 'Format email tidak valid.';
                    }

                    // Validasi duplikasi di dalam Excel.
                    foreach ([
                        'nim' => $nim,
                        'email' => $email,
                        'registration_number' => $registrationNumber,
                    ] as $field => $value) {
                        if ($value === '') {
                            continue;
                        }

                        $normalized = strtolower($value);

                        if (isset($seen[$field][$normalized])) {
                            $rowErrors[] =
                                "Duplikat $field di dalam file Excel.";
                        } else {
                            $seen[$field][$normalized] = true;
                        }
                    }

                    // Mencari benturan data anggota di database.
                    $memberQuery = Member::query();

                    if ($nim !== '') {
                        $memberQuery->orWhere('nim', $nim);
                    }

                    if ($email !== '') {
                        $memberQuery->orWhere('email', $email);
                    }

                    if ($registrationNumber !== '') {
                        $memberQuery->orWhere(
                            'registration_number',
                            $registrationNumber
                        );
                    }

                    $memberMatches = $memberQuery->get();

                    $existingMember = null;

                    if ($memberMatches->isNotEmpty()) {
                        $exactMatches = $memberMatches->filter(
                            function ($member) use (
                                $nim,
                                $email,
                                $registrationNumber
                            ) {
                                return $member->nim === $nim
                                    && strtolower($member->email ?? '') === $email
                                    && $member->registration_number === $registrationNumber;
                            }
                        );

                        // Data lama hanya boleh dihubungkan jika
                        // identitas cocok dan belum mempunyai akun.
                        if (
                            $memberMatches->count() === 1
                            && $exactMatches->count() === 1
                            && $exactMatches->first()->user_id === null
                        ) {
                            $existingMember = $exactMatches->first();
                        } else {
                            $rowErrors[] =
                                'Terdapat benturan dengan data anggota di database.';
                        }
                    }

                    // Periksa penggunaan email oleh akun lain.
                    if (
                        $email !== ''
                        && User::where('email', $email)->exists()
                    ) {
                        $rowErrors[] =
                            'Email sudah digunakan oleh akun pengguna.';
                    }

                    // Simpan hasil pembacaan.
                    $records[] = [
                        'file' => basename($file['path']),
                        'row' => $rowNumber,
                        'name' => $name,
                        'nim' => $nim,
                        'email' => $email,
                        'registration_number' => $registrationNumber,
                        'phone' => $phone,
                        'cohort_year' => $file['angkatan'],
                        'existing_member_id' => $existingMember?->id,
                        'status' => empty($rowErrors)
                            ? 'Siap diimpor'
                            : 'Perlu diperiksa',
                        'errors' => $rowErrors,
                    ];
                }

                $spreadsheet->disconnectWorksheets();

            } catch (Throwable $e) {
                $fileErrors[] = basename($file['path'])
                    . ': '
                    . $e->getMessage();
            }
        }

        return [
            'records' => $records,
            'errors' => $fileErrors,
        ];
    }

    /**
     * Halaman preview impor anggota.
     */
    public function preview(): View
    {
        $result = $this->readRecords();

        $records = $result['records'];

        return view('members.import-preview', [
            'records' => $records,
            'fileErrors' => $result['errors'],
            'total' => count($records),

            'ready' => collect($records)
                ->where('status', 'Siap diimpor')
                ->count(),

            'invalid' => collect($records)
                ->where('status', 'Perlu diperiksa')
                ->count(),
        ]);
    }

    /**
     * Impor massal tidak dijalankan melalui browser.
     * Proses impor hanya boleh dilakukan melalui Artisan Command.
     */
    public function import(): RedirectResponse
    {
        return redirect()
            ->route('members.import.preview')
            ->with(
                'error',
                'Impor massal sekarang hanya dapat dijalankan melalui Artisan Command.'
            );
    }
}
