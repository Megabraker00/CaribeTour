<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\Status;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(): View
    {
        return view('admin.comment.index');
    }

    public function create(): View
    {
        return view('admin.comment.create', [
            'blogs' => $this->blogs(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Comment::create($this->validated($request));

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comentario creado correctamente.');
    }

    public function show(Comment $comment): View
    {
        $comment->load(['blog', 'statusRecord']);

        return view('admin.comment.show', ['comment' => $comment]);
    }

    public function publish(Comment $comment): RedirectResponse
    {
        $comment->update([
            'status_id' => Status::idFor(Comment::class, Status::COMMENT_PUBLISHED),
        ]);

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comentario publicado correctamente.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comentario eliminado correctamente.');
    }

    private function blogs()
    {
        return Blog::query()->orderBy('name')->get(['id', 'name']);
    }

    private function statuses()
    {
        return Status::query()
            ->where('statusable', Comment::class)
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'blog_id' => ['required', 'integer', Rule::exists('blogs', 'id')],
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'comment' => 'required|string|max:2000',
            'status_id' => [
                'required',
                'integer',
                Rule::exists('statuses', 'id')->where('statusable', Comment::class),
            ],
        ], [
            'blog_id.required' => 'Selecciona el post.',
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es válido.',
            'comment.required' => 'El comentario es obligatorio.',
            'status_id.required' => 'Selecciona un estado.',
        ]);
    }
}
