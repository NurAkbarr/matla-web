<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $categoryFilter = $request->query('category', '');
        $search = trim((string) $request->query('q', ''));

        $query = BlogPost::with('category')->orderByDesc('created_at');

        if ($statusFilter === 'published') {
            $query->where('is_published', true);
        } elseif ($statusFilter === 'draft') {
            $query->where('is_published', false);
        }

        if ($categoryFilter !== '') {
            $query->where('blog_category_id', $categoryFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('author_name', 'LIKE', "%{$search}%")
                    ->orWhere('excerpt', 'LIKE', "%{$search}%");
            });
        }

        $posts = $query->paginate(12)->withQueryString();
        $categories = BlogCategory::ordered()->withCount('posts')->get();

        $counts = [
            'all' => BlogPost::count(),
            'published' => BlogPost::where('is_published', true)->count(),
            'draft' => BlogPost::where('is_published', false)->count(),
        ];

        return view('backend.admin.blog.index', compact(
            'posts',
            'categories',
            'counts',
            'statusFilter',
            'categoryFilter',
            'search'
        ));
    }

    public function create()
    {
        $categories = BlogCategory::ordered()->get();

        return view('backend.admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'blog_category_id' => 'required|exists:blog_categories,id',
            'author_name' => 'required|string|max:120',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'external_link' => 'nullable|url|max:500',
            'published_at' => 'nullable|date',
        ], [
            'title.required' => 'Judul postingan wajib diisi.',
            'blog_category_id.required' => 'Kategori wajib dipilih.',
            'author_name.required' => 'Nama penulis atau kreator wajib diisi.',
            'content.required' => 'Isi konten wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'thumbnail.max' => 'Ukuran gambar maksimal 5 MB.',
            'external_link.url' => 'Tautan eksternal harus berupa URL yang valid (diawali https://).',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = ImageOptimizerService::storeAsWebp($request->file('thumbnail'), 'direct_blog', 1400, 84);
        }

        $isPublished = $request->has('is_published');
        $isFeatured = $request->has('is_featured');

        if ($isFeatured) {
            BlogPost::where('is_featured', true)->update(['is_featured' => false]);
        }

        BlogPost::create([
            'blog_category_id' => $validated['blog_category_id'],
            'user_id' => Auth::id(),
            'title' => trim($validated['title']),
            'slug' => BlogPost::generateUniqueSlug($validated['title']),
            'author_name' => trim($validated['author_name']),
            'excerpt' => $validated['excerpt'] ? trim($validated['excerpt']) : null,
            'content' => BlogPost::sanitizeContent($validated['content']),
            'thumbnail' => $thumbnailPath,
            'external_link' => $validated['external_link'] ? trim($validated['external_link']) : null,
            'is_featured' => $isFeatured,
            'is_published' => $isPublished,
            'published_at' => $validated['published_at'] ?? ($isPublished ? now() : null),
        ]);

        return redirect()
            ->route('backend.admin.blog.index')
            ->with('success', 'Postingan blog berhasil ditambahkan.');
    }

    public function edit(BlogPost $blog)
    {
        $categories = BlogCategory::ordered()->get();

        return view('backend.admin.blog.edit', [
            'post' => $blog,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'blog_category_id' => 'required|exists:blog_categories,id',
            'author_name' => 'required|string|max:120',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'external_link' => 'nullable|url|max:500',
            'published_at' => 'nullable|date',
        ], [
            'title.required' => 'Judul postingan wajib diisi.',
            'blog_category_id.required' => 'Kategori wajib dipilih.',
            'author_name.required' => 'Nama penulis atau kreator wajib diisi.',
            'content.required' => 'Isi konten wajib diisi.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'thumbnail.max' => 'Ukuran gambar maksimal 5 MB.',
            'external_link.url' => 'Tautan eksternal harus berupa URL yang valid (diawali https://).',
        ]);

        $isPublished = $request->has('is_published');
        $isFeatured = $request->has('is_featured');

        if ($isFeatured && !$blog->is_featured) {
            BlogPost::where('id', '!=', $blog->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $data = [
            'blog_category_id' => $validated['blog_category_id'],
            'title' => trim($validated['title']),
            'author_name' => trim($validated['author_name']),
            'excerpt' => $validated['excerpt'] ? trim($validated['excerpt']) : null,
            'content' => BlogPost::sanitizeContent($validated['content']),
            'external_link' => $validated['external_link'] ? trim($validated['external_link']) : null,
            'is_featured' => $isFeatured,
            'is_published' => $isPublished,
            'published_at' => $validated['published_at'] ?? ($isPublished && !$blog->published_at ? now() : $blog->published_at),
        ];

        if ($blog->title !== $data['title']) {
            $data['slug'] = BlogPost::generateUniqueSlug($data['title'], $blog->id);
        }

        if ($request->has('remove_thumbnail') && $blog->thumbnail) {
            if (Storage::disk('direct_blog')->exists($blog->thumbnail)) {
                Storage::disk('direct_blog')->delete($blog->thumbnail);
            }
            $data['thumbnail'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($blog->thumbnail && Storage::disk('direct_blog')->exists($blog->thumbnail)) {
                Storage::disk('direct_blog')->delete($blog->thumbnail);
            }
            $data['thumbnail'] = ImageOptimizerService::storeAsWebp($request->file('thumbnail'), 'direct_blog', 1400, 84);
        }

        $blog->update($data);

        return redirect()
            ->route('backend.admin.blog.index')
            ->with('success', 'Postingan blog berhasil diperbarui.');
    }

    public function togglePublish(BlogPost $blog)
    {
        $nextStatus = !$blog->is_published;
        $blog->update([
            'is_published' => $nextStatus,
            'published_at' => $nextStatus && !$blog->published_at ? now() : $blog->published_at,
        ]);

        $label = $nextStatus ? 'dipublikasikan' : 'dijadikan draft';

        return back()->with('success', "Postingan \"{$blog->title}\" berhasil {$label}.");
    }

    public function toggleFeatured(BlogPost $blog)
    {
        $nextFeatured = !$blog->is_featured;

        if ($nextFeatured) {
            BlogPost::where('id', '!=', $blog->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $blog->update(['is_featured' => $nextFeatured]);

        $label = $nextFeatured ? 'dijadikan sorotan utama' : 'dilepas dari sorotan utama';

        return back()->with('success', "Postingan \"{$blog->title}\" berhasil {$label}.");
    }

    public function destroy(BlogPost $blog)
    {
        if ($blog->thumbnail && Storage::disk('direct_blog')->exists($blog->thumbnail)) {
            Storage::disk('direct_blog')->delete($blog->thumbnail);
        }

        $blog->delete();

        return redirect()
            ->route('backend.admin.blog.index')
            ->with('success', 'Postingan blog berhasil dihapus.');
    }
}

