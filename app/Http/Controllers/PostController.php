<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        // Menggunakan input() agar editor (Intelephense) tidak menganggap error
        $post = Post::create([
            'content' => $request->input('content'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'New post created',
            'data' => [
                'post' => $post
            ]
        ]);
    }

    public function getPostById($id)
    {
        // Gunakan find() lalu cek manual, atau findOrFail()
        $post = Post::find($id);

        // Jika data tidak ditemukan, beri respon error yang jelas
        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Post grabbed',
            'data' => [
                'post' => [
                    'id' => $post->id,
                    'content' => $post->content,
                    'comments' => $post->comments, // Pastikan relasi 'comments' sudah ada di Model Post
                    'tags' => $post->tags,
                ]
            ]
        ]);
    }

    // public function addTag($id, $tagId)
    // {
    //     $post = Post::find($id);
    //     $post->tags()->attach($tagId);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Tag added to post',
    //     ]);
    // }
    public function addTag($id, $tagId)
    {
        try {
            $post = Post::find($id);
            $post->tags()->attach($tagId);
            return response()->json([
                'success' => true,
                'message' => 'Tag added to post',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}