<!-- resources/views/admin/index.blade.php -->
@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="fas fa-cog me-2" style="color: var(--primary);"></i>Manage Hobbies
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.hobbies.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>New Hobby
        </a>
        <a href="{{ url('/') }}" class="btn btn-outline-primary">
            <i class="fas fa-eye me-2"></i>View Site
        </a>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-layer-group fa-2x" style="color: var(--primary);"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $hobbies->count() }}</h5>
                        <small class="text-muted">Total</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-tag fa-2x" style="color: var(--secondary);"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ $hobbies->unique('category')->count() }}</h5>
                        <small class="text-muted">Categories</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-clock fa-2x" style="color: var(--accent);"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">
                            @if($hobbies->count() > 0)
                                {{ $hobbies->first()->created_at->format('d M') }}
                            @else
                                -
                            @endif
                        </h5>
                        <small class="text-muted">Last Added</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-bolt fa-2x" style="color: #8B5CF6;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Actions</h5>
                        <a href="{{ route('admin.hobbies.create') }}" class="text-decoration-none">
                            <small style="color: var(--primary);">Add New →</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hobbies Table -->
<div class="card">
    <div class="card-body">
        @if($hobbies->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-4"></i>
            <h4 class="fw-bold mb-3">No Data Yet</h4>
            <p class="text-muted mb-4">Start by adding your first hobby</p>
            <a href="{{ route('admin.hobbies.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add First Hobby
            </a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hobbies as $hobby)
                    <tr>
                        <td class="fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: var(--light); display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-heart" style="color: var(--primary);"></i>
                                    </div>
                                </div>
                                <span class="fw-medium">{{ $hobby->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge">
                                {{ $hobby->category }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ Str::limit($hobby->description, 40) }}
                            </small>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $hobby->created_at->format('d/m/Y') }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.hobbies.edit', $hobby->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.hobbies.destroy', $hobby->id) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Delete this hobby?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<!-- Back to Home -->
<div class="text-center mt-4">
    <a href="{{ url('/') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-2"></i>Back to Home
    </a>
</div>
@endsection