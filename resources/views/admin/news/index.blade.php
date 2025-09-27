@extends('layouts.admin')

@section('title', 'News Management')

@section('content')
<div class="container">
    <h2 class="mb-4">News Management</h2>

    <a href="{{ route('admin.news.create') }}" class="btn btn-primary mb-3">+ Add New</a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Image</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($news as $item)
            <tr>
                <td>{{ $item->title }}</td>
                <td>
                    @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" width="100" class="img-thumbnail">
                    @endif
                </td>
                <td>{{ Str::limit($item->description, 50) }}</td>
                <td>{{ $item->date }}</td>
                <td>
                    <span class="badge bg-{{ $item->status == 'Published' ? 'success' : 'secondary' }}">
                        {{ $item->status }}
                    </span>
                </td>
               <td>
                    <a href="{{ route('admin.news.edit', $item->id) }}" class="btn btn-sm btn-success">Edit</a>
                
                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this news?')">
                            Delete
                        </button>
                    </form>
                </td>
                
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No news found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $news->links() }}
    </div>
</div>
@endsection
