<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah terdaftar, gunakan yang lain.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => 'Kolom :attribute harus berupa angka bulat.',
    'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
    'url' => 'Kolom :attribute harus berupa URL yang valid (contoh: https://...).',
    'digits' => 'Kolom :attribute harus terdiri dari tepat :digits digit angka.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'size' => [
        'string' => 'Kolom :attribute harus terdiri dari tepat :size karakter.',
    ],
    'min' => [
        'numeric' => 'Kolom :attribute minimal bernilai :min.',
        'string' => 'Kolom :attribute minimal terdiri dari :min karakter.',
    ],
    'max' => [
        'numeric' => 'Kolom :attribute maksimal bernilai :max.',
        'string' => 'Kolom :attribute maksimal terdiri dari :max karakter.',
    ],

    'attributes' => [
        'title' => 'judul kegiatan',
        'category_id' => 'kategori',
        'speaker_id' => 'narasumber',
        'description' => 'deskripsi',
        'location' => 'lokasi',
        'event_date' => 'tanggal & waktu pelaksanaan',
        'quota' => 'kuota peserta',
        'image_url' => 'URL poster',
        'webinar_url' => 'URL webinar',
        'material_url' => 'URL materi',
        'status' => 'status',
        'name' => 'nama lengkap',
        'email' => 'email',
        'password' => 'kata sandi',
        'institution' => 'instansi',
        'nik' => 'NIK',
        'live_token' => 'Live Token',
        'questionText' => 'pertanyaan',
        'badge_color' => 'warna badge',
    ],
];
