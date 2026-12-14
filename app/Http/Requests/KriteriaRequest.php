<?php

namespace App\Http\Requests;

use App\Enums\TipeKriteria;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aturan isian form tambah dan ubah kriteria.
 */
class KriteriaRequest extends FormRequest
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
            'kode' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z][A-Za-z0-9_-]*$/', Rule::unique('kriteria', 'kode')->ignore($this->route('kriteria'))],
            'nama' => ['required', 'string', 'max:100'],
            'tipe' => ['required', Rule::enum(TipeKriteria::class)],
            'satuan' => ['nullable', 'string', 'max:50'],
            'skor' => ['required', 'numeric', 'between:1,5'],
            'sumber_data' => ['nullable', 'string', 'max:150'],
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
            'kode.regex' => 'Kode harus diawali huruf, contoh C7.',
            'kode.unique' => 'Kode ini sudah dipakai kriteria lain.',
            'skor.between' => 'Skor kepentingan harus antara 1 dan 5.',
        ];
    }
}
