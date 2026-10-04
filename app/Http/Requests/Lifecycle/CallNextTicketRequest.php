<?php

namespace App\Http\Requests\Lifecycle;

use Illuminate\Foundation\Http\FormRequest;

class CallNextTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'queue_id' => ['required', 'string', 'uuid', 'exists:queues,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'queue_id.required' => "L'identifiant de la file d'attente est obligatoire.",
            'queue_id.uuid' => "L'identifiant de la file d'attente doit être un UUID valide.",
            'queue_id.exists' => "La file d'attente spécifiée n'existe pas.",
        ];
    }
}
