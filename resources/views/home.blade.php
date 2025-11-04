@extends('layout')

@section('content')
<div class="university-list">
    @foreach ($universities as $u)
        <div class="university-card">
            <img src="{{ asset('images/' . $u['image']) }}" alt="{{ $u['name'] }}">
            <div class="university-info">
                <h2>{{ $u['name'] }}</h2>
                <p>{{ $u['description'] }}</p>
                <a href="/posts/{{ $u['slug'] }}" class="read-more">Read More →</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
