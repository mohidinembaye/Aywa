<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CheckInTicketRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:500'],
            'host_user_id' => [auth()->check() ? 'nullable' : 'required', 'string', 'uuid', 'exists:users,id'],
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
            'code.required' => 'Le code de suivi ou jeton QR du ticket est obligatoire.',
            'host_user_id.required' => 'L\'identifiant de l\'hôte est obligatoire lorsque l\'utilisateur n\'est pas authentifié.',
            'host_user_id.uuid' => 'L\'identifiant de l\'hôte doit être un UUID valide.',
            'host_user_id.exists' => 'L\'hôte spécifié est introuvable.',
        ];
    }
}
