@extends('admin.layout')

@section('content')
<div class="container mt-4">
  <h2>Add Client</h2>
  <form action="{{ route('admin.client.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Logo</label>
      <input type="file" name="logo" class="form-control">
    </div>
    <button class="btn btn-success">Save</button>
  </form>
</div>
@endsection
