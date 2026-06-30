@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">New Post</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h3><a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a></h3>
                <p class="text-muted">{{ $post->excerpt }}</p>
                <small class="text-muted">Published: {{ $post->published_at?->format('Y-m-d') ?? '—' }}</small>
            </div>
        </div>
    @endforeach

    {{ $posts->links() }}
</div>
@endsection
