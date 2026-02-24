<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; //sempre true per il momento. Se lasciate falso, vi esce 403
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'min:3', 'max:100'],
            //'image' => ['mimetypes:image/jpeg', 'size:2048']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Aho! obbligatorio.',
            'name.min' => 'Aho! minimo 3 caratteri.'
        ];
    }
}
