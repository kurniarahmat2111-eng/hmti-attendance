<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Crypt;

class MemberCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $memberName;
    public string $nim;
    public string $registrationNumber;
    public string $loginEmail;

    private string $encryptedPassword;

    public function __construct(
        string $memberName,
        string $nim,
        string $registrationNumber,
        string $loginEmail,
        string $encryptedPassword
    ) {
        $this->memberName = $memberName;
        $this->nim = $nim;
        $this->registrationNumber = $registrationNumber;
        $this->loginEmail = $loginEmail;

        // Password tetap terenkripsi selama berada di antrean email.
        $this->encryptedPassword = $encryptedPassword;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Informasi Akun HMTI Attendance'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.member-credentials',
            with: [
                'memberName' => $this->memberName,
                'nim' => $this->nim,
                'registrationNumber' => $this->registrationNumber,
                'loginEmail' => $this->loginEmail,

                // Dekripsi hanya ketika email akan dikirim.
                'initialPassword' => Crypt::decryptString(
                    $this->encryptedPassword
                ),
            ]
        );
    }
}
