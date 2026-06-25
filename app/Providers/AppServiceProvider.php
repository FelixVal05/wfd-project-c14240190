<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Transport\AbstractHttpTransport;
use Symfony\Component\Mime\RawMessage;
use Symfony\Component\Mime\Message;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Mail::extend('mailtrap', function (array $config) {
            return new class(null, app(\Symfony\Contracts\HttpClient\HttpClientInterface::class)) extends AbstractHttpTransport {
                
                protected function doSend(RawMessage $message): SentMessage
                {
                    $email = Message::fromTemplate($message);
                    
                    // Mengambil nilai dari Railway Variables kamu
                    $token = env('MAILTRAP_API_TOKEN');

                    // Tembak langsung ke API Mailtrap Production
                    $response = Http::withHeaders([
                        'Authorization' => "Bearer {$token}",
                        'Accept' => 'application/json',
                    ])->post('https://send.api.mailtrap.io/api/send', [
                        'from' => [
                            'email' => $email->getFrom()[0]->getAddress(),
                            'name' => $email->getFrom()[0]->getName() ?: 'Web App'
                        ],
                        'to' => collect($email->getTo())->map(fn($t) => ['email' => $t->getAddress()])->toArray(),
                        'subject' => $email->getSubject(),
                        'text' => $email->getTextBody(),
                        'html' => $email->getHtmlBody(),
                    ]);

                    if (!$response->successful()) {
                        throw new \Exception('Mailtrap API Error: ' . $response->body());
                    }

                    return new SentMessage($message, new Dsn('mailtrap', 'localhost'));
                }

                public function __toString(): string
                {
                    return 'mailtrap-direct-api';
                }
            };
        });
    }
}
