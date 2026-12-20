<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Actions;

use App\Modules\Interoperability\ConnectionManagement\Services\IntegrationCredentialService;
use App\Modules\Interoperability\DataExchange\Services\ExchangeService;
use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use App\Modules\Interoperability\IntegrationGateway\Services\InboundMessageService;
use App\Modules\Interoperability\Synchronization\Services\SynchronizationService;
use Illuminate\Http\Request;

/** Sends a stored message through the import again, from the copy kept for it (gap G-19). */
final class ReplayInboundMessage
{
    public function __construct(
        private ExchangeService $exchanges,
        private InboundMessageService $messages,
        private SynchronizationService $runs,
        private IntegrationCredentialService $credentials,
    ) {}

    /** Call inside the request's transaction. */
    public function handle(Request $request, InboundMessage $message): InboundMessage
    {
        abort_if(! $message->isReplayable(), 409, 'This message cannot be replayed.');
        abort_if($message->channel !== InboundMessage::CHANNEL_FHIR, 409, 'Only FHIR bundles can be imported.');
        $connection = $message->connection;
        abort_unless($connection !== null && $this->credentials->works($connection), 409, 'This connection is not active.');

        [$exchange, $new] = $this->exchanges->receive($request, $connection, $message->message_key, (string) $message->payload);
        if ($new || $exchange->isRetryable()) {
            $this->runs->run($request, $connection, [$exchange]);
            $exchange->refresh();
        }

        return $this->messages->complete($message->refresh(), $exchange);
    }
}
