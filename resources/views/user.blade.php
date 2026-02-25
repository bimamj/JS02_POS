@extends('layout')

@section('content')
<h1>User Profile</h1>

<div class="card">
    <p>User ID: {{ $id }}</p>
    <p>Name: {{ $name }}</p>
</div>
@endsection
