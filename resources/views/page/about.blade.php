@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
    <div class="container my-5">

        <div class="card border-0 bg-light rounded-4 shadow-sm mb-5">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-md-5">
                        <h2 class="fw-bold mb-4">Mengenal {{ $profile->name }}</h2>
                        @foreach (array_filter(preg_split('/\r\n|\r|\n/', $profile->about)) as $paragraf)
                            <p class="text-muted" style="line-height: 1.8;">{{ $paragraf }}</p>
                        @endforeach
                    </div>

                    <div class="col-md-6 mt-4 mt-md-0 text-center">
                        <img src="{{ asset('images/restoran.jpg') }}" alt="restoran{{ $profile->name }}"
                            class="img-fluid rounded-4 shadow-sm"
                            onerror="this.onerror=null; this.src='{{ asset('images/no-image.svg') }}'">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 bg-light rounded-4 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mt-2">Visi</h5>
                <p class="text-muted mb-4">{{ $profile->vision }}</p>

                <h5 class="fw-bold">Misi</h5>
                <ul class="text-muted mb-2">
                    @foreach (array_filter(preg_split('/\r\n|\r|\n/', $profile->mission)) as $misi)
                        <li class="mb-2">{{ $misi }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
@endsection