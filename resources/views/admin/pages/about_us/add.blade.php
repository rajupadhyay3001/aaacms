   @extends('admin.layout.app')
   @section('content')
   <main class="nxl-container">
       <div class="nxl-content">
           <div class="page-header">
               <div class="page-header-left d-flex align-items-center">
                   <div class="page-header-title">
                       <h5 class="m-b-10">About Us</h5>
                   </div>
                   <ul class="breadcrumb">
                       <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                       <li class="breadcrumb-item">Create</li>
                   </ul>
               </div>
               <div class="page-header-right ms-auto">
                   <div class="d-md-none d-flex align-items-center">
                       <a href="javascript:void(0)" class="page-header-right-open-toggle">
                           <i class="feather-align-right fs-20"></i>
                       </a>
                   </div>
               </div>
           </div>
           <div class="main-content">
               <div class="row">
                   <div class="col-lg-12">
                       <div class="card stretch stretch-full">
                           <hr class="mt-0">
                           <div class="card-body general-info">
                               <div class="mb-5 d-flex align-items-center justify-content-between">
                                   <h5 class="fw-bold mb-0 me-4">
                                       <span class="d-block mb-2">About Us Info :</span>
                                   </h5>
                               </div>

                               <form id="leadForm" enctype="multipart/form-data">
                                   @csrf
                                   <div class="row mb-4 align-items-center">

                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-user"></i></div>
                                               <input type="text" name="title" class="form-control" id="titleInput" placeholder="Title">
                                           </div>
                                       </div>
                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-mail"></i></div>
                                               <input type="text" name="tag1" class="form-control" id="textInput" placeholder="tag1">
                                           </div>
                                       </div>
                                   </div>
                                   <div class="row mb-4 align-items-center">

                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-link-2"></i></div>
                                               <input type="text" name="tag2" class="form-control" id="usernameInput" placeholder="tag2">
                                           </div>
                                       </div>

                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-phone"></i></div>
                                               <input type="text" name="tag3" class="form-control" id="phoneInput" placeholder="tag3">
                                           </div>
                                       </div>
                                   </div>

                                   <div class="row mb-4 align-items-center">

                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-compass"></i></div>
                                               <input type="text" name="tag4" class="form-control" id="companyInput" placeholder="tag4">
                                           </div>
                                       </div>
                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-briefcase"></i></div>
                                               <input type="file" name="image" class="form-control" id="designationInput" placeholder="Image">


                                           </div>
                                       </div>
                                   </div>




                                   <div class="row mb-4 align-items-center">

                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-map-pin"></i></div>
                                               <textarea class="form-control" name="description" id="addressInput" cols="30" rows="5" placeholder="description"></textarea>
                                           </div>
                                       </div>

                                       <div class="col-lg-6">
                                           <div class="input-group">
                                               <div class="input-group-text"><i class="feather-type"></i></div>
                                               <textarea class="form-control" id="descriptionInput" name="description2" cols="30" rows="5" placeholder="description2"></textarea>
                                           </div>
                                       </div>
                                   </div>
                                   <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">

                                       <button type="submit" class="btn btn-primary">
                                           Submit
                                       </button>
                                   </div>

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
    $('#leadForm').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this); // automatically includes file

    $.ajax({
        url: "{{ route('about-us.store') }}",
        type: "POST",
        data: formData,
        processData: false, // important for files
        contentType: false, // important for files
        success: function(response) {
            alert(response.message);
            if(response.redirect) {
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