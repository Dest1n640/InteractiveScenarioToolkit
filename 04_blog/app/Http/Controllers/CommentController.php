<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_if($post->published_at === null, 404);

        $post->comments()->create($request->validate(['body' => ['required', 'string', 'max:2000']]));

        return to_route('posts.show', $post)->with('status', 'Комментарий отправлен на модерацию.');
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->forceFill(['approved_at' => now()])->save();

        return to_route('manage.posts.edit', $comment->post_id)->with('status', 'Комментарий одобрен.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return to_route('manage.posts.edit', $comment->post_id)->with('status', 'Комментарий отклонён.');
    }
}
