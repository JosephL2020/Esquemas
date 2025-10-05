<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Tag;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $tags = Tag::all();

        for ($i = 1; $i <= 5; $i++) {
            $post = Post::create([
                'title' => "Post {$i}",
                'content' => "Contenido de ejemplo para Post {$i}.",
                'user_id' => $users->random()->id,
            ]);

            // Adjuntar 1-3 tags aleatorios
            $post->tags()->attach($tags->random(rand(1, min(3, $tags->count())))->pluck('id')->toArray());
        }
    }
}
