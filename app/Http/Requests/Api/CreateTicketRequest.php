<?php

namespace App\Http\Requests\Api;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'queue_id' => ['required', 'string', 'uuid', 'exists:queues,id'],
            'source' => ['nullable', 'string', Rule::in(['online', 'onsite'])],
            'channel' => ['nullable', 'string', Rule::in(['none', 'email', 'sms', 'whatsapp'])],
            'destination' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'queue_id.required' => 'L\'identifiant de la file d\'attente est obligatoire.',
            'queue_id.uuid' => 'L\'identifiant de la file doit être un UUID valide.',
            'queue_id.exists' => 'La file d\'attente spécifiée n\'existe pas.',
            'source.in' => 'La source du ticket doit être soit online, soit onsite.',
            'channel.in' => 'Le canal de notification choisi n\'est pas valide.',
        ];
    }
}
