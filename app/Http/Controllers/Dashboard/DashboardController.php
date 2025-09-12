<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $postCount = Post::count();
        $categoryCount = Category::count();
        $userCount = User::count();
        $recentPosts = Post::where('is_published', true)->with(['category', 'author'])->latest()->take(3)->get();

        return view("dashboard.index", compact(
            'postCount',
            'categoryCount',
            'userCount',
            'recentPosts'
        ));
    }
}
