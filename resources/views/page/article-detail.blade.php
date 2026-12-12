@extends('layouts.app')
@section('title', $article->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('article.index') }}" class="btn btn-outline-dark btn-sm">&larr; Kembali ke Artikel</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-5">
             @if ($article->image_url)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                    class="img-fluid rounded-top w-100" style="max-height: 380px; object-fit: cover;">
            @endif
            <div class="card-body p-4">
                <h2 class="fw-bold">{{ $article->title }}</h2>
                <p class="text-muted"><small>{{ $article->author }} &middot; {{ $article->created_at->format('d M Y') }}</small></p>
                <div style="line-height: 1.8;">{!! nl2br(e($article->content)) !!}</div>
            </div>
        </div>
    </div>
</div>
@endsection