<?php

use Illuminate\Support\Facades\Schedule;

// Membuat jadwal piket setiap hari pukul 00.05 WIB.
Schedule::command('app:generate-daily-duty-schedule')
    ->dailyAt('00:05')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Membuat dan menutup sesi QR secara otomatis.
Schedule::command('app:manage-duty-attendance-sessions')
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();