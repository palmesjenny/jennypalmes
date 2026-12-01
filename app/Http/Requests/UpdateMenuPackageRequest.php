<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'menu_package_name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('menu_packages', 'menu_package_name')
                    ->ignore($id, 'package_id')
            ],
            'per_head_cost' => 'sometimes|required|numeric|min:0'
        ];
    }

    public function messages(): array
    {
        return [
            'menu_package_name.unique' =>
                'This menu package name is already used.',
            'per_head_cost.min' =>
                'Price cannot be negative.'
        ];
    }
}
