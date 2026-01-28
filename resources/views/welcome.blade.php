<!-- resources/views/welcome.blade.php -->
@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero -->
<div class="text-center mb-5">
    <h1 class="fw-bold mb-3" style="color: var(--primary);">
        My Hobby Collection
    </h1>
    <p class="text-muted mb-4">Discover and manage your favorite hobbies</p>
    <div class="d-flex justify-content-center gap-3">
        <a href="{{ route('admin.hobbies.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Hobby
        </a>
        <a href="{{ route('admin.hobbies') }}" class="btn btn-outline-primary">
            <i class="fas fa-th-list me-2"></i>Manage Hobbies
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-heart fa-2x" style="color: #EF4444;"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ $hobbies->count() }}</h3>
                <p class="text-muted mb-0">Total Hobbies</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-tags fa-2x" style="color: var(--primary);"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ $hobbies->unique('category')->count() }}</h3>
                <p class="text-muted mb-0">Categories</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-clock fa-2x" style="color: var(--secondary);"></i>
                </div>
                <h3 class="fw-bold mb-1">
                    @if($hobbies->count() > 0)
                        {{ $hobbies->first()->created_at->format('M Y') }}
                    @else
                        -
                    @endif
                </h3>
                <p class="text-muted mb-0">Started</p>
            </div>
        </div>
    </div>
</div>

<!-- Hobbies -->
@if($hobbies->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-inbox fa-3x text-muted mb-4"></i>
        <h4 class="fw-bold mb-3">No Hobbies Yet</h4>
        <p class="text-muted mb-4">Start by adding your first hobby!</p>
        <a href="{{ route('admin.hobbies.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add First Hobby
        </a>
    </div>
</div>
@else
<!-- Category Filter -->
<div class="mb-4">
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-sm btn-outline-primary filter-btn active" data-category="all">
            All
        </button>
        @foreach($hobbies->pluck('category')->unique() as $category)
        <button class="btn btn-sm btn-outline-secondary filter-btn" data-category="{{ Str::slug($category) }}">
            {{ $category }}
        </button>
        @endforeach
    </div>
</div>

<!-- Hobbies Grid -->
<div class="row" id="hobbies-container">
    @foreach($hobbies as $hobby)
    <div class="col-lg-4 col-md-6 mb-4 hobby-item category-{{ Str::slug($hobby->category) }}" data-category="{{ Str::slug($hobby->category) }}">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title fw-bold mb-0">{{ $hobby->name }}</h5>
                    <span class="badge category-badge">
                        {{ $hobby->category }}
                    </span>
                </div>
                
                <p class="card-text text-muted mb-4">
                    {{ Str::limit($hobby->description, 100) }}
                </p>
                
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="far fa-calendar me-1"></i>
                        {{ $hobby->created_at->diffForHumans() }}
                    </small>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.hobbies.edit', $hobby->id) }}" class="btn btn-sm btn-outline-primary">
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
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- No Results -->
<div class="text-center py-5 d-none" id="no-results">
    <i class="fas fa-search fa-3x text-muted mb-4"></i>
    <h4 class="fw-bold mb-3">No Hobbies Found</h4>
    <p class="text-muted mb-4">Try selecting a different category</p>
    <button class="btn btn-outline-primary filter-btn" data-category="all">
        Show All
    </button>
</div>

<!-- Add More -->
<div class="text-center mt-4">
    <a href="{{ route('admin.hobbies.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add More Hobbies
    </a>
</div>
@endif

@push('scripts')
<script>
    // Simple category filter
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('active', 'btn-primary');
                b.classList.add('btn-outline-secondary');
            });
            
            this.classList.remove('btn-outline-secondary');
            this.classList.add('active', 'btn-primary');
            
            // Filter cards
            const category = this.dataset.category;
            const cards = document.querySelectorAll('.hobby-item');
            let visible = 0;
            
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show/hide no results
            document.getElementById('no-results').classList.toggle('d-none', visible > 0);
        });
    });
</script>
@endpush
@endsection