<!-- resources/views/admin/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Hobi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h4 class="mb-0">✏️ Edit Hobi: {{ $hobby->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.hobbies.update', $hobby->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Hobi</label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $hobby->name) }}"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="Olahraga" {{ $hobby->category == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                            <option value="Seni" {{ $hobby->category == 'Seni' ? 'selected' : '' }}>Seni</option>
                            <option value="Teknologi" {{ $hobby->category == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                            <option value="Musik" {{ $hobby->category == 'Musik' ? 'selected' : '' }}>Musik</option>
                            <option value="Game" {{ $hobby->category == 'Game' ? 'selected' : '' }}>Game</option>
                            <option value="Membaca" {{ $hobby->category == 'Membaca' ? 'selected' : '' }}>Membaca</option>
                            <option value="Lainnya" {{ $hobby->category == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" 
                                  id="description" 
                                  name="description" 
                                  rows="4"
                                  required>{{ old('description', $hobby->description) }}</textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.hobbies') }}" class="btn btn-secondary">
                            ↩️ Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            💾 Update Hobi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection