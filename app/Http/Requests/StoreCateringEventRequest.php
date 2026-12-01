<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCateringEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_id' => 'required|string|max:20|unique:catering_events,booking_id',
            'client_name' => 'required|string|max:150',
            'client_phone' => 'required|string|max:20',
            'venue_address' => 'required|string|max:1000',
            'package_id' => 'required|exists:menu_packages,package_id',
            'event_date' => 'required|date',
            'guest_count' => 'required|integer|min:1',
            'extra_waiter_count' => 'required|integer|min:1',
            'waiter_rate' => 'required|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0'
        ];
    }

    public function messages(): array
    {
        return [
            'booking_id.unique' => 'Booking ID already exists.',
            'client_name.required' => 'Client name is required.',
            'client_phone.required' => 'Phone number is required.',
            'venue_address.required' => 'Venue address is required.',
            'package_id.exists' => 'Selected menu package does not exist.',
            'guest_count.min' => 'Guest count must be at least 1.',
            'extra_waiter_count.required' => 'Waiter count is required.',
            'waiter_rate.min' => 'Waiter rate cannot be negative.'
        ];
    }
}
