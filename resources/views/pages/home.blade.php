@extends('layouts.app')

@section('title', 'Asyam Putra — Software Engineer')

@section('content')

    {{-- Hero --}}
    <section class="hero">
        <div class="hero-tag">Software Engineer</div>
        <h1 class="hero-name">Asyam<br>Syahputra</h1>
        <p class="hero-sub">
            I build clean, scalable web applications — dari backend systems yang solid hingga user interface yang halus.
        </p>
        <div class="availability">
            <span class="availability-dot"></span>
            Open to opportunities
        </div>
        <div class="hero-actions">
            <a href="{{ route('contact') }}" class="btn btn-primary">contact me →</a>
            <a href="{{ asset('files/CV-Asyam.pdf') }}" target="_blank" class="btn btn-outline">view resume</a>
        </div>
    </section>

    {{-- Skills --}}
    <section class="section">
        <div class="section-label">Skills &amp; Stack</div>
        <div class="skills-grid">
            @foreach ($skills as $skill)
                <span class="skill-tag">{{ $skill }}</span>
            @endforeach
        </div>
    </section>

    <hr class="divider">

    {{-- Projects --}}
    <section class="section">
        <div class="section-label">Selected Work</div>
        <ul class="projects-list">
            @foreach ($projects as $index => $project)
                <li class="project-item">
                    <div>
                        <div class="proj-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="proj-name">{{ $project['name'] }}</div>
                        <p class="proj-desc">{{ $project['description'] }}</p>
                        <div class="proj-tags">
                            @foreach ($project['tags'] as $tag)
                                <span class="proj-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    @if (!empty($project['url']))
                        <a href="{{ $project['url'] }}" target="_blank" class="proj-arrow">→</a>
                    @else
                        <span class="proj-arrow">→</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

@endsection