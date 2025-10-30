@extends('admin.layouts.admin')

@section('title', 'Edit Fixture')

@section('content')
<div class="content-wrapper p-3">
  <section class="content-header">
    <h1>Edit Fixture</h1>
    <a href="{{ route('admin.fixtures.index') }}" class="btn btn-secondary float-right">Back</a>
  </section>

  <section class="content mt-3">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.fixtures.update', $fixture->id) }}" method="POST">
          @csrf @method('PUT')

          <div class="form-group">
            <label>Team A</label>
            <input type="text" name="team_a" class="form-control" value="{{ old('team_a', $fixture->team_a) }}" required>
          </div>

          <div class="form-group">
            <label>Team B</label>
            <input type="text" name="team_b" class="form-control" value="{{ old('team_b', $fixture->team_b) }}" required>
          </div>

          <div class="form-group">
            <label>Venue</label>
            <input type="text" name="venue" class="form-control" value="{{ old('venue', $fixture->venue) }}">
          </div>

          <div class="form-group">
            <label>Format</label>
            <select name="format" class="form-control" required>
              @foreach(['T10', 'T20', 'ODI', 'Test'] as $f)
                <option value="{{ $f }}" {{ $fixture->format == $f ? 'selected' : '' }}>{{ $f }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Start Time</label>
            <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', \Carbon\Carbon::parse($fixture->start_time)->format('Y-m-d\TH:i')) }}" required>
          </div>

          <button type="submit" class="btn btn-success">Update Fixture</button>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
