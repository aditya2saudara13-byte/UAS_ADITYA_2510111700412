<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu Restoran</title>
    <style>
        @page { margin: 30px 32px; }
        body { font-family: Arial, sans-serif; font-size: 10.5px; color: #000; }

        .judul { text-align: center; font-size: 16px; font-weight: bold; margin: 0 0 3px; }
        .subjudul { text-align: center; font-size: 10.5px; margin: 0 0 4px; }
        .garis { border-top: 2px solid #000; margin: 8px 0 14px; }

        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #444; padding: 5px 6px; vertical-align: middle; }
        th { background-color: #e9ecef; text-align: center; font-size: 10.5px; }
        tbody tr:nth-child(even) td { background-color: #f8f9fa; }

        td.tengah { text-align: center; }
        td.kanan { text-align: right; white-space: nowrap; }
        img.foto { width: 70px; }

        .total { margin-top: 10px; font-size: 10.5px; }
    </style>
</head>
<body>
    <div class="judul">LAPORAN DATA MENU RESTORAN</div>
    <div class="subjudul">Mangkuto Minang</div>
    <div class="subjudul">Tanggal Cetak: {{ date('d-m-Y') }}</div>
    <div class="garis"></div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 8%;">ID Menu</th>
                <th style="width: 12%;">Gambar</th>
                <th style="width: 19%;">Nama Menu</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 11%;">Harga</th>
                <th style="width: 34%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $index => $menu)
                <tr>
                    <td class="tengah">{{ $index + 1 }}</td>
                    <td class="tengah">{{ $menu->kode_menu }}</td>
                    <td class="tengah">
                        @if ($menu->gambar && file_exists(public_path('images/' . $menu->gambar)))
                            <img class="foto" src="{{ public_path('images/' . $menu->gambar) }}" alt="Gambar">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td class="kanan">{{ $menu->harga_rupiah }}</td>
                    <td>{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="tengah">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total menu: {{ $menus->count() }}</div>
</body>
</html>