@extends('layouts.app')
@section('title', 'Artikel')

@section('content')
<div class="mb-4 text-center">
    <h2 class="fw-bold">Artikel & Berita</h2>
    <p class="text-muted">Kabar, tips, dan cerita seputar dunia kuliner</p>
</div>

<div class="row g-4">
    @foreach ($articles as $article)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ $article->image_url ?? asset('images/no-image.svg') }}" alt="{{ $article->title }}"
                class="card-img-top" style="height: 200px; object-fit: cover;"
                onerror="this.onerror=null; this.src='{{ asset('images/no-image.svg') }}'">
            <div class="card-body">
                <h5 class="card-title">{{ $article->title }}</h5>
                <p class="card-text text-muted">{{ Str::limit($article->content, 120) }}</p>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <small class="text-muted d-block mb-2">{{ $article->author }} &middot; {{ $article->created_at->format('d M Y') }}</small>
                <a href="{{ route('article.show', $article->id) }}" class="btn btn-outline-dark w-100">Baca Selengkapnya</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if ($articles->isEmpty())
    <p class="text-center text-muted mt-4">Belum ada artikel.</p>
@endif

<div class="d-flex justify-content-center mt-4">
    {{ $articles->links('pagination::bootstrap-5') }}
</div>
@endsection