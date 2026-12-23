<?php

namespace App\Notifications\Concerns;

use Illuminate\Notifications\Messages\MailMessage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

trait EmbedsCaaKaAgriFarmLogo
{
    public const LOGO_CONTENT_ID = 'caakaagrifarm-logo@caakaagrifarm';

    protected function embedLogo(MailMessage $mailMessage): MailMessage
    {
        return $mailMessage->withSymfonyMessage(function (Email $message): void {
            $message->addPart(
                (new DataPart(
                    new File(public_path('images/CaaKaAgriFarm_Logo.jpg')),
                    'CaaKaAgriFarm_Logo.jpg',
                    'image/jpeg'
                ))
                    ->asInline()
                    ->setContentId(self::LOGO_CONTENT_ID)
            );
        });
    }
}
