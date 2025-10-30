@extends('admin.layouts.admin')

@section('title', 'All Fixtures')

@section('content')
<div class="content-wrapper p-3">
  <section class="content-header d-flex justify-content-between align-items-center">
    <h1>All Fixtures</h1>
    <a href="{{ route('admin.fixtures.create') }}" class="btn btn-primary">+ Add Fixture</a>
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
              <th>Team A</th>
              <th>Team B</th>
              <th>Venue</th>
              <th>Format</th>
              <th>Start Time</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($fixtures as $key => $fixture)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $fixture->team_a }}</td>
                <td>{{ $fixture->team_b }}</td>
                <td>{{ $fixture->venue ?? '-' }}</td>
                <td>{{ $fixture->format }}</td>
                <td>{{ \Carbon\Carbon::parse($fixture->start_time)->format('d M Y, h:i A') }}</td>
                <td>
                  <a href="{{ route('admin.fixtures.edit', $fixture->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                  <form action="{{ route('admin.fixtures.destroy', $fixture->id) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this fixture?')">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted">No fixtures found</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
@endsection
