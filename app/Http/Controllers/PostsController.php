<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostsController extends Controller
{
    protected $ai;

    public function __construct(AiService $ai)
    {
        $this->ai = $ai;
    }

    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'published_at' => 'nullable|date',
            'generate_ai' => 'nullable|boolean',
            'keywords' => 'nullable|string',
        ]);

        $slug = Str::slug($data['title']);
        $original = $slug;
        $i = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }

        $content = $data['content'] ?? null;
        if ($request->boolean('generate_ai') || (!$content && $request->filled('title'))) {
            $generated = $this->ai->generatePost($data['title'], $data['keywords'] ?? '');
            if ($generated) {
                $content = $generated;
                if (empty($data['excerpt'])) {
                    $data['excerpt'] = Str::limit(strip_tags($generated), 200);
                }
            }
        }

        $post = Post::create([
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $content,
            'published_at' => $data['published_at'] ?? null,
        ]);

        return redirect()->route('posts.show', $post->id)->with('success', 'Post created.');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'published_at' => 'nullable|date',
            'generate_ai' => 'nullable|boolean',
            'keywords' => 'nullable|string',
        ]);

        if ($post->title !== $data['title']) {
            $slug = Str::slug($data['title']);
            $original = $slug;
            $i = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $post->slug = $slug;
        }

        $content = $data['content'] ?? $post->content;
        if ($request->boolean('generate_ai')) {
            $generated = $this->ai->generatePost($data['title'], $data['keywords'] ?? '');
            if ($generated) {
                $content = $generated;
                if (empty($data['excerpt'])) {
                    $data['excerpt'] = Str::limit(strip_tags($generated), 200);
                }
            }
        }

        $post->fill([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $content,
            'published_at' => $data['published_at'] ?? null,
        ]);
        $post->save();

        return redirect()->route('posts.show', $post->id)->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'keywords' => 'nullable|string',
        ]);

        $content = $this->ai->generatePost($data['title'], $data['keywords'] ?? '');
        return response()->json(['content' => $content]);
    }
}
