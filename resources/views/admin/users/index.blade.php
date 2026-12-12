@extends('admin.template')
@section('title', 'Kelola User')
@section('subtitle', 'Kelola akun pengguna yang dapat mengakses halaman admin')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <span>Show</span>
        <select id="page-length" class="form-select" style="width: 80px;">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
        <span>entries</span>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <div class="input-group" style="width: 250px;">
            <input type="text" id="search-box" class="form-control" placeholder="Cari user...">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah User</a>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table w-100" id="tb_user">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Detail User</th>
                    <th>Telepon & Alamat</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar flex-shrink-0">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            <div>
                                <div class="fw-bold fs-5">{{ $user->name }}</div>
                                <div class="text-muted">&#64;{{ $user->username }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="min-width: 200px;">
                        <div>{{ $user->phone ?: '-' }}</div>
                        <div class="text-muted">{{ $user->address ?: '-' }}</div>
                    </td>
                    <td>
                        @if ($user->role)
                            <span class="kategori-badge">{{ ucfirst($user->role) }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const table = $('#tb_user').DataTable({
            layout: {
                topStart: null,
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            columnDefs: [{ orderable: false, targets: [4] }]
        });

        $('#search-box').on('keyup', function () {
            table.search(this.value).draw();
        });

        $('#page-length').on('change', function () {
            table.page.len(parseInt(this.value)).draw();
        });
    });
</script>
@endpush