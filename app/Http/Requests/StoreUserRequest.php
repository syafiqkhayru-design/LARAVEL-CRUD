<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_project'   => 'required|unique:projects,id_project',
            'nama_project' => 'required',
            'deadline'     => 'required|date',
        ];
    }
}


/**
 * @return array<string, ValidationRule|array<mixed>|string>
 */
