@extends('layouts.app')

@section('content')
<div class="container">
    <h1>New Post</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        @include('posts._form')
        <button class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
