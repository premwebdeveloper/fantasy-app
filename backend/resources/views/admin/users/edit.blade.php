@extends('admin.layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="content-wrapper p-3">
  <section class="content-header">
    <h1>Edit User</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary float-right">Back</a>
  </section>

  <section class="content mt-3">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
          @csrf @method('PUT')
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
          </div>

          <div class="form-group">
            <label>New Password (leave blank to keep old)</label>
            <input type="password" name="password" class="form-control">
          </div>

          <div class="form-check mb-3">
            <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input" {{ $user->is_admin ? 'checked' : '' }}>
            <label for="is_admin" class="form-check-label">Make Admin</label>
          </div>

          <button type="submit" class="btn btn-success">Update User</button>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
