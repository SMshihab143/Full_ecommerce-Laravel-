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
                            {{ isset($subcategory) ? 'Edit SubCategory' : 'Add SubCategory' }}
                        </h3>
                    </div>

                
                    <form 
                        action="{{ isset($subcategory) ? route('sub-categories.update', $subcategory->id) : route('sub-categories.store') }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @if (isset($subcategory))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            {{-- Category Name --}}
                            <div class="form-group">
                                <label for="name">SubCategory Name<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    class="form-control" 
                                    value="{{ old('name', $subcategory->name ?? '') }}" 
                                    required 
                                    placeholder="Enter subcategory name">
                            </div>

                    <div class="form-group">
    <label class="control-label">Select Category<span class="text-danger">*</span></label>
    <div class="control">
        <select name="cat_id" class="form-control" style="margin-left: 0;">
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('cat_id', $subcategory->cat_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>


                        
                            <div class="form-group">
                                <label for="description">SubCategory Description<span class="text-danger">*</span></label>
                                <textarea 
                                    name="description" 
                                    id="description" 
                                    class="form-control" 
                                    rows="4" 
                                    required 
                                    placeholder="Write a short description...">{{ old('description', $subcategory->description ?? '') }}</textarea>
                            </div>

                           


                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($subcategory) ? 'Update SubCategory' : 'Add SubCategory' }}
                            </button>
                            <a href="{{ route('sub-categories.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div><!-- /.card -->

            </div>
        </div>
    </div>
</section>

@endsection
