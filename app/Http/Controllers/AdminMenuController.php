<?php

namespace App\Http\Controllers;

use App\Models\MenuRestoran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menus = MenuRestoran::latest('id_menu')->get();

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.create', ['kategoriList' => MenuRestoran::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());

        $gambar = time() . '_' . preg_replace('/\s+/', '_', $request->file('gambar')->getClientOriginalName());
        $request->file('gambar')->move(public_path('images'), $gambar);
        $data['gambar'] = $gambar;

        MenuRestoran::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $menu = MenuRestoran::findOrFail($id);

        return view('admin.menu.show', compact('menu'));
    }

    public function edit(string $id)
    {
        $menu = MenuRestoran::findOrFail($id);

        return view('admin.menu.edit', [
            'menu' => $menu,
            'kategoriList' => MenuRestoran::KATEGORI,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $menu = MenuRestoran::findOrFail($id);

        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            // hapus gambar lama, simpan yang baru
            if ($menu->gambar && file_exists(public_path('images/' . $menu->gambar))) {
                unlink(public_path('images/' . $menu->gambar));
            }

            $gambar = time() . '_' . preg_replace('/\s+/', '_', $request->file('gambar')->getClientOriginalName());
            $request->file('gambar')->move(public_path('images'), $gambar);
            $data['gambar'] = $gambar;
        } else {
            unset($data['gambar']);
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $menu = MenuRestoran::findOrFail($id);

        if ($menu->gambar && file_exists(public_path('images/' . $menu->gambar))) {
            unlink(public_path('images/' . $menu->gambar));
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function exportPDF()
    {
        $menus = MenuRestoran::orderBy('id_menu')->get();

        $pdf = Pdf::loadView('admin.menu.pdf', compact('menus'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('laporan-data-menu-restoran.pdf');
    }

    // ===== Validasi =====

    private function rules(bool $gambarWajib): array
    {
        return [
            'nama_menu' => 'required|string|max:100',
            'kategori' => ['required', Rule::in(MenuRestoran::KATEGORI)],
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'gambar' => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max' => 'Nama menu maksimal 100 karakter.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat (tanpa titik atau koma).',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'gambar.required' => 'Gambar menu wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, atau jpg.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Pastikan ukuran maksimal 2 MB.',
        ];
    }
}