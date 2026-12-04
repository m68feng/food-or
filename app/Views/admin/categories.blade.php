@extends('layout.admin')

@section('title', 'Categories')
@section('nav-categories', 'active')

@section('content')
    <h1 class="page-title">Categories</h1>

    <div class="admin-grid">
        <div class="admin-card">
            @if (count($categories) === 0)
                <p class="muted">No categories yet.</p>
            @else
                <table class="table">
                    <thead><tr><th></th><th>Name</th><th>Slug</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category['icon'] }}</td>
                                <td><strong>{{ $category['name'] }}</strong></td>
                                <td class="muted">{{ $category['slug'] }}</td>
                                <td class="table-actions">
                                    <form method="post" action="{{ base_url('admin/categories/' . $category['id'] . '/delete') }}"
                                          data-confirm="Delete category “{{ $category['name'] }}”?">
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

        <div class="admin-card admin-card-narrow">
            <h3>Add a category</h3>
            <form method="post" action="{{ base_url('admin/categories') }}">
                {!! csrf_field() !!}
                <label class="field">
                    <span>Name *</span>
                    <input type="text" name="name" required maxlength="80" placeholder="Salads">
                </label>
                <label class="field">
                    <span>Icon (emoji)</span>
                    <input type="text" name="icon" maxlength="16" placeholder="🥗">
                </label>
                <button type="submit" class="btn btn-primary">Add category</button>
            </form>
        </div>
    </div>
@endsection
