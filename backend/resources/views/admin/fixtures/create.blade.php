@extends('admin.layouts.admin')

@section('title', 'Add Fixture')

@section('content')
<div class="content-wrapper p-3">
  <section class="content-header">
    <h1>Add Fixture</h1>
    <a href="{{ route('admin.fixtures.index') }}" class="btn btn-secondary float-right">Back</a>
  </section>

  <section class="content mt-3">
    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.fixtures.store') }}" method="POST">
          @csrf

          <div class="form-group">
            <label>Team A</label>
            <input type="text" name="team_a" class="form-control" value="{{ old('team_a') }}" required>
            @error('team_a') <small class="text-danger">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label>Team B</label>
            <input type="text" name="team_b" class="form-control" value="{{ old('team_b') }}" required>
            @error('team_b') <small class="text-danger">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label>Venue</label>
            <input type="text" name="venue" class="form-control" value="{{ old('venue') }}">
          </div>

          <div class="form-group">
            <label>Format</label>
            <select name="format" class="form-control" required>
              <option value="">Select Format</option>
              <option value="T10" {{ old('format') == 'T10' ? 'selected' : '' }}>T10</option>
              <option value="T20" {{ old('format') == 'T20' ? 'selected' : '' }}>T20</option>
              <option value="ODI" {{ old('format') == 'ODI' ? 'selected' : '' }}>ODI</option>
              <option value="Test" {{ old('format') == 'Test' ? 'selected' : '' }}>Test</option>
            </select>
          </div>

          <div class="form-group">
            <label>Start Time</label>
            <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
          </div>

          <button type="submit" class="btn btn-success">Save Fixture</button>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection
