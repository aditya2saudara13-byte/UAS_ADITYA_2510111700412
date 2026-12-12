@extends('admin.template')
@section('title', 'Data Menu Restoran')
@section('subtitle', 'Kelola daftar menu, harga, gambar, dan cetak laporan PDF')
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
            <input type="text" id="search-box" class="form-control" placeholder="Cari menu...">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        </div>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Menu</a>
        <a href="{{ route('admin.menu.pdf') }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf-fill"></i> Export PDF</a>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table w-100" id="tb_menu">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Menu</th>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $index => $menu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-nowrap">{{ $menu->kode_menu }}</td>
                     <td>
                        <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="thumb"
                            style="width: 72px; height: 54px; object-fit: cover; border-radius: 8px;">
                    </td>
                    <td><div class="fw-bold fs-5">{{ $menu->nama_menu }}</div></td>
                    <td><span class="kategori-badge">{{ $menu->kategori }}</span></td>
                    <td class="text-nowrap" data-order="{{ $menu->harga }}">{{ $menu->harga_rupiah }}</td>
                    <td style="min-width: 220px;">{{ Str::limit($menu->deskripsi, 80) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.menu.show', $menu->id_menu) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye-fill"></i> Detail
                        </a>
                        <a href="{{ route('admin.menu.edit', $menu->id_menu) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('admin.menu.destroy', $menu->id_menu) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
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
        const table = $('#tb_menu').DataTable({
            layout: {
                topStart: null,
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            columnDefs: [{ orderable: false, targets: [2, 6, 7] }]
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