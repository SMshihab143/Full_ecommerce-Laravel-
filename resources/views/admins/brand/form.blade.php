@extends('admins.admin_master')

@section('admin_content')

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center mt-5">
            <div class="col-md-8">

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            {{ isset($brands) ? 'Edit Brand' : 'Add Brand' }}
                        </h3>
                    </div>

                
                    <form 
                        action="{{ isset($brands) ? route('brands.update', $brands->id) : route('brands.store') }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @if (isset($brands))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            {{-- Category Name --}}
                            <div class="form-group">
                                <label for="name">Brand Name<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    class="form-control" 
                                    value="{{ old('name', $brands->name ?? '') }}" 
                                    required 
                                    placeholder="Enter brand name">
                            </div>

                            {{-- Category Description --}}
                            <div class="form-group">
                                <label for="description">Brand Description<span class="text-danger">*</span></label>
                                <textarea 
                                    name="description" 
                                    id="description" 
                                    class="form-control" 
                                    rows="4" 
                                    required 
                                    placeholder="Write a short description...">{{ old('description', $brands->description ?? '') }}</textarea>
                            </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($brands) ? 'Update Brand' : 'Add Brand' }}
                            </button>
                            <a href="{{ route('brands.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div><!-- /.card -->

            </div>
        </div>
    </div>
</section>

@endsection
