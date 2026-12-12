@extends('admin.template')
@section('title', 'Kelola Artikel')
@section('subtitle', 'Kelola artikel dan berita yang tampil di website')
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
            <input type="text" id="search-box" class="form-control" placeholder="Cari artikel...">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Artikel</a>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table w-100" id="tb_article">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Detail Artikel</th>
                    <th>Tanggal</th>
                    <th>Isi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $index => $article)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if ($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="thumb"
                                style="width: 72px; height: 54px; object-fit: cover; border-radius: 8px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td style="min-width: 200px;">
                        <div class="fw-bold fs-5">{{ $article->title }}</div>
                        <div class="text-muted">{{ $article->author }}</div>
                    </td>
                    <td class="text-nowrap" data-order="{{ $article->created_at->timestamp }}">
                        {{ $article->created_at->format('d M Y') }}
                    </td>
                    <td style="min-width: 240px;">{{ Str::limit($article->content, 90) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('article.show', $article->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i> Lihat
                        </a>
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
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
        const table = $('#tb_article').DataTable({
            layout: {
                topStart: null,
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            columnDefs: [{ orderable: false, targets: [1, 4, 5] }]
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