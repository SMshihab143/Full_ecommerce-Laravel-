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
                            {{ isset($category) ? 'Edit Category' : 'Add Category' }}
                        </h3>
                    </div>

                
                    <form 
                        action="{{ isset($category) ? route('categories.update', $category->id) : route('categories.store') }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @if (isset($category))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            {{-- Category Name --}}
                            <div class="form-group">
                                <label for="name">Category Name<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    class="form-control" 
                                    value="{{ old('name', $category->name ?? '') }}" 
                                    required 
                                    placeholder="Enter category name">
                            </div>

                            {{-- Category Description --}}
                            <div class="form-group">
                                <label for="description">Category Description<span class="text-danger">*</span></label>
                                <textarea 
                                    name="description" 
                                    id="description" 
                                    class="form-control" 
                                    rows="4" 
                                    required 
                                    placeholder="Write a short description...">{{ old('description', $category->description ?? '') }}</textarea>
                            </div>

                            {{-- Image Upload --}}
                            <div class="form-group">
                                <label for="image">Category Image</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input 
                                            type="file" 
                                            name="image" 
                                            class="custom-file-input" 
                                            id="image">
                                        <label class="custom-file-label" for="image">Choose file</label>
                                    </div>
                                </div>

                                {{-- Show existing image when editing --}}
                                @if (isset($category) && $category->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $category->image) }}" 
                                             alt="Category Image" 
                                             width="100" height="100" 
                                             style="object-fit: cover;">
                                    </div>
                                @endif
                                <small class="form-text text-muted">Optional. JPG/PNG recommended.</small>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($category) ? 'Update Category' : 'Add Category' }}
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div><!-- /.card -->

            </div>
        </div>
    </div>
</section>

@endsection
