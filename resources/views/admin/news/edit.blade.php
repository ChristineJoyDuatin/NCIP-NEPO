@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit News</h2>

    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5">{{ old('description', $news->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', $news->date) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="Published" {{ $news->status == 'Published' ? 'selected' : '' }}>Published</option>
                <option value="Draft" {{ $news->status == 'Draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label><br>
            @if($news->image)
                <img src="{{ asset('storage/'.$news->image) }}" alt="News Image" width="150" class="mb-2">
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
