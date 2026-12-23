<?php

namespace Tests\Feature\Auth;

use App\Notifications\ResetPasswordNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_reset_password_email_omits_the_fallback_url_text(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use ($user) {
            $message = $notification->toMail($user);
            $email = html_entity_decode($message->render());

            $this->assertStringContainsString('/reset-password/'.$notification->token, $email);
            $this->assertStringNotContainsString('copy and paste the URL below', $email);
            $this->assertStringContainsString(
                'cid:'.ResetPasswordNotification::LOGO_CONTENT_ID,
                $email
            );
            $this->assertStringContainsString('@2026 CaaKaAgriFarm. All rights reserved.', $email);
            $this->assertStringContainsString('background-color: #eaf4e9', $email);
            $this->assertStringContainsString('background-color: #286b32', $email);

            $symfonyMessage = new Email();
            foreach ($message->callbacks as $callback) {
                $callback($symfonyMessage);
            }

            $this->assertCount(1, $symfonyMessage->getAttachments());
            $this->assertSame(
                ResetPasswordNotification::LOGO_CONTENT_ID,
                $symfonyMessage->getAttachments()[0]->getContentId()
            );

            return true;
        });
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
