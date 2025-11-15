@extends('admin.layout')

@section('content')
<div class="container mt-4">
  <h2>Edit Client</h2>
  <form action="{{ route('admin.client.update', $client->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" value="{{ $client->name }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Logo</label><br>
      @if($client->logo)
        <img src="{{ asset('storage/'.$client->logo) }}" width="100"><br>
      @endif
      <input type="file" name="logo" class="form-control mt-2">
    </div>
    <button class="btn btn-success">Update</button>
  </form>
</div>
@endsection
