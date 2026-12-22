<?php

namespace App\Notifications;

use App\Notifications\Concerns\EmbedsCaaKaAgriFarmLogo;
use Illuminate\Auth\Notifications\ResetPassword;

class ResetPasswordNotification extends ResetPassword
{
    use EmbedsCaaKaAgriFarmLogo;

    public function toMail($notifiable)
    {
        return $this->embedLogo(parent::toMail($notifiable));
    }
}
