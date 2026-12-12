<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\MenuRestoran;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.home', [
            'totalMenu'     => MenuRestoran::count(),
            'totalArticles' => Article::count(),
            'totalUsers'    => User::count(),
        ]);
    }
}