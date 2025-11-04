<?php

use Illuminate\Support\Facades\Route;

$universities = [
    [
        'slug' => 'bumigora',
        'name' => 'Universitas Bumigora',
        'image' => 'bumigora.jpg',
        'description' => 'Terkenal Akan Jurusan Komputernya yang tiada duanya, selalu memenangkan kejuaraan komputer di daerah NTB 🏅'
    ],
    [
        'slug' => 'unram',
        'name' => 'Universitas Mataram',
        'image' => 'unram.jpg',
        'description' => 'Unram saat ini menjadi salah satu perguruan tinggi negeri unggul dengan peningkatan kualitas penyelenggaraan pendidikan yang signifikan. 🎓'
    ],
    [
        'slug' => 'uin',
        'name' => 'UIN (State Islamic University of Mataram)',
        'image' => 'uin.jpg',
        'description' => 'Perguruan tinggi Islam negeri yang menyelenggarakan pendidikan akademik pada sejumlah disiplin ilmu pengetahuan, termasuk ilmu studi keislaman. 🕌'
    ],
    [
        'slug' => 'undikma',
        'name' => 'Undikma (Universitas Pendidikan Mandalika)',
        'image' => 'undikma.jpg',
        'description' => 'Institut Keguruan dan Ilmu Pendidikan (IKIP) Mataram bergabung dengan Universitas Nusa Tenggara Barat menjadi Universitas Pendidikan Mandalika.'
    ],
    [
        'slug' => 'nwm',
        'name' => 'Universitas Nahdlatul Wathan Mataram',
        'image' => 'nahdlatulwathan.jpg',
        'description' => 'Sebuah perguruan tinggi swasta di bawah organisasi kemasyarakatan terbesar di NTB, Nahdlatul Wathan.'
    ],
    [
        'slug' => 'unizar',
        'name' => 'Unizar (Universitas Islam Al-Azhar)',
        'image' => 'unizar.jpg',
        'description' => 'Salah satu perguruan tinggi Islam terbaik di kawasan Turida. Melahirkan pemimpin dan pejuang berlandaskan Pancasila dan UUD 1945.'
    ]
];

// halaman home
Route::get('/', function () use ($universities) {
    return view('home', [
        'title' => 'Home',
        'universities' => $universities
    ]);
});

// halaman detail universitas
Route::get('/posts/{slug}', function ($slug) use ($universities) {
    $post = collect($universities)->firstWhere('slug', $slug);

    if (!$post) {
        abort(404);
    }

    return view('post', [
        'title' => $post['name'],
        'post' => $post
    ]);
});

Route::get('/about', fn() => view('about', ['title' => 'About']));
