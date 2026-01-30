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

                               <form action="" method="post" id="leadForm" enctype="multipart/form-data">
                               <div class="row mb-4 align-items-center">

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-user"></i></div>
                                           <input type="text" class="form-control" id="fullnameInput" placeholder="Name">
                                       </div>
                                   </div>
                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-mail"></i></div>
                                           <input type="text" class="form-control" id="mailInput" placeholder="Email">
                                       </div>
                                   </div>
                               </div>
                               <div class="row mb-4 align-items-center">

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-link-2"></i></div>
                                           <input type="url" class="form-control" id="usernameInput" placeholder="Username">
                                       </div>
                                   </div>

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-phone"></i></div>
                                           <input type="text" class="form-control" id="phoneInput" placeholder="Phone">
                                       </div>
                                   </div>
                               </div>

                               <div class="row mb-4 align-items-center">

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-compass"></i></div>
                                           <input type="text" class="form-control" id="companyInput" placeholder="Company">
                                       </div>
                                   </div>
                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-briefcase"></i></div>
                                           <input type="text" class="form-control" id="designationInput" placeholder="Designation">
                                       </div>
                                   </div>
                               </div>


                               <div class="row mb-4 align-items-center">

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-link"></i></div>
                                           <input type="text" class="form-control" id="websiteInput" placeholder="Website">
                                       </div>
                                   </div>
                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-dollar-sign"></i></div>
                                           <input type="text" class="form-control" id="VATInput" placeholder="VAT">
                                       </div>
                                   </div>
                               </div>

                               <div class="row mb-4 align-items-center">

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-map-pin"></i></div>
                                           <textarea class="form-control" id="addressInput" cols="30" rows="5" placeholder="Address"></textarea>
                                       </div>
                                   </div>

                                   <div class="col-lg-6">
                                       <div class="input-group">
                                           <div class="input-group-text"><i class="feather-type"></i></div>
                                           <textarea class="form-control" id="descriptionInput" cols="30" rows="5" placeholder="Description"></textarea>
                                       </div>
                                   </div>
                               </div>
                               <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">

                                   <a href="{{url('about-us/add')}}" class="btn btn-primary">

                                       <span>Submit</span>
                                   </a>
                               </div>

                               </form>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
       @include('admin.layout.footer')

   </main>
   
   @endsection