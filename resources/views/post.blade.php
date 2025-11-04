@extends('layout')

@section('content')
<div class="post-container">
    <h1>{{ $post['name'] }}</h1>
    <p>{{ $post['description'] }}</p>

    <a href="/" class="back-link">← kembali</a>
</div>
@endsection
