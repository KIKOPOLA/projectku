@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Edit Proyek</h2>
    <form method="POST" action="{{ route('projects.update', $project->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Proyek</label>
            <input type="text" name="name" value="{{ $project->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $project->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $project->start_date }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="end_date" value="{{ $project->end_date }}" class="form-control">
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
