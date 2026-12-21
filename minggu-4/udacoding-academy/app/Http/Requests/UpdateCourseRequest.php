<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'        => ['required', 'string', 'min:4', 'max:180'],
            'category_id'  => ['required', 'exists:categories,id'],
            'mentor_id'    => ['nullable', 'exists:mentors,id'],
            'harga'        => ['required', 'integer', 'min:0', 'max:100000000'],
            'level'        => ['required', 'in:Pemula,Menengah,Mahir'],
            'deskripsi'    => ['required', 'string', 'min:10'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'tags'         => ['nullable', 'array'],
            'tags.*'       => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'       => 'Judul kelas wajib diisi.',
            'judul.min'            => 'Judul kelas minimal 4 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori tidak ditemukan.',
            'mentor_id.exists'     => 'Mentor tidak ditemukan.',
            'harga.required'       => 'Harga wajib diisi (isi 0 jika gratis).',
            'harga.integer'        => 'Harga harus berupa angka bulat.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'level.required'       => 'Level kelas wajib dipilih.',
            'level.in'             => 'Level harus Pemula, Menengah, atau Mahir.',
            'deskripsi.required'   => 'Deskripsi kelas wajib diisi.',
            'deskripsi.min'        => 'Deskripsi minimal 10 karakter.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Format gambar harus JPG atau PNG.',
            'gambar.max'           => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
