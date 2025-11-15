@extends('admin.layout')

@section('content')
<div class="container mt-4">
  <h2>Edit Service</h2>
  <form action="{{ route('admin.service.update', $service->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" value="{{ $service->title }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" required>{{ $service->description }}</textarea>
    </div>
    <div class="mb-3">
      <label>Current Image</label>
      @if($service->image)
        <img src="{{ asset('storage/' . $service->image) }}" alt="Service Image" class="img-thumbnail" width="200">
      @endif
    </div>
    <div class="mb-3">
      <label>New Image (optional)</label>
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
      <label>Slug</label>
      <input type="text" name="slug" value="{{ $service->slug }}" class="form-control" required>
    </div>
    <button class="btn btn-success">Update</button>
  </form>
</div>
@endsection
