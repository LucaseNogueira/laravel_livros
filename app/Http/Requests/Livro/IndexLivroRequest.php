<?php

namespace App\Http\Requests\Livro;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class IndexLivroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'titulo' => 'required|array',
            // 'titulo.*' => 'string',

            // 'titulo_do_indice' => 'nullable|array',
            // 'titulo_do_indice.*' => 'string',
            'titulo' => 'nullable|string',
            'titulo_do_indice' => 'nullable|string'
        ];
    }
}
