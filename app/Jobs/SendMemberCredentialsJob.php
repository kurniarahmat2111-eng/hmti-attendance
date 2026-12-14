<?php

namespace App\Jobs;

use App\Mail\MemberCredentialsMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMemberCredentialsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300, 600];

    private string $memberName;
    private string $nim;
    private string $registrationNumber;
    private string $email;
    private string $encryptedPassword;

    public function __construct(
        string $memberName,
        string $nim,
        string $registrationNumber,
        string $email,
        string $encryptedPassword
    ) {
        $this->memberName = $memberName;
        $this->nim = $nim;
        $this->registrationNumber = $registrationNumber;
        $this->email = $email;
        $this->encryptedPassword = $encryptedPassword;
    }

    public function handle(): void
    {
        Mail::to($this->email)->send(
            new MemberCredentialsMail(
                $this->memberName,
                $this->nim,
                $this->registrationNumber,
                $this->email,
                $this->encryptedPassword
            )
        );
    }
}
