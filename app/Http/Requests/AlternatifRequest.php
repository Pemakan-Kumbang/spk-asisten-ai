<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aturan isian form tambah dan ubah alternatif.
 */
class AlternatifRequest extends FormRequest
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
            'kode' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z][A-Za-z0-9_-]*$/', Rule::unique('alternatif', 'kode')->ignore($this->route('alternatif'))],
            'nama' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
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
            'kode.regex' => 'Kode harus diawali huruf, contoh A6.',
            'kode.unique' => 'Kode ini sudah dipakai alternatif lain.',
        ];
    }
}
