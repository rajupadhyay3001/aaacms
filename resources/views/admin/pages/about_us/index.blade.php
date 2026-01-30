    @extends('admin.layout.app')

    @section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">About Us</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">About Us</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Back</span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">

                            <a href="{{url('about-us/add')}}" class="btn btn-primary">
                                <i class="feather-plus me-2"></i>
                                <span>Create</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- [ page-header ] end -->
            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card stretch stretch-full">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="leadList">
                                        <thead>
                                            <tr>

                                                <th>Title</th>
                                                <th>Tag1</th>
                                                <th>Tag1</th>
                                                <th>Tag1</th>
                                                <th>Tag1</th>
                                                <th>Image</th>
                                                <th>Description1</th>
                                                <th>Description2</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($about as $key => $value)
                                            <tr class="single-item">

                                                <td>
                                                    <a href="leads-view.html" class="hstack gap-3">
                                                        <div class="avatar-image avatar-md">
                                                            <img src="{{asset('uploads/about_us/'.$value->image)}}" data-demo-src="assets/images/avatar/1.png" alt="" class="img-fluid">
                                                        </div>
                                                        <div>
                                                            <span class="text-truncate-1-line">{{$value->title}}</span>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td><a href="apps-mail.html">{{$value->tag1}}</a></td>
                                                <td>
                                                    <div class="hstack gap-2">
                                                        <div class="avatar-text avatar-sm">
                                                            <i class="feather-facebook"></i>
                                                        </div>
                                                        <a href="javascript:void(0);">{{$value->tag2}}</a>
                                                    </div>
                                                </td>
                                                <td><a href="tel:">{{$value->tag3}}</a></td>
                                                <td>{{$value->tag4}}</td>
                                                <td>{{$value->tag5}}</td>
                                                <td>{{$value->description1}}</td>
                                                <td>{{$value->description2}}</td>


                                                
                                                <td>
                                                    <div class="hstack gap-2 justify-content-end">
                                                        <a href="{{url('about-us/edit/'.$value->id)}}" class="avatar-text avatar-md">
                                                            <i class="feather feather-eye"></i>
                                                        </a>
                                                       
                                                    </div>
                                                </td>
                                            </tr>

                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
        @include('admin.layout.footer')
    </main>

    @endsection