@extends('layout')

@section('content')
<h1>Category: {{ $category }}</h1>

@foreach($products as $product)
<div class="card">
    {{ $product }}
</div>
@endforeach

@endsection