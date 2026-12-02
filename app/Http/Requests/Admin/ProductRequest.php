<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) ($this->user() && $this->user()->is_admin);
    }

    public function rules(): array
    {
        // Hanya gambar JPG/PNG/WEBP maksimal 2 MB. SVG sengaja tidak diizinkan (bisa memuat script).
        $image = ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return [
            'name'           => ['required', 'string', 'max:150'],
            'description'    => ['nullable', 'string', 'max:5000'],
            'price'          => ['required', 'integer', 'min:0', 'max:99999999'],
            'category'       => ['required', 'string', 'max:50'],
            'preset_count'   => ['required', 'integer', 'min:1', 'max:1000'],
            'supported_apps' => ['nullable', 'string', 'max:150'],
            'file_format'    => ['nullable', 'string', 'max:50'],
            'file_size'      => ['nullable', 'string', 'max:50'],
            'install_guide'  => ['nullable', 'string', 'max:5000'],
            'download_url'   => ['nullable', 'string', 'max:500'],

            // Foto utama (sampul)
            'main_image'     => ['nullable', ...$image],

            // Galeri sebelum-sesudah memakai satu foto sumber per pratinjau.
            'gallery'                  => ['nullable', 'array', 'max:8'],
            'gallery.*.source'         => ['nullable', ...$image],
            'gallery.*.caption'        => ['nullable', 'string', 'max:100'],

            // Id foto galeri lama yang akan dihapus (halaman edit)
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'              => __('nama preset'),
            'description'       => __('deskripsi'),
            'price'             => __('harga'),
            'category'          => __('gaya/kategori'),
            'preset_count'      => __('jumlah preset'),
            'main_image'        => __('foto utama'),
            'gallery.*.source'  => __('foto sumber'),
            'gallery.*.caption' => __('keterangan foto'),
        ];
    }

    public function messages(): array
    {
        return [
            'main_image.max'          => __('Foto utama maksimal 2 MB.'),
            'gallery.*.source.max'    => __('Foto sumber maksimal 2 MB.'),
            '*.mimes'                 => __(':attribute harus berformat JPG, PNG, atau WEBP.'),
        ];
    }
}
