<?php

namespace App\Http\Requests;

use App\Models\Layanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() === true;
    }

    public function rules(): array
    {
        $layanan = $this->route('layanan');
        $idLayanan = $layanan instanceof Layanan ? $layanan->getKey() : $layanan;

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('layanan', 'nama')->ignore($idLayanan)],
            'kategori' => ['required', Rule::in(Layanan::KATEGORI)],
            'cara_hitung' => ['required', Rule::in(['per_m2', 'tetap'])],
            'satuan' => ['nullable', Rule::in(Layanan::SATUAN)],
            'harga' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'aktif' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama layanan wajib diisi.',
            'nama.unique' => 'Nama layanan sudah digunakan oleh layanan lain.',
            'nama.max' => 'Nama layanan maksimal 100 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'cara_hitung.required' => 'Cara hitung wajib dipilih.',
            'cara_hitung.in' => 'Cara hitung tidak valid.',
            'satuan.in' => 'Satuan yang dipilih tidak valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga harus lebih dari nol.',
            'harga.max' => 'Harga melebihi batas yang diizinkan.',
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'nama layanan', 'kategori' => 'kategori', 'cara_hitung' => 'cara hitung', 'satuan' => 'satuan', 'harga' => 'harga'];
    }
}
