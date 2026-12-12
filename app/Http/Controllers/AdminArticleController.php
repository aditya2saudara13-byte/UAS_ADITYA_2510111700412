<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class AdminArticleController extends Controller
{
    private const DIR = 'uploads/articles';

    public function index()
    {
        $articles = Article::latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $file = $request->file('image');
        $name = $file->hashName();
        $file->move(public_path(self::DIR), $name);

        Article::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'content' => $validated['content'],
            'image' => $name,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $article = Article::findOrFail($id);
        $data = [
            'title' => $validated['title'],
            'author' => $validated['author'],
            'content' => $validated['content'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($article->image);
            $file = $request->file('image');
            $name = $file->hashName();
            $file->move(public_path(self::DIR), $name);
            $data['image'] = $name;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $this->deleteImage($article->image);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function deleteImage(?string $image): void
    {
        if ($image && file_exists(public_path(self::DIR . '/' . $image))) {
            unlink(public_path(self::DIR . '/' . $image));
        }
    }
}