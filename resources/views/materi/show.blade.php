@extends('layout', ['title' => 'Ruang Belajar · LearnBridge'])

@php
    $isBootcamp = $material->program_type === 'bootcamp';
    $programLabel = $isBootcamp ? 'Bootcamp' : 'Kursus';
    $backUrl = $isBootcamp
        ? route('bootcamp.show', $material->program_id)
        : route('course.show', $material->program_id);

    $hasVideo = !empty($material->video_path);
    $hasResources = $material->source_url || $material->file_path || $hasVideo;
@endphp

@section('content')
    <p class="actions">
        <a href="/dashboard">← Dashboard</a>
        <a href="{{ $backUrl }}">← Kembali ke {{ $programLabel }}</a>
    </p>

    <div class="card">
        <span class="pill">
            {{ $programLabel }}{{ $program ? ' · ' . $program->title : '' }}
        </span>

        <h1>{{ $material->title }}</h1>

        <p class="muted">
            Penyedia: {{ $program->institution_name ?? '-' }}
            @if($program->category_name ?? null)
                · Kategori: {{ $program->category_name }}
            @endif
        </p>

        <p style="white-space: pre-wrap">{{ $material->body ?: 'Materi ini belum memiliki deskripsi.' }}</p>

        @if($hasVideo)
            <div style="margin: 12px 0">
                <video
                    controls
                    preload="metadata"
                    style="width: min(100%, 760px); border-radius: 10px"
                    src="{{ route('material.file', $material->id) }}?kind=video&inline=1"
                ></video>
            </div>
        @endif

        @if($hasResources)
            <div class="actions">
                @if($material->source_url)
                    <a class="btn secondary" href="{{ $material->source_url }}" target="_blank" rel="noopener">
                        Buka tautan materi
                    </a>
                @endif

                @if($material->file_path)
                    <a class="btn secondary" href="{{ route('material.file', $material->id) }}">
                        Unduh {{ $material->file_name ?: 'berkas materi' }}
                    </a>
                @endif

                @if($hasVideo)
                    <a class="btn secondary" href="{{ route('material.file', $material->id) }}?kind=video">
                        Unduh video
                    </a>
                @endif
            </div>
        @endif
    </div>

    @include('catatan.partials.panel')
@endsection