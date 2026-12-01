<?php

use App\Models\Post;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('blog:publish-due', function () {
    $now = now();

    foreach (Post::whereNull('published_at')->where('scheduled_at', '<=', $now)->lazyById() as $post) {
        $post->publish($now);
    }
})->purpose('Опубликовать записи, для которых наступило время публикации');

Schedule::command('blog:publish-due')->everyMinute();
