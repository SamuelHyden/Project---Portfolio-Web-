@extends('layouts.app')

@section('title', 'Project — Asyam Putra')

@section('content')

    <section class="hero" style="padding-bottom: 2rem;">
        <div class="hero-tag">Project APP MOBILE</div>
        <h1 class="hero-name" style="font-size: 38px;">{{ $Project1['name'] }}</h1>
        <p class="contact-intro" style="max-width: 600px; text-align: justify; line-height: 1.9; word-spacing: 1px;">
            {{ $Project1['description'] }}
        </p>

        <div class="proj-tags" style="margin-bottom: 2rem;">
            @foreach ($Project1['tags'] as $tags)
                <span class="proj-tag">{{ $tags }}</span>
            @endforeach
        </div>
        @if (!empty($Project1['link']))
            <a href="{{ $Project1['link'] }}" target="_blank" class="proj-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="15" y2="17"/>
                    <line x1="9" y1="9" x2="12" y2="9"/>
                </svg>
            </a>
        @else
            <span class="proj-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="15" y2="17"/>
                    <line x1="9" y1="9" x2="12" y2="9"/>
                </svg>
            </span>
        @endif
    </section>

    <section class="hero" style="padding-bottom: 2rem;">
        <div class="hero-tag">Project Website</div>
        <h1 class="hero-name" style="font-size: 38px;">{{ $Project2['name'] }}</h1>
        <p class="contact-intro" style="max-width: 600px; text-align: justify; line-height: 1.9; word-spacing: 1px;">
            {{ $Project2['description'] }}
        </p>

        <div class="proj-tags" style="margin-bottom: 2rem;">
            @foreach ($Project2['tags'] as $tags)
                <span class="proj-tag">{{ $tags }}</span>
            @endforeach
        </div>
        @if (!empty($Project2['link']))
            <a href="{{ $Project2['link'] }}" target="_blank" class="proj-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="15" y2="17"/>
                    <line x1="9" y1="9" x2="12" y2="9"/>
                </svg>
            </a>
        @else
            <span class="proj-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="15" y2="17"/>
                    <line x1="9" y1="9" x2="12" y2="9"/>
                </svg>
            </span>
        @endif
    </section>

    <section class="hero" style="padding-bottom: 2rem;">
        <div class="hero-tag">Project Sistem Jaringan</div>
        <h1 class="hero-name" style="font-size: 38px;">{{ $Project3['name'] }}</h1>
        <p class="contact-intro" style="max-width: 600px; text-align: justify; line-height: 1.9; word-spacing: 1px;">
            {{ $Project3['description'] }}
        </p>

        <div class="proj-tags" style="margin-bottom: 2rem;">
            @foreach ($Project3['tags'] as $tags)
                <span class="proj-tag">{{ $tags }}</span>
            @endforeach
        </div>
        @if (!empty($Project3['link']))
            <a href="{{ $Project3['link'] }}" target="_blank" class="proj-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="15" y2="17"/>
                    <line x1="9" y1="9" x2="12" y2="9"/>
                </svg>
            </a>
        @else
            <span class="proj-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="15" y2="17"/>
                    <line x1="9" y1="9" x2="12" y2="9"/>
                </svg>
            </span>
        @endif
    </section>
@endsection