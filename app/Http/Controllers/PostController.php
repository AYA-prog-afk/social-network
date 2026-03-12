<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'likes'])->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'post' => $post->load('user')
        ]);
    }

    public function update(Request $request, Post $post)
    {
        if (Gate::denies('update', $post)) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $post->update($request->only(['title', 'content']));

        return response()->json(['success' => true, 'post' => $post]);
    }

    public function destroy(Post $post)
    {
        if (Gate::denies('delete', $post)) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $post->delete();

        return response()->json(['success' => true]);
    }

    public function toggleLike(Post $post)
    {
        $like = Like::where('user_id', Auth::id())
                    ->where('post_id', $post->id)
                    ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => Auth::id(),
                'post_id' => $post->id
            ]);
            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'count' => $post->likes()->count()
        ]);
    }
}
