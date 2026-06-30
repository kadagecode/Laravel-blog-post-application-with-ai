@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Post</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('posts._form')
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
