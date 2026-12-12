@extends('admin.template')
@section('title', 'Profil Restoran')
@section('content')
<div class="mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Profil Restoran</h3>
            <p class="text-muted">Data ini tampil di halaman publik Tentang Kami dan Kontak.</p>
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Nama Restoran</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $profile->name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profile->email) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Telepon / WhatsApp</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="hours" class="form-label">Jam Operasional</label>
                        <input type="text" class="form-control" id="hours" name="hours" value="{{ old('hours', $profile->hours) }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $profile->address) }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="about" class="form-label">Tentang Kami</label>
                        <textarea class="form-control" id="about" name="about" rows="5">{{ old('about', $profile->about) }}</textarea>
                        <small class="text-muted">Satu baris = satu paragraf.</small>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="vision" class="form-label">Visi</label>
                        <textarea class="form-control" id="vision" name="vision" rows="2">{{ old('vision', $profile->vision) }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="mission" class="form-label">Misi</label>
                        <textarea class="form-control" id="mission" name="mission" rows="4">{{ old('mission', $profile->mission) }}</textarea>
                        <small class="text-muted">Satu baris = satu poin misi.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="instagram" class="form-label">Username Instagram</label>
                        <input type="text" class="form-control" id="instagram" name="instagram" value="{{ old('instagram', $profile->instagram) }}">
                        <small class="text-muted">Tanpa tanda @.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="gofood" class="form-label">Nama di GoFood</label>
                        <input type="text" class="form-control" id="gofood" name="gofood" value="{{ old('gofood', $profile->gofood) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="grabfood" class="form-label">Nama di GrabFood</label>
                        <input type="text" class="form-control" id="grabfood" name="grabfood" value="{{ old('grabfood', $profile->grabfood) }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection