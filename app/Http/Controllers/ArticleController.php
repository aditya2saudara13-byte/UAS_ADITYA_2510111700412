<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(6);

        return view('page.article', compact('articles'));
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);

        return view('page.article-detail', compact('article'));
    }
}