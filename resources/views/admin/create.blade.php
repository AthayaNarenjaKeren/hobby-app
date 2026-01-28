<!-- resources/views/admin/create.blade.php -->
@extends('layouts.app')

@section('title', isset($hobby) ? 'Edit Hobby' : 'Add New Hobby')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">
                    @if(isset($hobby))
                        <i class="fas fa-edit me-2" style="color: var(--accent);"></i>Edit Hobby
                    @else
                        <i class="fas fa-plus-circle me-2" style="color: var(--primary);"></i>Add New Hobby
                    @endif
                </h3>
                
                <form action="{{ isset($hobby) ? route('admin.hobbies.update', $hobby->id) : route('admin.hobbies.store') }}" 
                      method="POST">
                    @csrf
                    @if(isset($hobby))
                        @method('PUT')
                    @endif
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Hobby Name</label>
                        <input type="text" 
                               class="form-control" 
                               name="name" 
                               value="{{ old('name', $hobby->name ?? '') }}"
                               placeholder="e.g., Programming, Photography"
                               required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Category</label>
                        <select class="form-select" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Olahraga" {{ (old('category', $hobby->category ?? '') == 'Olahraga') ? 'selected' : '' }}>⚽ Olahraga</option>
                            <option value="Seni" {{ (old('category', $hobby->category ?? '') == 'Seni') ? 'selected' : '' }}>🎨 Seni</option>
                            <option value="Teknologi" {{ (old('category', $hobby->category ?? '') == 'Teknologi') ? 'selected' : '' }}>💻 Teknologi</option>
                            <option value="Musik" {{ (old('category', $hobby->category ?? '') == 'Musik') ? 'selected' : '' }}>🎵 Musik</option>
                            <option value="Game" {{ (old('category', $hobby->category ?? '') == 'Game') ? 'selected' : '' }}>🎮 Game</option>
                            <option value="Membaca" {{ (old('category', $hobby->category ?? '') == 'Membaca') ? 'selected' : '' }}>📚 Membaca</option>
                            <option value="Lainnya" {{ (old('category', $hobby->category ?? '') == 'Lainnya') ? 'selected' : '' }}>✨ Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium">Description</label>
                        <textarea class="form-control" 
                                  name="description" 
                                  rows="4"
                                  placeholder="Tell us about this hobby..."
                                  required>{{ old('description', $hobby->description ?? '') }}</textarea>
                        <div class="form-text">Describe what you like about this hobby</div>
                    </div>
                    
                    <div class="d-flex justify-content-between pt-3 border-top">
                        <a href="{{ route('admin.hobbies') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            @if(isset($hobby))
                                <i class="fas fa-save me-2"></i>Update
                            @else
                                <i class="fas fa-plus me-2"></i>Add Hobby
                            @endif
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Tips -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-lightbulb me-2" style="color: var(--accent);"></i>Quick Tips
                </h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check-circle me-2" style="color: var(--secondary);"></i>
                        Keep descriptions concise and clear
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle me-2" style="color: var(--secondary);"></i>
                        Choose the most relevant category
                    </li>
                    <li>
                        <i class="fas fa-check-circle me-2" style="color: var(--secondary);"></i>
                        Use specific hobby names
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection