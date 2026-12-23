<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isMentor();
    }

    public function rules(): array
    {
        return [
            'judul'        => ['required', 'string', 'min:5', 'max:180'],
            'isi'          => ['required', 'string', 'min:20'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul artikel wajib diisi.',
            'judul.min'      => 'Judul artikel minimal 5 karakter.',
            'isi.required'   => 'Isi artikel wajib diisi.',
            'isi.min'        => 'Isi artikel minimal 20 karakter.',
            'gambar.image'   => 'Sampul harus berupa file gambar.',
            'gambar.mimes'   => 'Format gambar sampul harus JPG atau PNG.',
            'gambar.max'     => 'Ukuran gambar sampul maksimal 2 MB.',
        ];
    }
}
