@extends('admins.admin_master')

@section('admin_content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Product Categories</h3>
            <a href="{{ route('categories.create') }}" class="btn btn-primary float-right">Add New Category</a>
        </div>

        <div class="card-body">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table id="categoriesTable" class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Category Name</th>
                        <th style="width: 25%">Description</th>
                        <th style="width: 15%">Image</th>
                        <th style="width: 10%">Status</th>
                        <th style="width: 25%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ Str::limit($category->description, 60, '...') }}</td>
                            <td>
                                @if ($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                         alt="Category Image" width="80" height="60" style="object-fit: cover;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                @if ($category->status == 1)
                                    <span class="badge badge-success">Available</span>
                                @else
                                    <span class="badge badge-secondary">Unavailable</span>
                                @endif
                            </td>
                            <td>
                                
    {{-- STATUS BUTTON --}}
    @if ($category->status == 1)
        <a href="{{ url('/categorystatus/' . $category->id) }}" 
           class="btn btn-success btn-sm mx-1"
           title="Click to Deactivate">
            <i class="fas fa-check-circle"></i>
        </a>
    @else
        <a href="{{ url('/categorystatus/' . $category->id) }}" 
           class="btn btn-danger btn-sm mx-1"
           title="Click to Activate">
            <i class="fas fa-times-circle"></i>
        </a>
    @endif

 {{-- VIEW --}}
    <a href="{{ route('categories.show', $category->id) }}" 
       class="btn btn-info btn-sm mx-1" title="View">
        <i class="fas fa-eye"></i>
    </a>

    {{-- EDIT --}}
    <a href="{{ route('categories.edit', $category->id) }}" 
       class="btn btn-warning btn-sm mx-1" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    {{-- DELETE --}}
    <form action="{{ route('categories.destroy', $category->id) }}" 
          method="POST" class="d-inline mx-1"
          onsubmit="return confirm('Are you sure you want to delete this category?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
            <i class="fas fa-trash"></i>
        </button>
    </form>

</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
