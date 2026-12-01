<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'menu_package_name' =>
                'required|string|max:100|unique:menu_packages,menu_package_name',
            'per_head_cost' => 'required|numeric|min:0'
        ];
    }

    public function messages(): array
    {
        return [
            'menu_package_name.required' =>
                'Menu package name is required.',
            'menu_package_name.unique' =>
                'This menu package already exists.',
            'per_head_cost.required' =>
                'Price per head is required.',
            'per_head_cost.min' =>
                'Price cannot be negative.'
        ];
    }
}
