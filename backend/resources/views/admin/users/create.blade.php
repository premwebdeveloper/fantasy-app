@extends('admin.layouts.admin')

@section('title', 'Add User')

@section('content')
<div class="content-wrapper p-3">
  <section class="content-header">
    <h1>Add User</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary float-right">Back</a>
  </section>

  <section class="content mt-3">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
          </div>

          <div class="form-check mb-3">
            <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input">
            <label for="is_admin" class="form-check-label">Make Admin</label>
          </div>

          <button type="submit" class="btn btn-success">Save User</button>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
