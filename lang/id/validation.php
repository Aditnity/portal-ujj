<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pesan Validasi Bahasa Indonesia
    |--------------------------------------------------------------------------
    */

    'boolean' => 'Kolom :attribute harus bernilai benar atau salah.',
    'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak tersedia.',
    'file' => 'Kolom :attribute harus berupa berkas.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => 'Kolom :attribute harus berupa bilangan bulat.',
    'max' => [
        'array' => 'Kolom :attribute maksimal berisi :max item.',
        'file' => 'Ukuran :attribute maksimal :max kilobyte.',
        'numeric' => 'Kolom :attribute maksimal :max.',
        'string' => 'Kolom :attribute maksimal :max karakter.',
    ],
    'mimes' => 'Kolom :attribute harus berupa berkas bertipe: :values.',
    'mimetypes' => 'Kolom :attribute harus berupa berkas bertipe: :values.',
    'min' => [
        'array' => 'Kolom :attribute minimal berisi :min item.',
        'file' => 'Ukuran :attribute minimal :min kilobyte.',
        'numeric' => 'Kolom :attribute minimal :min.',
        'string' => 'Kolom :attribute minimal :min karakter.',
    ],
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'required' => 'Kolom :attribute wajib diisi.',
    'required_with' => 'Kolom :attribute wajib diisi bila :values diisi.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',
    'uploaded' => ':attribute gagal diunggah.',
    'url' => 'Kolom :attribute harus berupa URL yang valid.',

    'custom' => [
        'slug' => [
            'unique' => 'Slug sudah digunakan. Gunakan slug lain.',
        ],
    ],

    'attributes' => [
        'name' => 'nama',
        'title' => 'judul',
        'subtitle' => 'subjudul',
        'slug' => 'slug',
        'excerpt' => 'ringkasan',
        'body' => 'isi',
        'description' => 'deskripsi',
        'meta_title' => 'judul meta',
        'meta_description' => 'deskripsi meta',
        'status' => 'status',
        'published_at' => 'tanggal terbit',
        'sort_order' => 'urutan tampil',
        'is_active' => 'status aktif',
        'image' => 'gambar',
        'cover_image' => 'gambar sampul',
        'photo' => 'foto',
        'cta_label' => 'label CTA',
        'cta_url' => 'URL CTA',
        'label' => 'label',
        'url' => 'URL',
        'group_name' => 'grup',
        'role_affiliation' => 'peran/afiliasi',
        'quote' => 'kutipan',
        'faq_category_id' => 'kategori FAQ',
        'question' => 'pertanyaan',
        'answer' => 'jawaban',
        'email' => 'email',
        'password' => 'password',
    ],

];
