<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\WebserviceLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Throwable;

class SendTicketToWebservice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // تلاش نامحدود
    public $tries = 0;

    // مدت زمان اجرای درخواست
    public $timeout = 30;

    public function __construct(
        public int $ticketId
    ) {}

    public function handle(): void
    {
        $ticket = Ticket::with('messages')->findOrFail($this->ticketId);

        $payload = [
            'ticket_id' => $ticket->id,
            'status' => $ticket->status,
            'messages' => $ticket->messages->map(function ($message) {
                return [
                    'user_id' => $message->user_id,
                    'message' => $message->message,
                    'created_at' => $message->created_at,
                ];
            })->values()->toArray(),
        ];

        try {

            $response = Http::timeout(20)
                ->post(config('app.url') . '/api/webservice', $payload);

            WebserviceLog::create([
                'ticket_id' => $ticket->id,
                'attempt_number' => $this->attempts(),
                'success' => $response->successful(),
                'response_code' => $response->status(),
                'request_payload' => $payload,
                'response_body' => $response->body(),
                'error_message' => $response->successful()
                    ? null
                    : 'Webservice returned unsuccessful response.',
            ]);

            if (!$response->successful()) {
                $this->release(60);
                return;
            }

        } catch (Throwable $e) {

            WebserviceLog::create([
                'ticket_id' => $ticket->id,
                'attempt_number' => $this->attempts(),
                'success' => false,
                'response_code' => null,
                'request_payload' => $payload,
                'response_body' => null,
                'error_message' => $e->getMessage(),
            ]);

            $this->release(60);
        }
    }
}
