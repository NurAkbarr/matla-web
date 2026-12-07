<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $activeCategorySlug = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $categories = BlogCategory::active()
            ->ordered()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->get();

        $activeCategory = $activeCategorySlug !== ''
            ? $categories->firstWhere('slug', $activeCategorySlug)
            : null;

        $totalPublished = BlogPost::published()->count();

        $baseQuery = BlogPost::with('category')
            ->published()
            ->when($activeCategory, fn ($q) => $q->where('blog_category_id', $activeCategory->id))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('excerpt', 'LIKE', "%{$search}%")
                        ->orWhere('author_name', 'LIKE', "%{$search}%")
                        ->orWhere('content', 'LIKE', "%{$search}%");
                });
            });

        $isGalleryMode = $activeCategory && $activeCategory->slug === 'galeri';
        $featuredPost = null;

        // Show editorial featured split on page 1 when not searching and not in gallery grid mode
        if ((int) $request->query('page', 1) === 1 && $search === '' && !$isGalleryMode) {
            $featuredPost = (clone $baseQuery)
                ->orderByDesc('is_featured')
                ->latestPublished()
                ->first();
        }

        $postsQuery = (clone $baseQuery)
            ->when($featuredPost, fn ($q) => $q->where('id', '!=', $featuredPost->id))
            ->latestPublished();

        $posts = $postsQuery->paginate($isGalleryMode ? 12 : 9)->withQueryString();

        return view('blog.index', compact(
            'categories',
            'activeCategory',
            'activeCategorySlug',
            'search',
            'totalPublished',
            'featuredPost',
            'posts',
            'isGalleryMode'
        ));
    }

    public function show(string $slug)
    {
        $post = BlogPost::with('category')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $viewedKey = 'blog_viewed_' . $post->id;
        if (!session()->has($viewedKey)) {
            $post->increment('views_count');
            session()->put($viewedKey, true);
        }

        $relatedPosts = BlogPost::with('category')
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn ($q) => $q->where('blog_category_id', $post->blog_category_id))
            ->latestPublished()
            ->limit(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $needed = 3 - $relatedPosts->count();
            $excludeIds = $relatedPosts->pluck('id')->push($post->id)->all();
            $morePosts = BlogPost::with('category')
                ->published()
                ->whereNotIn('id', $excludeIds)
                ->latestPublished()
                ->limit($needed)
                ->get();
            $relatedPosts = $relatedPosts->concat($morePosts);
        }

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}

