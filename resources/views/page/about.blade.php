@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
    <div class="py-4">
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <img src="{{ asset('images/restoran.jpg') }}" alt="Suasana {{ $profile->name }}" class="about-photo">
            </div>
            <div class="col-lg-6">
                <div class="kicker mb-2">Tentang Kami</div>
                <h2 class="about-title mb-4">Mengenal {{ $profile->name }}</h2>
                @foreach (array_filter(preg_split('/\r\n|\r|\n/', $profile->about)) as $paragraf)
                    <p class="about-text">{{ $paragraf }}</p>
                @endforeach
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="about-box">
                    <h3>Visi</h3>
                    <p class="about-text mb-0">{{ $profile->vision }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-box">
                    <h3>Misi</h3>
                    <ul class="about-list">
                        @foreach (array_filter(preg_split('/\r\n|\r|\n/', $profile->mission)) as $misi)
                            <li>{{ $misi }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection