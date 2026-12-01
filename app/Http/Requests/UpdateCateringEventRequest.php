<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCateringEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_name' => 'sometimes|required|string|max:150',
            'client_phone' => 'sometimes|required|string|max:20',
            'venue_address' => 'sometimes|required|string|max:1000',
            'package_id' => 'sometimes|required|exists:menu_packages,package_id',
            'event_date' => 'sometimes|required|date',
            'guest_count' => 'sometimes|required|integer|min:1',
            'extra_waiter_count' => 'sometimes|required|integer|min:1',
            'waiter_rate' => 'sometimes|required|numeric|min:0',
            'deposit_amount' => 'sometimes|numeric|min:0'
        ];
    }

    public function messages(): array
    {
        return [
            'package_id.exists' => 'Selected package is invalid.',
            'guest_count.min' => 'At least one guest is required.',
            'extra_waiter_count.min' => 'Waiter count must be at least 1.'
        ];
    }
}
