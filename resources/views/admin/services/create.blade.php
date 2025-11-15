@extends('admin.layout')

@section('content')
<div class="container mt-4">
  <h2>Add Service</h2>
  <form action="{{ route('admin.service.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label>Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>
    <div class="mb-3">
      <label>Slug</label>
      <input type="text" name="slug" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
  </form>
</div>
@endsection
