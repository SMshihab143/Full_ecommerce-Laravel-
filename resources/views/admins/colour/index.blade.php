@extends('admins.admin_master')

@section('admin_content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Colours</h3>
            <a href="{{ route('colours.create') }}" class="btn btn-primary float-right">Add Colour</a>
        </div>

        <div class="card-body">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table id="unitsTable" class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Colours</th>
                        <th style="width: 10%">Status</th>
                        <th style="width: 25%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($colours as $index => $colour)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $colour->colour }}</td>
                            <td>
                                @if ($colour->status == 1)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Deactive</span>
                                @endif
                            </td>
                           <td class="text-center">

    {{-- STATUS BUTTON --}}
    @if ($colour->status == 1)
        <a href="{{ url('/colourstatus/' . $colour->id) }}" 
           class="btn btn-success btn-sm mx-1"
           title="Click to Deactivate">
            <i class="fas fa-check-circle"></i>
        </a>
    @else
        <a href="{{ url('/colourstatus/' . $colour->id) }}" 
           class="btn btn-danger btn-sm mx-1"
           title="Click to Activate">
            <i class="fas fa-times-circle"></i>
        </a>
    @endif

    {{-- EDIT --}}
    <a href="{{ route('colours.edit', $colour->id) }}" 
       class="btn btn-warning btn-sm mx-1" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    {{-- DELETE --}}
    <form action="{{ route('colours.destroy', $colour->id) }}" 
          method="POST" class="d-inline mx-1"
          onsubmit="return confirm('Are you sure you want to delete this colours?');">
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
                            <td colspan="6" class="text-center text-muted">No colours found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
