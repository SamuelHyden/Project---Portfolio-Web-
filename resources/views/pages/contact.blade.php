@extends('layouts.app')

@section('title', 'Contact — Dika Nugraha')
@section('description', 'Hubungi Dika Nugraha untuk kolaborasi, peluang kerja, atau sekadar ngobrol.')

@section('content')

    <section class="hero" style="padding-bottom: 2rem;">
        <div class="hero-tag">Contact</div>
        <h1 class="hero-name" style="font-size: 38px;">Mari Berkolaborasi</h1>
    </section>

    <section class="section">
        <p class="contact-intro">
            Terbuka untuk peluang kerja full-time, freelance, atau kolaborasi proyek menarik. Kirim pesan di bawah ini.
        </p>

        @if (session('success'))
            <div class="flash-success">
                ✓ &nbsp;{{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkapmu"
                    required
                >
                @error('name')
                    <span style="font-size:12px; color: #A32D2D; font-family: var(--font-mono);">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    required
                >
                @error('email')
                    <span style="font-size:12px; color: #A32D2D; font-family: var(--font-mono);">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="message">Pesan</label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Ceritakan proyekmu atau sampaikan salammu..."
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <span style="font-size:12px; color: #A32D2D; font-family: var(--font-mono);">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Kirim Pesan →</button>
            </div>
        </form>

        <div class="contact-links">
            <a href="https://github.com/dikanugraha" target="_blank" class="contact-link">GitHub</a>
            <a href="https://linkedin.com/in/dika" target="_blank" class="contact-link">LinkedIn</a>
            <a href="mailto:dika@email.com" class="contact-link">Email</a>
        </div>
    </section>

@endsection