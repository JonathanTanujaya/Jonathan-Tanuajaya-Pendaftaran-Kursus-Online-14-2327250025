<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman maksimal 150 karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'image.image' => 'File lampiran harus berupa gambar.',
            'image.mimes' => 'Gambar pengumuman harus berformat JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran gambar pengumuman maksimal 2 MB.',
        ];
    }
}
