@extends('admin.layout')

@section('content')
<div class="container">
    <h1>Add Hero Section</h1>
    <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.hero.form')
        <button class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
