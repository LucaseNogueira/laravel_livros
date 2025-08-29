<?php

namespace App\Http\Requests\Livro;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreLivroRequest extends FormRequest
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
            'titulo' => 'required|string',
            'indices' => 'required|array',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateIndices($this->input('indices', []), $validator, 'indices');
        });
    }

    private function validateIndices(array $indices, $validator, string $path)
    {
        foreach ($indices as $i => $indice) {
            $currentPath = $path . '.' . $i;

            if (!isset($indice['titulo']) || !is_string($indice['titulo'])) {
                $validator->errors()->add("$currentPath.titulo", 'O título é obrigatório e deve ser uma string.');
            }

            if (!isset($indice['pagina']) || !is_int($indice['pagina'])) {
                $validator->errors()->add("$currentPath.pagina", 'A página é obrigatória e deve ser um número inteiro.');
            }

            if (!isset($indice['subindices']) || !is_array($indice['subindices'])) {
                $validator->errors()->add("$currentPath.subindices", 'Os subíndices devem ser um array.');
            } else {
                $this->validateIndices($indice['subindices'], $validator, "$currentPath.subindices");
            }
        }
    }
}
