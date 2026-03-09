<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Post $post): JsonResponse
    {
        $comments = $post->comments()->with('user')->latest()->paginate(15);

        return response()->json($comments);
    }

    public function store(Request $request, Post $post): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $validated['body'],
        ]);

        $comment->load('user');

        return response()->json(['comment' => $comment], 201);
    }

    public function update(Request $request, Post $post, Comment $comment): JsonResponse
    {
        // Only the comment author or admin can update
        if ($request->user()->id !== $comment->user_id && ! $request->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $comment->update($validated);
        $comment->load('user');

        return response()->json(['comment' => $comment]);
    }

    public function destroy(Request $request, Post $post, Comment $comment): JsonResponse
    {
        // Only the comment author or admin can delete
        if ($request->user()->id !== $comment->user_id && ! $request->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully.']);
    }
}
