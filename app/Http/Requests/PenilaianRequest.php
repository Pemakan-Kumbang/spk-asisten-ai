<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Aturan isian tabel penilaian. Bentuk input: nilai[id alternatif][id kriteria].
 */
class PenilaianRequest extends FormRequest
{
    /**
     * Hanya admin yang sudah login yang sampai ke sini (dijaga middleware "auth" di routes/web.php).
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nilai' => ['required', 'array'],
            'nilai.*' => ['required', 'array'],
            'nilai.*.*' => ['required', 'numeric', 'gt:0'],
        ];
    }

    /**
     * Pesan galat yang lebih jelas.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nilai.*.*.required' => 'Semua nilai wajib diisi.',
            'nilai.*.*.numeric' => 'Nilai harus berupa angka.',
            'nilai.*.*.gt' => 'Nilai harus lebih dari 0, karena rumus SAW membagi dengan nilai ini.',
        ];
    }
}
