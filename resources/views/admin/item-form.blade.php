@extends('layout.admin')

@section('title', $item ? 'Edit item' : 'New item')
@section('nav-items', 'active')

@section('content')
    <h1 class="page-title">{{ $item ? 'Edit "' . $item->name . '"' : 'New menu item' }}</h1>

    <div class="admin-card admin-card-narrow">
        <form method="post"
              action="{{ $item ? route('admin.items.update', $item) : route('admin.items.store') }}">
            @csrf

            <label class="field">
                <span>Name *</span>
                <input type="text" name="name" required maxlength="120"
                       value="{{ old('name', $item?->name) }}" placeholder="Margherita Classic">
            </label>

            <label class="field">
                <span>Category *</span>
                <select name="category_id" class="input" required>
                    <option value="">— choose —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                                {{ old('category_id', $item?->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->icon }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <div class="form-grid">
                <label class="field">
                    <span>Price ($) *</span>
                    <input type="number" name="price" step="0.01" min="0.01" max="9999" required
                           value="{{ old('price', $item?->price) }}" placeholder="9.99">
                </label>
                <label class="field">
                    <span>Emoji or image URL</span>
                    <input type="text" name="image" maxlength="255"
                           value="{{ old('image', $item?->image ?? '🍽️') }}" placeholder="🍕 or https://…">
                </label>
            </div>

            <label class="field">
                <span>Description</span>
                <textarea name="description" rows="3" maxlength="500"
                          placeholder="Short, tasty description…">{{ old('description', $item?->description) }}</textarea>
            </label>

            <label class="check-field">
                <input type="checkbox" name="is_available" value="1"
                       {{ old('is_available', $item ? $item->is_available : true) ? 'checked' : '' }}>
                <span>Available for ordering</span>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">{{ $item ? 'Save changes' : 'Create item' }}</button>
                <a href="{{ route('admin.items') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
@endsection
