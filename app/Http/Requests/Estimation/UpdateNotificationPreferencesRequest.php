<?php

namespace App\Http\Requests\Estimation;

use App\Enums\NotificationChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNotificationPreferencesRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'channel' => ['required', 'string', Rule::in(['email', 'sms', 'whatsapp', 'none'])],
            'destination' => [
                Rule::requiredIf(fn () => in_array($this->input('channel'), ['email', 'sms', 'whatsapp'])),
                'nullable',
                'string',
                'max:100',
                function ($attribute, $value, $fail) {
                    if ($this->input('channel') === 'email' && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $fail('L\'adresse e-mail renseignée n\'est pas valide.');
                    }
                },
            ],
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'channel.required' => 'Veuillez sélectionner un canal de notification.',
            'channel.in' => 'Le canal sélectionné n\'est pas valide.',
            'destination.required' => 'Le champ destination (numéro ou e-mail) est obligatoire pour ce canal.',
            'destination.max' => 'La destination ne peut pas dépasser 100 caractères.',
        ];
    }
}
