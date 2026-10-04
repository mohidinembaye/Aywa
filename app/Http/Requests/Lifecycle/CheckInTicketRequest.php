<?php

namespace App\Http\Requests\Lifecycle;

use Illuminate\Foundation\Http\FormRequest;

class CheckInTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string', 'min:3', 'max:64'],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => "Le code de suivi ou jeton QR code est obligatoire.",
            'token.string' => "Le jeton doit être une chaîne de caractères valide.",
            'token.min' => "Le jeton fourni est trop court.",
            'token.max' => "Le jeton fourni est trop long.",
        ];
    }
}
