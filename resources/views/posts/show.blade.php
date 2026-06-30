@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $post->title }}</h1>
        <div>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-secondary">Edit</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</button>
            </form>
        </div>
    </div>

    <p class="text-muted">{{ $post->excerpt }}</p>
    <div class="mt-4">{!! nl2br(e($post->content)) !!}</div>
</div>
@endsection
