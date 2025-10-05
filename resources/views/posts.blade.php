<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Posts - Esquemas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto">
        <header class="mb-6">
            <h1 class="text-3xl font-bold">Posts - Esquemas</h1>
            <p class="text-sm text-gray-600">Listado de posts con su autor y etiquetas - Angel Valdiviezo.</p>
        </header>

        @foreach($posts as $post)
            <article class="bg-white p-4 rounded shadow mb-4">
                <h2 class="text-xl font-semibold">{{ $post->title }}</h2>
                <p class="text-sm text-gray-500">Autor: {{ $post->user->name ?? '—' }}</p>
                <div class="mt-2 text-gray-700">
                    {{ $post->content }}
                </div>
                <div class="mt-3">
                    @foreach($post->tags as $tag)
                        <span class="inline-block bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-sm mr-2">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </article>
        @endforeach

    </div>
</body>
</html>
