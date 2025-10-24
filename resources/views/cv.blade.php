@extends('layouts.app')

@section('content')
<div class="text-center">
    <img src="{{ asset('images/fadhil.jpg') }}" 
         alt="Foto Fadhil Allamsyah" 
         class="rounded-circle shadow mb-3"
         style="width:150px; height:150px; object-fit:cover;">
    <h2 class="fw-bold">Muhammad Fadhil Allamsyah</h2>
    <p class="text-muted">Mahasiswa Sistem Informasi | Web Developer | Problem Solver</p>
</div>

<hr>
<div class="row mt-4">
    <div class="col-md-6">
        <h4 class="section-title">Data Pribadi</h4>
        <ul class="list-unstyled mt-3">
            <li><strong>Nama:</strong> Muhammad Fadhil Allamsyah</li>
            <li><strong>Email:</strong> fadhil@example.com</li>
            <li><strong>Telepon:</strong> 0812-3456-7890</li>
            <li><strong>Alamat:</strong> Yogyakarta, Indonesia</li>
        </ul>
    </div>
    <div class="col-md-6">
        <h4 class="section-title">Tentang Saya</h4>
        <p class="mt-3">
            Saya adalah mahasiswa Sistem Informasi yang memiliki minat dalam pengembangan web
            dan sistem informasi. Terampil menggunakan Laravel, PHP, dan desain antarmuka yang efisien.
        </p>
    </div>
</div>

<h4 class="section-title">Pendidikan</h4>
<ul>
    <li><strong>Universitas Teknologi Yogyakarta</strong> – Sistem Informasi (2021 - Sekarang)</li>
    <li><strong>SMK Negeri 2 Yogyakarta</strong> – Rekayasa Perangkat Lunak (2018 - 2021)</li>
</ul>

<h4 class="section-title">Pengalaman</h4>
<ul>
    <li>Magang di PT Teknologi Nusantara — Membuat sistem informasi penjualan berbasis web (2024)</li>
    <li>Freelance Web Developer — Membuat website portofolio dan e-commerce kecil</li>
</ul>

<h4 class="section-title">Keahlian</h4>
<div class="d-flex flex-wrap justify-content-center mt-3">
    @component('components.skill-card', ['name' => 'Laravel', 'level' => 'Menengah']) @endcomponent
    @component('components.skill-card', ['name' => 'PHP', 'level' => 'Lanjutan']) @endcomponent
    @component('components.skill-card', ['name' => 'HTML & CSS', 'level' => 'Lanjutan']) @endcomponent
    @component('components.skill-card', ['name' => 'JavaScript', 'level' => 'Dasar']) @endcomponent
    @component('components.skill-card', ['name' => 'MySQL', 'level' => 'Menengah']) @endcomponent
</div>
@endsection
