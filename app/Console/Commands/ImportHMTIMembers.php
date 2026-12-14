<?php

namespace App\Console\Commands;

use App\Http\Controllers\MemberImportController;
use App\Jobs\SendMemberCredentialsJob;
use App\Models\Member;
use App\Models\MemberImportBatch;
use App\Models\MemberImportItem;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ImportHMTIMembers extends Command
{
    protected $signature = 'hmti:import-members
                            {--chunk=25 : Jumlah anggota per kelompok}
                            {--dry-run : Simulasi tanpa mengubah database}
                            {--retry-failed : Mengulang data yang gagal}';

    protected $description = 'Impor anggota HMTI secara bertahap dan aman';

    private const BATCH_KEY = 'hmti-gen30-gen31-2026-v1';

    public function handle(): int
    {
        /*
         * 1. Validasi ukuran kelompok.
         */
        $chunkSize = (int) $this->option('chunk');

        if ($chunkSize < 1 || $chunkSize > 100) {
            $this->error(
                'Ukuran kelompok harus antara 1 sampai 100.'
            );

            return self::FAILURE;
        }

        /*
         * 2. Pastikan queue menggunakan database.
         */
        if (config('queue.default') !== 'database') {
            $this->error(
                'Queue harus menggunakan database.'
            );

            return self::FAILURE;
        }

        /*
         * 3. Baca dan validasi file Excel.
         */
        $controller = app(MemberImportController::class);
        $result = $controller->readRecords();

        if (!empty($result['errors'])) {
            $this->error(
                'File Excel tidak dapat dibaca.'
            );

            foreach ($result['errors'] as $error) {
                $this->line($error);
            }

            return self::FAILURE;
        }

        $records = $result['records'];

        if (empty($records)) {
            $this->error(
                'Tidak ada data anggota ditemukan.'
            );

            return self::FAILURE;
        }

        /*
         * 4. Hitung hasil validasi.
         */
        $total = count($records);

        $ready = collect($records)
            ->where('status', 'Siap diimpor')
            ->count();

        $invalid = collect($records)
            ->where('status', 'Perlu diperiksa')
            ->count();

        /*
         * 5. Tampilkan ringkasan.
         */
        $this->newLine();
        $this->info('========== PEMERIKSAAN DATA HMTI ==========');

        $this->line("Total data Excel : {$total}");
        $this->line("Siap diimpor     : {$ready}");
        $this->line("Perlu diperiksa  : {$invalid}");
        $this->line("Ukuran kelompok  : {$chunkSize}");

        /*
         * 6. MODE DRY-RUN.
         *
         * Bagian ini harus berhenti sebelum pembuatan batch,
         * pembuatan akun, perubahan anggota, atau pengiriman email.
         */
        if ($this->option('dry-run')) {
            $this->newLine();

            if (
                $total === 228
                && $ready === 226
                && $invalid === 2
            ) {
                $this->info('DRY-RUN BERHASIL.');

                $this->info(
                    'Komposisi data sesuai target: '
                    . '226 siap dan 2 ditunda.'
                );
            } else {
                $this->warn(
                    'Jumlah data belum sesuai target awal.'
                );

                $this->warn(
                    'Target: 228 total, 226 siap, dan 2 ditunda.'
                );
            }

            $this->comment(
                'DRY-RUN hanya membaca data. '
                . 'Tidak ada perubahan database atau antrean email.'
            );

            return (
                $total === 228
                && $ready === 226
                && $invalid === 2
            ) ? self::SUCCESS : self::FAILURE;
        }

        /*
         * 7. Validasi komposisi sebelum impor sebenarnya.
         */
        if (
            $total !== 228
            || $ready !== 226
            || $invalid !== 2
        ) {
            $this->error(
                'Impor dibatalkan karena jumlah data tidak sesuai target.'
            );

            $this->warn(
                'Target: 228 total, 226 siap, dan 2 ditunda.'
            );

            return self::FAILURE;
        }

        /*
         * 8. Cari batch yang sudah ada.
         */
        $batch = MemberImportBatch::where(
            'batch_key',
            self::BATCH_KEY
        )->first();

        /*
         * 9. Buat batch pertama kali.
         */
        if (!$batch) {
            try {
                $batch = DB::transaction(function () use (
                    $records,
                    $invalid
                ) {
                    $newBatch = MemberImportBatch::create([
                        'batch_key' => self::BATCH_KEY,
                        'status' => 'processing',
                        'total_records' => count($records),
                        'imported_records' => 0,
                        'skipped_records' => $invalid,
                        'started_at' => now(),
                    ]);

                    foreach ($records as $record) {
                        MemberImportItem::create([
                            'member_import_batch_id' => $newBatch->id,
                            'source_file' => $record['file'],
                            'source_row' => $record['row'],
                            'nim' => $record['nim'],
                            'registration_number' =>
                                $record['registration_number'],
                            'name' => $record['name'],
                            'email' => $record['email'],
                            'phone' => $record['phone'],
                            'cohort_year' => $record['cohort_year'],
                            'existing_member_id' =>
                                $record['existing_member_id'],
                            'status' => $record['status'] === 'Siap diimpor'
                                ? 'pending'
                                : 'skipped',
                            'error_message' => empty($record['errors'])
                                ? null
                                : implode(' ', $record['errors']),
                        ]);
                    }

                    return $newBatch;
                }, 3);

            } catch (Throwable $e) {
                report($e);

                $this->error(
                    'Gagal membuat batch impor.'
                );

                $this->line($e->getMessage());

                return self::FAILURE;
            }

            $this->info(
                'Batch impor berhasil dibuat.'
            );

        } else {
            /*
             * 10. Cegah impor ulang batch selesai.
             */
            if ($batch->status === 'completed') {
                $this->error(
                    'Batch ini sudah selesai. Impor ulang dibatalkan.'
                );

                return self::FAILURE;
            }

            /*
             * 11. Periksa snapshot data Excel.
             */
            $storedItems = MemberImportItem::where(
                'member_import_batch_id',
                $batch->id
            )->get();

            if ($storedItems->count() !== $total) {
                $this->error(
                    'Jumlah baris Excel berubah dari snapshot awal.'
                );

                return self::FAILURE;
            }

            $sourceMap = [];

            foreach ($records as $record) {
                $key = $record['file'] . ':' . $record['row'];

                $sourceMap[$key] = $record;
            }

            foreach ($storedItems as $item) {
                $key = $item->source_file . ':' . $item->source_row;

                $record = $sourceMap[$key] ?? null;

                if (!$record) {
                    $this->error(
                        'Baris sumber tidak ditemukan: ' . $key
                    );

                    return self::FAILURE;
                }

                // Bandingkan data penting dengan snapshot.
                if (
                    $item->nim !== $record['nim']
                    || $item->registration_number
                        !== $record['registration_number']
                    || $item->name !== $record['name']
                    || strtolower($item->email)
                        !== strtolower($record['email'])
                    || $item->phone !== $record['phone']
                    || (int) $item->cohort_year
                        !== (int) $record['cohort_year']
                ) {
                    $this->error(
                        'Data Excel berubah dari snapshot awal. '
                        . 'Proses dibatalkan.'
                    );

                    return self::FAILURE;
                }
            }

            $this->info(
                'Snapshot Excel sesuai dengan batch sebelumnya.'
            );
        }

        /*
         * 12. Periksa item yang masih berstatus processing.
         */
        $stuck = MemberImportItem::where(
            'member_import_batch_id',
            $batch->id
        )->where('status', 'processing')->count();

        if ($stuck > 0) {
            $this->error(
                'Ditemukan item berstatus processing.'
            );

            $this->warn(
                'Periksa database terlebih dahulu. '
                . 'Tidak ada pemulihan otomatis.'
            );

            return self::FAILURE;
        }

        /*
         * 13. Ulangi data gagal hanya jika diminta.
         */
        if ($this->option('retry-failed')) {
            $retried = MemberImportItem::where(
                'member_import_batch_id',
                $batch->id
            )->where('status', 'failed')->update([
                'status' => 'pending',
                'error_message' => null,
            ]);

            $this->info(
                "Anggota yang dijadwalkan ulang: {$retried}"
            );
        }

        /*
         * 14. Hitung data yang menunggu.
         */
        $pendingCount = MemberImportItem::where(
            'member_import_batch_id',
            $batch->id
        )->where('status', 'pending')->count();

        $this->newLine();

        $this->info("Batch: {$batch->batch_key}");
        $this->info("Menunggu diproses: {$pendingCount}");
        $this->info("Ukuran kelompok: {$chunkSize}");

        if ($pendingCount === 0) {
            $this->info(
                'Tidak ada anggota yang menunggu diproses.'
            );

            return self::SUCCESS;
        }

        /*
         * 15. Proses data anggota secara bertahap.
         */
        $processed = 0;

        while (true) {
            $items = MemberImportItem::where(
                'member_import_batch_id',
                $batch->id
            )
                ->where('status', 'pending')
                ->orderBy('id')
                ->limit($chunkSize)
                ->get();

            if ($items->isEmpty()) {
                break;
            }

            foreach ($items as $item) {
                try {
                    $wasProcessed = DB::transaction(function () use (
                        $item
                    ) {
                        $lockedItem = MemberImportItem::whereKey(
                            $item->id
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Hindari pemrosesan ulang.
                        if ($lockedItem->status !== 'pending') {
                            return false;
                        }

                        $lockedItem->update([
                            'status' => 'processing',
                            'error_message' => null,
                        ]);

                        /*
                         * Pastikan email belum digunakan.
                         */
                        if (User::where(
                            'email',
                            $lockedItem->email
                        )->exists()) {
                            throw new \RuntimeException(
                                'Email sudah digunakan oleh akun lain.'
                            );
                        }

                        /*
                         * Buat password awal.
                         */
                        $initialPassword = Str::random(16);

                        /*
                         * Buat akun pengguna.
                         */
                        $user = User::create([
                            'name' => $lockedItem->name,
                            'email' => $lockedItem->email,
                            'password' => $initialPassword,
                            'role' => 'member',
                            'must_change_password' => true,
                        ]);

                        /*
                         * Hubungkan anggota lama atau buat anggota baru.
                         */
                        if ($lockedItem->existing_member_id) {
                            $member = Member::where(
                                'id',
                                $lockedItem->existing_member_id
                            )
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($member->user_id !== null) {
                                throw new \RuntimeException(
                                    'Anggota lama sudah mempunyai akun.'
                                );
                            }

                            // Pastikan identitas anggota cocok.
                            if (
                                $member->nim !== $lockedItem->nim
                                || strtolower($member->email ?? '')
                                    !== strtolower($lockedItem->email)
                                || $member->registration_number
                                    !== $lockedItem->registration_number
                            ) {
                                throw new \RuntimeException(
                                    'Identitas anggota lama tidak cocok.'
                                );
                            }

                            $member->update([
                                'user_id' => $user->id,
                            ]);

                        } else {
                            // Pastikan NIM belum terdaftar.
                            if (Member::where(
                                'nim',
                                $lockedItem->nim
                            )->exists()) {
                                throw new \RuntimeException(
                                    'NIM sudah terdaftar.'
                                );
                            }

                            $member = Member::create([
                                'user_id' => $user->id,
                                'nim' => $lockedItem->nim,
                                'registration_number' =>
                                    $lockedItem->registration_number,
                                'name' => $lockedItem->name,
                                'email' => $lockedItem->email,
                                'phone' => $lockedItem->phone,
                                'cohort_year' => $lockedItem->cohort_year,
                                'membership_status' => 'active',
                                'qr_token' => Str::random(64),
                            ]);
                        }

                        /*
                         * Enkripsi password sebelum masuk antrean.
                         */
                        $encryptedPassword = Crypt::encryptString(
                            $initialPassword
                        );

                        /*
                         * Masukkan email ke antrean database.
                         * Queue berada dalam transaksi yang sama.
                         */
                        SendMemberCredentialsJob::dispatch(
                            $lockedItem->name,
                            $lockedItem->nim,
                            $lockedItem->registration_number,
                            $lockedItem->email,
                            $encryptedPassword
                        );

                        /*
                         * Tandai item berhasil.
                         */
                        $lockedItem->update([
                            'status' => 'imported',
                            'user_id' => $user->id,
                            'member_id' => $member->id,
                            'error_message' => null,
                        ]);

                        return true;

                    }, 3);

                    if ($wasProcessed) {
                        $processed++;

                        $this->info(
                            "Berhasil: {$item->nim} "
                            . "({$processed}/{$pendingCount})"
                        );
                    }

                } catch (Throwable $e) {
                    report($e);

                    /*
                     * Transaksi sebelumnya rollback.
                     * Tandai item sebagai gagal.
                     */
                    MemberImportItem::whereKey($item->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'failed',
                            'error_message' => $e->getMessage(),
                        ]);

                    $this->error(
                        "Gagal: {$item->nim} - {$e->getMessage()}"
                    );
                }
            }
        }

        /*
         * 16. Hitung hasil akhir.
         */
        $imported = MemberImportItem::where(
            'member_import_batch_id',
            $batch->id
        )->where('status', 'imported')->count();

        $skipped = MemberImportItem::where(
            'member_import_batch_id',
            $batch->id
        )->where('status', 'skipped')->count();

        $failed = MemberImportItem::where(
            'member_import_batch_id',
            $batch->id
        )->where('status', 'failed')->count();

        $pending = MemberImportItem::where(
            'member_import_batch_id',
            $batch->id
        )->where('status', 'pending')->count();

        /*
         * 17. Perbarui status batch.
         */
        $batch->update([
            'status' => ($pending > 0 || $failed > 0)
                ? 'failed'
                : 'completed',

            'imported_records' => $imported,
            'skipped_records' => $skipped,

            'completed_at' => (
                $pending === 0 && $failed === 0
            ) ? now() : null,
        ]);

        /*
         * 18. Tampilkan ringkasan akhir.
         */
        $this->newLine();
        $this->info('========== HASIL IMPOR HMTI ==========');

        $this->info("Berhasil diimpor : {$imported}");
        $this->info("Dilewati         : {$skipped}");
        $this->info("Gagal            : {$failed}");
        $this->info("Menunggu         : {$pending}");

        return ($failed > 0 || $pending > 0)
            ? self::FAILURE
            : self::SUCCESS;
    }
}
