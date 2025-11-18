@extends('admins.admin_master')

@section('admin_content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Brands</h3>
            <a href="{{ route('brands.create') }}" class="btn btn-primary float-right">Add New Brand</a>
        </div>

        <div class="card-body">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table id="brandsTable" class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Brand Name</th>
                        <th style="width: 25%">Description</th>
                        <th style="width: 10%">Status</th>
                        <th style="width: 25%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $index => $brand)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $brand->name }}</td>
                            <td>{{ Str::limit($brand->description, 60, '...') }}</td>
                           
                            <td>
                                @if ($brand->status == 1)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Deactive</span>
                                @endif
                            </td>
                           <td class="text-center">

    {{-- STATUS BUTTON --}}
    @if ($brand->status == 1)
        <a href="{{ url('/brandstatus/' . $brand->id) }}" 
           class="btn btn-success btn-sm mx-1"
           title="Click to Deactivate">
            <i class="fas fa-check-circle"></i>
        </a>
    @else
        <a href="{{ url('/brandstatus/' . $brand->id) }}" 
           class="btn btn-danger btn-sm mx-1"
           title="Click to Activate">
            <i class="fas fa-times-circle"></i>
        </a>
    @endif


    {{-- VIEW --}}
    <a href="{{ route('brands.show', $brand->id) }}" 
       class="btn btn-info btn-sm mx-1" title="View">
        <i class="fas fa-eye"></i>
    </a>

    {{-- EDIT --}}
    <a href="{{ route('brands.edit', $brand->id) }}" 
       class="btn btn-warning btn-sm mx-1" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    {{-- DELETE --}}
    <form action="{{ route('brands.destroy', $brand->id) }}" 
          method="POST" class="d-inline mx-1"
          onsubmit="return confirm('Are you sure you want to delete this brand?');">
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
                            <td colspan="6" class="text-center text-muted">No brands found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
