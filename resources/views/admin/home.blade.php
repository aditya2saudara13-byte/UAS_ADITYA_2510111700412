@extends('admin.template')
@section('title', 'Dashboard Admin')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="--c: #0d6efd;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Produk (Menu)</div>
                    <div class="stat-number">{{ $totalMenu }}</div>
                </div>
                <i class="bi bi-book-fill stat-icon"></i>
            </div>
            <a href="{{ route('admin.menu.index') }}" class="d-inline-block mt-3">Kelola produk <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="--c: #198754;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Artikel</div>
                    <div class="stat-number">{{ $totalArticles }}</div>
                </div>
                <i class="bi bi-newspaper stat-icon"></i>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="d-inline-block mt-3">Kelola artikel <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="--c: #212529;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-title">Users</div>
                    <div class="stat-number">{{ $totalUsers }}</div>
                </div>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
            <a href="{{ route('admin.users.index') }}" class="d-inline-block mt-3">Kelola user <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h4 class="mb-3">Menu Pengelolaan</h4>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-secondary"><i class="bi bi-building"></i> Profil Perusahaan</a>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-primary"><i class="bi bi-book-fill"></i> Produk </a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-text-fill"></i> Artikel</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark"><i class="bi bi-person-fill-gear"></i> Users</a>
            <a href="{{ route('admin.menu.pdf') }}" target="_blank" class="btn btn-danger ms-auto"><i class="bi bi-file-earmark-pdf-fill"></i> Cetak Laporan Menu (PDF)</a>
        </div>
    </div>
</div>
@endsection