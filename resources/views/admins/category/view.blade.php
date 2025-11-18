@extends('admins.admin_master')

@section('admin_content')

<div class="container mt-4">
    <div class="card">
         <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Category Details</h3>

           
        </div>

        <div class="card-body">
            {{-- Flash (optional) --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-borderless">
                <tbody>
                    <tr>
                        <th style="width: 20%">Name : </th>
                        <td>{{ $category->name }}</td>
                    </tr>

                    <tr>
                        <th>Description : </th>
                        <td>{{ $category->description ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th>Image : </th>
                        <td>
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}"
                                     alt="{{ $category->name }}"
                                     width="300" height="200"
                                     style="object-fit: cover; border-radius:6px;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Status : </th>
                        <td>
                            @if (isset($category->status) && $category->status == 1)
                                <span class="badge badge-success">Available</span>
                            @else
                                <span class="badge badge-secondary">Unavailable</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Created At : </th>
                        <td>{{ $category->created_at ? $category->created_at->format('d M Y, h:i A') : '—' }}</td>
                    </tr>

                    <tr>
                        <th>Updated At : </th>
                        <td>{{ $category->updated_at ? $category->updated_at->format('d M Y, h:i A') : '—' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            <a href="{{ route('categories.index') }}" class="btn btn-primary float-left">← Back to List</a>
        </div>
    </div>
</div>

@endsection
