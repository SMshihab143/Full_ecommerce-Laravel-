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
                            {{ isset($units) ? 'Edit Unit' : 'Add Unit' }}
                        </h3>
                    </div>

                
                    <form 
                        action="{{ isset($units) ? route('units.update', $units->id) : route('units.store') }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @if (isset($units))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            {{-- Unit Name --}}
                            <div class="form-group">
                                <label for="name">Unit Name<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    class="form-control" 
                                    value="{{ old('name', $units->name ?? '') }}" 
                                    required 
                                    placeholder="Enter brand name">
                            </div>

                            {{-- units Description --}}
                            <div class="form-group">
                                <label for="description">Unit Description<span class="text-danger">*</span></label>
                                <textarea 
                                    name="description" 
                                    id="description" 
                                    class="form-control" 
                                    rows="4" 
                                    required 
                                    placeholder="Write a short description...">{{ old('description', $units->description ?? '') }}</textarea>
                            </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($units) ? 'Update Unit' : 'Add Unit' }}
                            </button>
                            <a href="{{ route('units.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div><!-- /.card -->

            </div>
        </div>
    </div>
</section>

@endsection
