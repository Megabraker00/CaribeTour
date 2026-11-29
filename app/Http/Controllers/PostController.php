<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use App\Models\Status;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $blogs = Blog::query()
            ->with(['images', 'createdUser'])
            ->withCount(['comments as published_comments_count' => function ($query) {
                $query->whereStatusSlug(Status::COMMENT_PUBLISHED);
            }])
            ->whereStatusSlug(Status::BLOG_PUBLISHED)
            ->orderByDesc('id')
            ->get();

        return view('blogs', ['blogs' => $blogs]);
    }

    public function show(string $postSlug)
    {
        $post = Blog::query()
            ->with([
                'images',
                'createdUser',
                'comments' => function ($query) {
                    $query->whereStatusSlug(Status::COMMENT_PUBLISHED)->orderBy('id');
                },
            ])
            ->where('slug', $postSlug)
            ->whereStatusSlug(Status::BLOG_PUBLISHED)
            ->firstOrFail();

        return view('blog_post', ['post' => $post]);
    }

    public function storeComment(Request $request, Blog $post): RedirectResponse
    {
        abort_unless($post->hasStatusSlug(Status::BLOG_PUBLISHED), 404);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'comment' => 'required|string|max:2000',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es válido.',
            'comment.required' => 'El comentario es obligatorio.',
        ]);

        Comment::create([
            ...$validated,
            'blog_id' => $post->id,
            'status_id' => Status::idFor(Comment::class, Status::COMMENT_PENDING),
        ]);

        return redirect()
            ->route('blogs.show', $post->slug)
            ->withFragment('comentarios')
            ->with('success', 'Hemos recibido tu comentario. Lo publicaremos cuando lo revisemos.');
    }
}
