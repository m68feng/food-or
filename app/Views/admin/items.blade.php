@extends('layout.admin')

@section('title', 'Menu items')
@section('nav-items', 'active')

@section('content')
    <div class="details-head">
        <h1 class="page-title">Menu items</h1>
        <a href="{{ base_url('admin/items/new') }}" class="btn btn-primary">+ New item</a>
    </div>

    <div class="admin-card">
        @if (count($items) === 0)
            <p class="muted">No menu items yet. Create the first one!</p>
        @else
            <table class="table">
                <thead>
                    <tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Available</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="{{ ((int)$item['is_available']) ? '' : 'row-muted' }}">
                            <td><div class="food-visual food-visual-xs">{!! food_visual($item['image'], 'food-emoji') !!}</div></td>
                            <td>
                                <strong>{{ $item['name'] }}</strong>
                                <p class="muted small clamp">{{ $item['description'] }}</p>
                            </td>
                            <td>{{ $item['category_name'] }}</td>
                            <td>{{ money($item['price']) }}</td>
                            <td>{{ ((int)$item['is_available']) ? '✅ Yes' : '🚫 No' }}</td>
                            <td class="table-actions">
                                <a class="btn btn-ghost btn-sm" href="{{ base_url('admin/items/' . $item['id'] . '/edit') }}">Edit</a>
                                <form method="post" action="{{ base_url('admin/items/' . $item['id'] . '/delete') }}"
                                      data-confirm="Delete “{{ $item['name'] }}”? This cannot be undone.">
                                    {!! csrf_field() !!}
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
