@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                 <div class="card-header bg-white text-center py-4">
                    <img src="{{ asset('images/mangkuto.jpg') }}" alt="Ikon Kontak" class="mb-3 rounded" style="width: 140px; height: 90px; object-fit: contain;">                    <h4 class="mb-0 fw-bold">Hubungi Kami</h4>
                    <span class="badge bg-success mt-1">Buka Setiap Hari</span>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Alamat</span>
                        <span>{{ $profile->address }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Telepon / WhatsApp</span>
                        <span>{{ $profile->phone }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Email</span>
                        <span>{{ $profile->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Jam Operasional</span>
                        <span>{{ $profile->hours }}</span>
                    </li>
                    @if ($profile->instagram)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Instagram</span>
                        <span>
                            <a href="https://www.instagram.com/{{ $profile->instagram }}" target="_blank" class="text-decoration-none text-dark">
                                @{{ $profile->instagram }}
                            </a>
                        </span>
                    </li>
                    @endif
                    @if ($profile->gofood)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">GoFood</span>
                        <span>{{ $profile->gofood }}</span>
                    </li>
                    @endif
                    @if ($profile->grabfood)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">GrabFood</span>
                        <span>{{ $profile->grabfood }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
@endsection