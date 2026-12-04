@extends('layout.admin')

@section('title', 'Menu items')
@section('nav-items', 'active')

@section('content')
    <div class="details-head">
        <h1 class="page-title">Menu items</h1>
        <a href="{{ route('admin.items.create') }}" class="btn btn-primary">+ New item</a>
    </div>

    <div class="admin-card">
        @if ($items->isEmpty())
            <p class="muted">No menu items yet. Create the first one!</p>
        @else
            <table class="table">
                <thead>
                    <tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Available</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="{{ $item->is_available ? '' : 'row-muted' }}">
                            <td><div class="food-visual food-visual-xs">{!! food_visual($item->image, 'food-emoji') !!}</div></td>
                            <td>
                                <strong>{{ $item->name }}</strong>
                                <p class="muted small clamp">{{ $item->description }}</p>
                            </td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ money($item->price) }}</td>
                            <td>{{ $item->is_available ? '✅ Yes' : '🚫 No' }}</td>
                            <td class="table-actions">
                                <a class="btn btn-ghost btn-sm" href="{{ route('admin.items.edit', $item) }}">Edit</a>
                                <form method="post" action="{{ route('admin.items.delete', $item) }}"
                                      data-confirm="Delete “{{ $item->name }}”? This cannot be undone.">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
