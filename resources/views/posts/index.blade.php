@extends('layouts.app')

@section('title', '投稿一覧')

@section('content')
    @if (session('flash_message'))
        <p class="text-success">{{ session('flash_message') }}</p>
    @endif

    @if (session('error_message'))
        <p class="text-danger">{{ session('error_message') }}</p>
    @endif

    @auth
        <div class="mb-2">
            <a href="{{ route('posts.create') }}" class="text-decoration-none">新規投稿</a>
        </div>
    @endauth
 
    @if ($posts->isNotEmpty())
        @foreach ($posts as $post)
            <article>
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="card-title fs-5"><a href="{{ route('posts.show', $post) }}" class="d-block me-1">{{ $post->title }}</a></h2>
                    </div>
                </div>
            </article>
        @endforeach
    @else
        <p>投稿はありません。</p>
    @endif
@endsection