@extends('admin.layout.app')
@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">{{ isset($aboutUs) ? 'Edit About Us' : 'Add About Us' }}</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">{{ isset($aboutUs) ? 'Edit' : 'Create' }}</li>
                </ul>
            </div>
        </div>

        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body general-info">
                            <form id="leadForm" enctype="multipart/form-data">
                                @csrf
                                @if(isset($aboutUs))
                                    <input type="hidden" name="id" value="{{ $aboutUs->id }}">
                                @endif

                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <input type="text" name="title" class="form-control" placeholder="Title" value="{{ $aboutUs->title ?? '' }}">
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="text" name="tag1" class="form-control" placeholder="Tag1" value="{{ $aboutUs->tag1 ?? '' }}">
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <input type="text" name="tag2" class="form-control" placeholder="Tag2" value="{{ $aboutUs->tag2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="text" name="tag3" class="form-control" placeholder="Tag3" value="{{ $aboutUs->tag3 ?? '' }}">
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <input type="text" name="tag4" class="form-control" placeholder="Tag4" value="{{ $aboutUs->tag4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="file" name="image" class="form-control">
                                        @if(isset($aboutUs) && $aboutUs->image)
                                            <img src="{{ asset('uploads/about_us/'.$aboutUs->image) }}" width="100" class="mt-2">
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <textarea name="description" class="form-control" placeholder="Description" cols="30" rows="5">{{ $aboutUs->description ?? '' }}</textarea>
                                    </div>
                                    <div class="col-lg-6">
                                        <textarea name="description2" class="form-control" placeholder="Description2" cols="30" rows="5">{{ $aboutUs->description2 ?? '' }}</textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    {{ isset($aboutUs) ? 'Update' : 'Submit' }}
                                </button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>
@endsection

@push('scripts')
<script>
$(document).on('submit', '#leadForm', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "{{ isset($aboutUs) ? route('about-us.store', $aboutUs->id) : route('about-us.store') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            alert(response.message); // show message first
            if (response.redirect) {
                // redirect to URL provided by controller
                window.location.href = response.redirect;
            }
        },
        error: function(xhr) {
            if(xhr.status === 422){
                let errors = xhr.responseJSON.errors;
                let msg = '';
                $.each(errors, function(key, value){
                    msg += value[0] + '\n';
                });
                alert(msg);
            } else {
                console.log(xhr.responseText);
                alert('Something went wrong');
            }
        }
    });
});

</script>
@endpush
