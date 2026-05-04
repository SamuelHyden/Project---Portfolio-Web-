@extends('layouts.app')

@section('title', 'About — Asyam Putra')
@section('description', 'Kenali lebih jauh tentang Asyam Putra, Software Engineer berbasis di Jakarta.')

@section('content')

    <section class="hero" style="padding-bottom: 2.5rem;">
        <div class="hero-tag">About</div>
        <h1 class="hero-name" style="font-size: 38px;">Hello, I'm Asyam</h1>
    </section>

    <section class="section">
        <div class="about-grid">
            <div>
                <img 
                    src="{{ asset('images/foto-asyam.jpg') }}" 
                    alt="Asyam Putra"
                    class="about-avatar"
                    style="object-fit: cover; font-size: 0;"
                 >
            </div>
            <div class="about-text">
                <h2>Software Engineer berbasis di Jakarta</h2>
                <p>
                    Saya seorang full-stack developer dengan {{ date('Y') - 2019 }}+ tahun pengalaman membangun aplikasi web yang scalable menggunakan PHP, Laravel, dan JavaScript.
                </p>
                <p>
                    Saya menyukai arsitektur backend yang bersih, API yang well-documented, dan UI yang fungsional namun sederhana. Ketika tidak coding, saya biasanya membaca tentang system design atau berkontribusi di open source.
                </p>
            </div>
        </div>
    </section>

    <hr class="divider">

    <section class="section">
        <div class="section-label">Pengalaman</div>
        <ul class="exp-list">
            @foreach ($experiences as $exp)
                <li class="exp-item">
                    <div class="exp-role">{{ $exp['role'] }}</div>
                    <div class="exp-company">{{ $exp['company'] }}</div>
                    <div class="exp-period">{{ $exp['period'] }}</div>
                </li>
            @endforeach
        </ul>
    </section>

    <hr class="divider">

    <section class="section">
        <div class="section-label">Pendidikan</div>
        <ul class="exp-list">
            @foreach ($education as $edu)
                <li class="exp-item">
                    <div class="exp-role">{{ $edu['degree'] }}</div>
                    <div class="exp-company">{{ $edu['institution'] }}</div>
                    <div class="exp-period">{{ $edu['year'] }}</div>
                </li>
            @endforeach
        </ul>
    </section>

@endsection