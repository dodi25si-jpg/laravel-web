<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email #1 - dikirim saat REGISTRASI.
 * Berisi info akun + tautan reset password agar user bisa menentukan password sendiri.
 */
class WelcomeUser extends Notification
{
    use Queueable;

    /**
     * @param  string  $token  Token reset password (dibuat lewat Password::createToken()).
     */
    public function __construct(public string $token)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ]);

        $expire = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat pada Sistem Management.')
            ->line('Berikut informasi akun Anda:')
            ->line('Nama: ' . $notifiable->name)
            ->line('Email: ' . $notifiable->email)
            ->line('Klik tombol di bawah ini untuk mengatur (reset) password akun Anda.')
            ->action('Reset Password', $resetUrl)
            ->line('Tautan ini berlaku selama ' . $expire . ' menit.')
            ->line('Jika Anda tidak merasa membuat akun ini, abaikan email ini.')
            ->salutation('Salam, Sistem Management');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
