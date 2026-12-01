<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\View\View;

class PostController
{
    public function published(): View
    {
        return view('home', ['posts' => Post::whereNotNull('published_at')->latest('published_at')->get()]);
    }

    public function show(Post $post): View
    {
        abort_if($post->published_at === null, 404);

        return view('post', [
            'post' => $post,
            'comments' => $post->comments()->whereNotNull('approved_at')->oldest()->get(),
        ]);
    }

    public function index(): View
    {
        return view('manage', ['posts' => Post::latest()->get()]);
    }

    public function create(): View
    {
        return view('edit', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = Post::create($this->validateContent($request));

        return to_route('manage.posts.edit', $post)->with('status', 'Черновик создан.');
    }

    public function edit(Post $post): View
    {
        return view('edit', ['post' => $post, 'pending' => $post->comments()->whereNull('approved_at')->oldest()->get()]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validateContent($request));

        return back()->with('status', 'Запись сохранена.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('manage.posts.index')->with('status', 'Запись удалена.');
    }

    public function publish(Post $post): RedirectResponse
    {
        $post->publish();

        return back()->with('status', 'Запись опубликована.');
    }

    public function schedule(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
        ]);

        $updated = Post::whereKey($post->id)->whereNull('published_at')->update([
            'scheduled_at' => Date::parse($data['scheduled_at']),
        ]);
        abort_unless($updated, 409);

        return back()->with('status', 'Публикация запланирована.');
    }

    public function unpublish(Post $post): RedirectResponse
    {
        Post::whereKey($post->id)->update(['published_at' => null, 'scheduled_at' => null]);

        return back()->with('status', 'Запись возвращена в черновики.');
    }

    private function validateContent(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
        ]);
    }
}
