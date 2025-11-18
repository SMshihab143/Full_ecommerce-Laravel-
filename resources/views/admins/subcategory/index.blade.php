@extends('admins.admin_master')

@section('admin_content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Sub-Categories</h3>
            <a href="{{ route('sub-categories.create') }}" class="btn btn-primary float-right">Add New SubCategory</a>
        </div>

        <div class="card-body">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table id="sub_categoriesTable" class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Sub-Category Name</th>
                        <th style="width: 15%">Category Name</th>
                        <th style="width: 25%">Description</th>
                        <th style="width: 10%">Status</th>
                        <th style="width: 30%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subcategories as $index => $subcategory)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $subcategory->name }}</td>
                            <td>{{ $subcategory->category->name ?? 'N/A' }}</td>

                            <td>{{ Str::limit($subcategory->description, 60, '...') }}</td>
                            <td>
                                @if ($subcategory->status == 1)
                                    <span class="badge badge-success">Available</span>
                                @else
                                    <span class="badge badge-secondary">Unavailable</span>
                                @endif
                            </td>
                            <td>
                                
    {{-- STATUS BUTTON --}}
    @if ($subcategory->status == 1)
        <a href="{{ url('/subcategorystatus/' . $subcategory->id) }}" 
           class="btn btn-success btn-sm mx-1"
           title="Click to Deactivate">
            <i class="fas fa-check-circle"></i>
        </a>
    @else
        <a href="{{ url('/subcategorystatus/' . $subcategory->id) }}" 
           class="btn btn-danger btn-sm mx-1"
           title="Click to Activate">
            <i class="fas fa-times-circle"></i>
        </a>
    @endif

                             {{-- VIEW --}}
    <a href="{{ route('sub-categories.show', $subcategory->id) }}" 
       class="btn btn-info btn-sm mx-1" title="View">
        <i class="fas fa-eye"></i>
    </a>

    {{-- EDIT --}}
    <a href="{{ route('sub-categories.edit', $subcategory->id) }}" 
       class="btn btn-warning btn-sm mx-1" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    {{-- DELETE --}}
    <form action="{{ route('sub-categories.destroy', $subcategory->id) }}" 
          method="POST" class="d-inline mx-1"
          onsubmit="return confirm('Are you sure you want to delete this subcategory?');">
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
                            <td colspan="6" class="text-center text-muted">No Subcategories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
