<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Post::with(['user', 'category', 'tags'])
            ->withCount('comments');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by tag
        if ($request->has('tag_id')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag_id);
            });
        }

        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $posts = $query->latest()->paginate($request->get('per_page', 15));

        return response()->json($posts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'excerpt'        => 'nullable|string',
            'body'           => 'required|string',
            'category_id'    => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|string|max:255',
            'status'         => 'in:draft,published',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:tags,id',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid();

        if (isset($validated['status']) && $validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $tags = $validated['tags'] ?? [];
        unset($validated['tags']);

        $post = Post::create($validated);

        if (! empty($tags)) {
            $post->tags()->sync($tags);
        }

        $post->load(['user', 'category', 'tags']);

        return response()->json(['post' => $post], 201);
    }

    public function show(Post $post): JsonResponse
    {
        $post->load(['user', 'category', 'tags', 'comments.user']);

        return response()->json(['post' => $post]);
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        // Only the author or admin can update
        if ($request->user()->id !== $post->user_id && ! $request->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'title'          => 'sometimes|required|string|max:255',
            'excerpt'        => 'nullable|string',
            'body'           => 'sometimes|required|string',
            'category_id'    => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|string|max:255',
            'status'         => 'in:draft,published',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:tags,id',
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid();
        }

        if (isset($validated['status']) && $validated['status'] === 'published' && ! $post->published_at) {
            $validated['published_at'] = now();
        }

        $tags = $validated['tags'] ?? null;
        unset($validated['tags']);

        $post->update($validated);

        if ($tags !== null) {
            $post->tags()->sync($tags);
        }

        $post->load(['user', 'category', 'tags']);

        return response()->json(['post' => $post]);
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        // Only the author or admin can delete
        if ($request->user()->id !== $post->user_id && ! $request->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully.']);
    }
}
