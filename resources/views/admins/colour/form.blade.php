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
                            {{ isset($colours) ? 'Edit colours' : 'Add colours' }}
                        </h3>
                    </div>

                
                    <form 
                        action="{{ isset($colours) ? route('colours.update', $colours->id) : route('colours.store') }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @if (isset($colours))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            {{-- Unit Name --}}
                            <div class="form-group">
                                <label for="name">colours<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    name="colour" 
                                    id="input" 
                                    data-role="tagsinput"
                                    class="form-control" 
                                    value="{{ old('name', $colours->name ?? '') }}" 
                                    required 
                                    placeholder="Enter colours">
                            </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($colours) ? 'Update colours' : 'Add colours' }}
                            </button>
                            <a href="{{ route('colours.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div><!-- /.card -->

            </div>
        </div>
    </div>
</section>

@endsection
