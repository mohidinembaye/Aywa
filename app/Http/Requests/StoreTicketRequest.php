<?php

namespace App\Http\Requests;

use App\Data\CreateTicketInput;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation de forme pour la création d'un ticket.
     * Note architecturale : Ne valide JAMAIS l'état actif du service ou l'ouverture de la file.
     * Cette responsabilité appartient exclusivement au TicketService.
     */
    public function rules(): array
    {
        $channel = $this->input('channel');

        $destinationRules = ['nullable', 'string', 'max:100'];
        if (in_array($channel, [NotificationChannel::EMAIL->value, NotificationChannel::SMS->value, NotificationChannel::WHATSAPP->value], true)) {
            $destinationRules[] = 'required';
        }
        if ($channel === NotificationChannel::EMAIL->value) {
            $destinationRules[] = 'email';
        }

        return [
            'service_id' => ['required', 'string'],
            'channel' => ['nullable', 'string', Rule::enum(NotificationChannel::class)],
            'destination' => $destinationRules,
            'source' => ['nullable', 'string', Rule::in([TicketSource::ONLINE->value, TicketSource::ONSITE->value])],
        ];
    }

    /**
     * Messages d'erreur de validation formulés en français.
     */
    public function messages(): array
    {
        return [
            'service_id.required' => 'Le choix d\'un service est obligatoire.',
            'service_id.string' => 'L\'identifiant du service est invalide.',
            'channel.enum' => 'Le canal d\'alerte sélectionné est invalide.',
            'destination.required' => 'Les coordonnées de contact sont obligatoires lorsque ce canal est choisi.',
            'destination.email' => 'L\'adresse e-mail saisie est invalide.',
            'destination.max' => 'Les coordonnées de contact ne doivent pas dépasser 100 caractères.',
            'source.in' => 'La source du ticket est invalide.',
        ];
    }

    /**
     * Convertit la requête HTTP validée en DTO d'entrée CreateTicketInput.
     */
    public function toInput(?string $createdByUserId = null): CreateTicketInput
    {
        $sourceValue = $this->input('source');
        $channelValue = $this->input('channel');

        $source = $sourceValue ? TicketSource::tryFrom($sourceValue) ?? TicketSource::ONLINE : TicketSource::ONLINE;
        $channel = $channelValue ? NotificationChannel::tryFrom($channelValue) ?? NotificationChannel::NONE : NotificationChannel::NONE;

        return new CreateTicketInput(
            serviceId: (string) $this->input('service_id'),
            source: $source,
            channel: $channel,
            destination: $this->input('destination'),
            createdByUserId: $createdByUserId,
        );
    }
}
