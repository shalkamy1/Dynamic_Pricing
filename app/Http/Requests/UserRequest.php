<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'string|max:255',
            'email' => 'string|max:255|unique:users,email',
            'email_verified_at' => 'date',
            'password' => 'string|max:255',
            'remember_token' => 'string|max:100',
            'role' => 'in:admin,pricing_manager,category_manager,store_manager,analyst,inventory_manager',
        ];
    }
}
