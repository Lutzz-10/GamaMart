<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display published blog & news articles.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $label = trim((string) $request->query('label', ''));

        $posts = Post::published()
            ->with('author')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%')
                        ->orWhere('content', 'like', '%'.$search.'%');
                });
            })
            ->when($label !== '', fn ($query) => $query->where('category_label', $label))
            ->orderByDesc('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $labels = Post::published()
            ->whereNotNull('category_label')
            ->where('category_label', '!=', '')
            ->distinct()
            ->orderBy('category_label')
            ->pluck('category_label');

        return view('posts.index', compact('posts', 'labels', 'search', 'label'));
    }

    /**
     * Display a single published article.
     */
    public function show(Post $post): View
    {
        if (! $post->isPublished()) {
            abort(404);
        }

        $post->load('author');

        $recentPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'recentPosts'));
    }
}
