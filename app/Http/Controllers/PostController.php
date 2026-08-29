<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with(['author', 'category'])
            ->latest()
            ->paginate(15)
            ->through(fn($post) => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'post_type' => $post->post_type,
                'status' => $post->status,
                'author_name' => $post->author->name ?? 'Unknown',
                'category_name' => $post->category->name ?? 'Uncategorized',
                'created_at' => $post->created_at->format('M d, Y'),
                'preview_url' => $post->status === 'published' ? route('public.journal.show', $post->slug) : null,
            ]);

        return Inertia::render('Admin/Posts/Index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Posts/Create', [
            'categories' => PostCategory::select('id', 'name')->orderBy('name')->get(),
            'postTypes' => ['Kritik Seni', 'Wawancara', 'Berita'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'post_type' => 'required|in:Kritik Seni,Wawancara,Berita',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'category_id' => 'nullable|exists:post_categories,id',
            'featured_images' => 'nullable|array',
            'featured_images.*' => 'image|max:5120',
        ]);

        $postData = collect($validated)->except(['featured_images'])->toArray();
        $postData['author_id'] = Auth::id(); // Assign to currently logged in admin

        $post = Post::create($postData);

        foreach ($request->file('featured_images', []) as $image) {
            $post->addMedia($image)->toMediaCollection('featured_image');
        }

        return redirect()->route('admin.posts.index')->with('message', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load(['author', 'category']);
        return Inertia::render('Admin/Posts/Show', [
            'post' => [
                ...$post->toArray(),
                'featured_image_url' => $post->getFirstMediaUrl('featured_image'),
                'featured_image_urls' => $post->getMedia('featured_image')->sortBy('order_column')->map(fn ($media) => $media->getUrl())->values(),
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return Inertia::render('Admin/Posts/Edit', [
            'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'excerpt' => $post->excerpt,
                'content' => $post->content,
                'post_type' => $post->post_type,
                'status' => $post->status,
                'meta_title' => $post->meta_title,
                'meta_description' => $post->meta_description,
                'category_id' => $post->category_id,
                'featured_image_url' => $post->getFirstMediaUrl('featured_image'),
                'featured_images' => $post->getMedia('featured_image')
                    ->sortBy('order_column')
                    ->map(fn ($media) => [
                        'id' => $media->id,
                        'url' => $media->getUrl(),
                    ])
                    ->values(),
            ],
            'categories' => PostCategory::select('id', 'name')->orderBy('name')->get(),
            'postTypes' => ['Kritik Seni', 'Wawancara', 'Berita'],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'post_type' => 'required|in:Kritik Seni,Wawancara,Berita',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'category_id' => 'nullable|exists:post_categories,id',
            'featured_images' => 'nullable|array',
            'featured_images.*' => 'image|max:5120',
            'delete_featured_images' => 'nullable|boolean',
        ]);

        $postData = collect($validated)->except(['featured_images', 'delete_featured_images'])->toArray();
        $post->update($postData);

        if ($request->boolean('delete_featured_images')) {
            $post->clearMediaCollection('featured_image');
        }

        foreach ($request->file('featured_images', []) as $image) {
            $post->addMedia($image)->toMediaCollection('featured_image');
        }

        return redirect()->route('admin.posts.index')->with('message', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('message', 'Post deleted successfully.');
    }

    public function destroyImage(Post $post, Media $media)
    {
        abort_unless(
            $media->model_type === $post::class
            && (int) $media->model_id === (int) $post->id
            && $media->collection_name === 'featured_image',
            404
        );

        $media->delete();

        return back()->with('message', 'Gambar artikel berhasil dihapus.');
    }

    public function reorderImages(Request $request, Post $post)
    {
        $validated = $request->validate([
            'image_ids' => ['required', 'array', 'min:1'],
            'image_ids.*' => ['integer'],
        ]);

        $media = $post->getMedia('featured_image');
        $ownedIds = $media->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $requestedIds = collect($validated['image_ids'])->map(fn ($id) => (int) $id)->values()->all();

        abort_unless($ownedIds === $requestedIds || $ownedIds === collect($requestedIds)->sort()->values()->all(), 422);

        Media::setNewOrder($requestedIds);

        return back()->with('message', 'Urutan gambar artikel berhasil diperbarui.');
    }
}
