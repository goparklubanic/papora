<?php

return [

    /*
    | Stamplat hanya aktif jika STAMPLAT_ENABLED=true di .env.
    | Biarkan false di production kecuali sudah ada autentikasi yang ketat.
    */
    'enabled' => env('STAMPLAT_ENABLED', false),

    // Batas waktu eksekusi satu perintah (detik).
    'timeout' => 15,

    /*
    | Whitelist perintah. Kunci = teks persis yang diketik pengguna,
    | nilai = argumen proses. Elemen pertama 'php' otomatis diganti
    | dengan path binary PHP CLI. Tidak ada argumen bebas dari pengguna,
    | sehingga tidak ada celah command injection.
    */
    'commands' => [
        'whoami'                => ['whoami'],
        'pwd'                   => ['pwd'],
        'php -v'                => ['php', '-v'],
        'artisan --version'     => ['php', 'artisan', '--version', '--ansi'],
        'artisan about'         => ['php', 'artisan', 'about', '--ansi'],
        'artisan route:list'    => ['php', 'artisan', 'route:list', '--ansi'],
        'artisan migrate:status' => ['php', 'artisan', 'migrate:status', '--ansi'],
        'git pull origin main' => ['git', 'pull', 'origin', 'main'],
        'ls -al'=>['ls','-la','--ansi'],
    ],

];