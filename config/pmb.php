<?php

return [
    'zona' => 'Asia/Jakarta',
    'tahun_ajaran' => '2027/2028',

    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    'kontak' => [
        ['nama' => 'Ust. Ali Zuhud', 'wa' => '081330606233'],
        ['nama' => 'Ustd. Izzul Islami', 'wa' => '089636858797'],
    ],
    'alamat' => 'Jl. Imam Bonjol RT.01 RW.01 Ds. Pangean, Kec. Maduran, Kab. Lamongan, Jawa Timur',

    'keterampilan' => ['Multimedia', 'Tata Busana'],

    'beasiswa' => ['Peringkat Kelas', 'Non Akademik (individu)', 'Yatim/Yatim Piatu', 'Tahfidz'],

    // kunci => [label, wajib]
    'berkas' => [
        'kk' => ['Kartu Keluarga', true],
        'akta' => ['Akta Kelahiran', true],
        'foto_warna' => ['Pas foto 3x4 berwarna (berkopiyah/berjilbab)', true],
        'foto_hp' => ['Pas foto 3x4 hitam putih', true],
        'pernyataan' => ['Surat pernyataan siap mengikuti aturan pesantren (bermaterai 10.000)', true],
        'ijazah' => ['Ijazah MTs/SMP (boleh menyusul)', false],
        'skl' => ['SKL, jika ijazah belum terbit (boleh menyusul)', false],
        'nisn' => ['Kartu/bukti NISN', false],
        'kip' => ['KIP (jika punya)', false],
        'prestasi' => ['Bukti pendukung beasiswa (jika mengajukan)', false],
        'bukti_bayar' => ['Bukti pembayaran (jika sudah membayar)', false],
    ],

    'status' => [
        'draf' => 'Belum dikirim',
        'dikirim' => 'Menunggu verifikasi',
        'perbaikan' => 'Perlu diperbaiki',
        'terverifikasi' => 'Berkas terverifikasi',
        'diterima' => 'DITERIMA',
        'ditolak' => 'Tidak diterima',
    ],
];
