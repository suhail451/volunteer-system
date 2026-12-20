<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'slot_limit' => ['required', 'integer', 'min:1', 'max:200'],
        ];
    }
}