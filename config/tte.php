<?php

return [

    /*
     |--------------------------------------------------------------
     | Tipe TTE yang didukung
     |--------------------------------------------------------------
     |
     | 'local'       → TTE internal aplikasi (hash + QR + panel TTE)
     | 'certified'   → TTE tersertifikasi (PSrE) — untuk masa depan.
     |
     | 'enabled'  : jika false, opsi tidak ditampilkan di UI.
     | 'driver'   : nama provider yang akan dipakai oleh TteManager.
     */

    'types' => [
        'local' => [
            'label'   => 'TTE Lokal (Internal)',
            'driver'  => 'internal',
            'enabled' => true,
        ],
        'certified' => [
            'label'   => 'TTE Tersertifikasi',
            'driver'  => 'psre',
            'enabled' => true, // bisa kamu set false dulu kalau belum mau dipakai
        ],
    ],

    /*
     |--------------------------------------------------------------
     | Konfigurasi PSrE (untuk masa depan)
     |--------------------------------------------------------------
     */

    'psre' => [
        'base_url'      => env('PSRE_BASE_URL'),
        'client_id'     => env('PSRE_CLIENT_ID'),
        'client_secret' => env('PSRE_CLIENT_SECRET'),
        // tambahkan parameter lain jika perlu
    ],
];
