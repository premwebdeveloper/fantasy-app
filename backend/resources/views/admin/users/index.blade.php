@extends('admin.layouts.admin')

@section('title', 'All Users')

@section('content')
<div class="content-wrapper p-3">
  <section class="content-header d-flex justify-content-between align-items-center">
    <h1>All Users</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Add User</a>
  </section>

  <section class="content mt-3">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-dark">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $key => $user)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                  @if($user->is_admin)
                    <span class="badge bg-success">Admin</span>
                  @else
                    <span class="badge bg-secondary">User</span>
                  @endif
                </td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                  <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                  <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted">No users found</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
@endsection
