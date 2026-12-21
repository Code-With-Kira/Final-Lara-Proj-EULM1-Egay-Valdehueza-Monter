<?php

namespace App\Notifications;

use App\Notifications\Concerns\EmbedsCaaKaAgriFarmLogo;
use Illuminate\Auth\Notifications\VerifyEmail;

class VerifyEmailNotification extends VerifyEmail
{
    use EmbedsCaaKaAgriFarmLogo;

    public function toMail($notifiable)
    {
        return $this->embedLogo(parent::toMail($notifiable));
    }
}
