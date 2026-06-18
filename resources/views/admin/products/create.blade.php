@extends('admin.layouts.app')

@section('title', 'Create Product')
@section('page-title', 'New Product')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Create New Product</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
    </div>
    
    <div class="card-body">
       <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    

            <div class="form-group mb-3">
                <label for="title">Product Title</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter product name" value="{{ old('title') }}">
                @error('title')
                    <div class="invalid-feedback" style="color: red; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback" style="color: red; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="price">Price ($)</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control @error('price') is-invalid @enderror" placeholder="0.00" value="{{ old('price') }}">
                @error('price')
                    <div class="invalid-feedback" style="color: red; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="image">Product Image</label>
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                @error('image')
                    <div class="invalid-feedback" style="color: red; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                <label class="form-check-input-label" for="is_featured" style="margin-left: 5px;">
                    Show on Homepage (Featured Product)
                </label>
            </div>

            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Enter product details...">{{ old('description') }}</textarea>
            </div>

            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection