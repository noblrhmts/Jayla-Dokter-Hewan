<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Baris Bahasa Validasi
    |--------------------------------------------------------------------------
    |
    | Baris bahasa berikut berisi pesan kesalahan default yang digunakan oleh
    | kelas validator. Beberapa aturan ini memiliki beberapa versi seperti
    | aturan ukuran. Jangan ragu untuk mengubah setiap pesan ini di sini.
    |
    */

    'accepted' => 'Bidang :attribute harus disetujui.',
    'active_url' => 'Bidang :attribute bukan URL yang valid.',
    'after' => 'Bidang :attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => 'Bidang :attribute harus berupa tanggal setelah atau sama dengan :date.',
    'alpha' => 'Bidang :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Bidang :attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'alpha_num' => 'Bidang :attribute hanya boleh berisi huruf dan angka.',
    'array' => 'Bidang :attribute harus berupa array.',
    'before' => 'Bidang :attribute harus berupa tanggal sebelum :date.',
    'before_or_equal' => 'Bidang :attribute harus berupa tanggal sebelum atau sama dengan :date.',
    'between' => [
        'numeric' => 'Bidang :attribute harus bernilai antara :min dan :max.',
        'file' => 'Bidang :attribute harus berukuran antara :min dan :max kilobyte.',
        'string' => 'Bidang :attribute harus berisi antara :min dan :max karakter.',
        'array' => 'Bidang :attribute harus memiliki antara :min dan :max item.',
    ],
    'boolean' => 'Bidang :attribute harus bernilai true atau false.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => 'Bidang :attribute bukan tanggal yang valid.',
    'date_equals' => 'Bidang :attribute harus berupa tanggal yang sama dengan :date.',
    'date_format' => 'Bidang :attribute tidak cocok dengan format :format.',
    'different' => 'Bidang :attribute dan :other harus berbeda.',
    'digits' => 'Bidang :attribute harus terdiri dari :digits angka.',
    'digits_between' => 'Bidang :attribute harus terdiri dari :min hingga :max angka.',
    'dimensions' => 'Bidang :attribute memiliki dimensi gambar yang tidak valid.',
    'distinct' => 'Bidang :attribute memiliki nilai yang duplikat.',
    'email' => 'Bidang :attribute harus berupa alamat email yang valid.',
    'ends_with' => 'Bidang :attribute harus diakhiri dengan salah satu dari berikut: :values.',
    'exists' => 'Bidang :attribute yang dipilih tidak valid.',
    'file' => 'Bidang :attribute harus berupa file.',
    'filled' => 'Bidang :attribute wajib diisi.',
    'gt' => [
        'numeric' => 'Bidang :attribute harus lebih besar dari :value.',
        'file' => 'Bidang :attribute harus lebih besar dari :value kilobyte.',
        'string' => 'Bidang :attribute harus lebih panjang dari :value karakter.',
        'array' => 'Bidang :attribute harus memiliki lebih dari :value item.',
    ],
    'gte' => [
        'numeric' => 'Bidang :attribute harus lebih besar dari atau sama dengan :value.',
        'file' => 'Bidang :attribute harus lebih besar dari atau sama dengan :value kilobyte.',
        'string' => 'Bidang :attribute harus lebih panjang dari atau sama dengan :value karakter.',
        'array' => 'Bidang :attribute harus memiliki :value item atau lebih.',
    ],
    'image' => 'Bidang :attribute harus berupa gambar.',
    'in' => 'Bidang :attribute yang dipilih tidak valid.',
    'in_array' => 'Bidang :attribute tidak ada di dalam :other.',
    'integer' => 'Bidang :attribute harus berupa bilangan bulat.',
    'ip' => 'Bidang :attribute harus berupa alamat IP yang valid.',
    'ipv4' => 'Bidang :attribute harus berupa alamat IPv4 yang valid.',
    'ipv6' => 'Bidang :attribute harus berupa alamat IPv6 yang valid.',
    'json' => 'Bidang :attribute harus berupa string JSON yang valid.',
    'lt' => [
        'numeric' => 'Bidang :attribute harus kurang dari :value.',
        'file' => 'Bidang :attribute harus kurang dari :value kilobyte.',
        'string' => 'Bidang :attribute harus kurang dari :value karakter.',
        'array' => 'Bidang :attribute harus memiliki kurang dari :value item.',
    ],
    'lte' => [
        'numeric' => 'Bidang :attribute harus kurang dari atau sama dengan :value.',
        'file' => 'Bidang :attribute harus kurang dari atau sama dengan :value kilobyte.',
        'string' => 'Bidang :attribute harus kurang dari atau sama dengan :value karakter.',
        'array' => 'Bidang :attribute tidak boleh memiliki lebih dari :value item.',
    ],
    'max' => [
        'numeric' => 'Bidang :attribute tidak boleh lebih besar dari :max.',
        'file' => 'Bidang :attribute tidak boleh lebih besar dari :max kilobyte.',
        'string' => 'Bidang :attribute tidak boleh lebih panjang dari :max karakter.',
        'array' => 'Bidang :attribute tidak boleh memiliki lebih dari :max item.',
    ],
    'mimes' => 'Bidang :attribute harus berupa file berjenis: :values.',
    'mimetypes' => 'Bidang :attribute harus berupa file berjenis: :values.',
    'min' => [
        'numeric' => 'Bidang :attribute minimal harus bernilai :min.',
        'file' => 'Bidang :attribute minimal harus berukuran :min kilobyte.',
        'string' => 'Bidang :attribute minimal harus berisi :min karakter.',
        'array' => 'Bidang :attribute minimal harus memiliki :min item.',
    ],
    'multiple_of' => 'Bidang :attribute harus merupakan kelipatan dari :value.',
    'not_in' => 'Bidang :attribute yang dipilih tidak valid.',
    'not_regex' => 'Format bidang :attribute tidak valid.',
    'numeric' => 'Bidang :attribute harus berupa angka.',
    'password' => 'Kata sandi salah.',
    'present' => 'Bidang :attribute wajib ada.',
    'regex' => 'Format bidang :attribute tidak valid.',
    'required' => 'Bidang :attribute wajib diisi.',
    'required_if' => 'Bidang :attribute wajib diisi bila :other adalah :value.',
    'required_unless' => 'Bidang :attribute wajib diisi kecuali :other memiliki nilai :values.',
    'required_with' => 'Bidang :attribute wajib diisi bila terdapat :values.',
    'required_with_all' => 'Bidang :attribute wajib diisi bila semua :values terdapat di dalamnya.',
    'required_without' => 'Bidang :attribute wajib diisi bila tidak terdapat :values.',
    'required_without_all' => 'Bidang :attribute wajib diisi bila sama sekali tidak terdapat :values.',
    'prohibited' => 'Bidang :attribute tidak diperbolehkan.',
    'prohibited_if' => 'Bidang :attribute tidak diperbolehkan bila :other adalah :value.',
    'prohibited_unless' => 'Bidang :attribute tidak diperbolehkan kecuali :other memiliki nilai :values.',
    'same' => 'Bidang :attribute dan :other harus cocok.',
    'size' => [
        'numeric' => 'Bidang :attribute harus berukuran :size.',
        'file' => 'Bidang :attribute harus berukuran :size kilobyte.',
        'string' => 'Bidang :attribute harus berukuran :size karakter.',
        'array' => 'Bidang :attribute harus mengandung :size item.',
    ],
    'starts_with' => 'Bidang :attribute harus diawali dengan salah satu dari berikut: :values.',
    'string' => 'Bidang :attribute harus berupa string.',
    'timezone' => 'Bidang :attribute harus berupa zona waktu yang valid.',
    'unique' => 'Bidang :attribute sudah digunakan.',
    'uploaded' => 'Bidang :attribute gagal diunggah.',
    'url' => 'Format bidang :attribute tidak valid.',
    'uuid' => 'Bidang :attribute harus berupa UUID yang valid.',

    /*
    |--------------------------------------------------------------------------
    | Baris Bahasa Validasi Kustom
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat menentukan pesan validasi kustom untuk atribut
    | menggunakan konvensi "attribute.rule" untuk menamai baris. Hal ini
    | memudahkan untuk menentukan baris bahasa kustom spesifik untuk aturan atribut yang diberikan.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Atribut Validasi Kustom
    |--------------------------------------------------------------------------
    |
    | Baris bahasa berikut digunakan untuk menukar placeholder atribut kita
    | dengan sesuatu yang lebih ramah pembaca seperti "Alamat Email" alih-alih
    | "email". Ini membantu kita membuat pesan kita lebih ekspresif.
    |
    */

    'attributes' => [],

];
