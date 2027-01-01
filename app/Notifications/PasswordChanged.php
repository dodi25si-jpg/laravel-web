<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChanged extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Password Anda berhasil diganti')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Password akun Kantinku Anda baru saja diganti pada '.now('Asia/Jakarta')->format('d-m-Y H:i').' WIB.')
            ->line('Jika bukan Anda yang melakukannya, segera gunakan menu Lupa Password.')
            ->salutation('Salam, Kantinku');
    }
}
