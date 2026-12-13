@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
    @php
        // 0812xxx diubah jadi 62812xxx supaya bisa dipakai di link WhatsApp
        $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $profile->phone));
        $linkWa = 'https://wa.me/' . $wa . '?text=' . urlencode('Halo ' . $profile->name . ', saya mau pesan.');
        $ig = ltrim($profile->instagram ?? '', '@');
    @endphp

    <div class="py-5">
        <div class="text-center mb-5">
            <div class="kicker mb-2">Kunjungi Kami</div>
            <h2 class="contact-title">Hubungi Kami</h2>
            <p class="contact-text mb-0">Buka setiap hari. Mampir langsung atau pesan lewat aplikasi favoritmu.</p>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="contact-card">
                    <div class="contact-head">
                        <div class="kicker">Buka Setiap Hari</div>
                        <h3>{{ $profile->name }}</h3>
                    </div>
                    <dl class="contact-list">
                        <div><dt>Alamat</dt><dd>{{ $profile->address }}</dd></div>
                        <div><dt>Telepon / WhatsApp</dt><dd><a href="{{ $linkWa }}" target="_blank" rel="noopener">{{ $profile->phone }}</a></dd></div>
                        <div><dt>Email</dt><dd><a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></dd></div>
                        <div><dt>Jam Operasional</dt><dd>{{ $profile->hours }}</dd></div>
                        @if ($ig)
                            <div><dt>Instagram</dt><dd><a href="https://www.instagram.com/{{ $ig }}" target="_blank" rel="noopener">{{ '@' . $ig }}</a></dd></div>
                        @endif
                        @if ($profile->gofood)
                            <div><dt>GoFood</dt><dd>{{ $profile->gofood }}</dd></div>
                        @endif
                        @if ($profile->grabfood)
                            <div><dt>GrabFood</dt><dd>{{ $profile->grabfood }}</dd></div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="contact-box mb-4">
                    <h3>Pesan via WhatsApp</h3>
                    <p class="contact-text">Tanya menu, pesan nasi box, atau atur acara keluarga dan kantor.</p>
                    <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn-wa">Chat WhatsApp</a>
                </div>
                <div class="contact-box">
                    <h3>Jam Buka</h3>
                    <p class="contact-text mb-0">{{ $profile->hours }}. Kami siap melayani makan siang, makan malam, dan pesanan bawa pulang.</p>
                </div>
            </div>
        </div>
    </div>
@endsection