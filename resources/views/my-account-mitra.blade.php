    @extends('layout.main2')

    @section('content')
        <!-- Breadcrumb Area Start Here -->
        <div class="breadcrumbs-area position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <div class="breadcrumb-content position-relative section-content">
                            <h3 class="title-3">My Account</h3>
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li>My Account</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb Area End Here -->
        <!-- my account wrapper start -->
        <div class="my-account-wrapper mt-no-text">
            <div class="container container-default-2 custom-area">
                <div class="row">
                    <div class="col-lg-12 col-custom">
                        <!-- My Account Page Start -->
                        <div class="myaccount-page-wrapper">
                            <!-- My Account Tab Menu Start -->
                            <div class="row">

                                        <div class="alert alert-success">

                                        </div>

                                        <div class="col-lg-3 col-md-4 col-custom">
                                            <div class="myaccount-tab-menu nav" role="tablist">
                                                <a href="#dashboad" class="active" data-bs-toggle="tab"><i class="fa fa-dashboard"></i>
                                                    Dashboard</a>
                                                <a href="#address-edit" data-bs-toggle="tab"><i class="fa fa-map-marker"></i> address</a>
                                                <a href="#account-info" data-bs-toggle="tab"><i class="fa fa-user"></i> Account Details</a>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                                    @csrf
                                                    <button type="submit" style="border: none; background-color: transparent;">
                                                        <i class="fa fa-sign-out"></i> Logout
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                <!-- My Account Tab Menu End -->

                                <!-- My Account Tab Content Start -->
                                <div class="col-lg-9 col-md-8 col-custom">
                                    <div class="tab-content" id="myaccountContent">
                                        <!-- Single Tab Content Start -->
                                        <div class="tab-pane fade show active" id="dashboad" role="tabpanel">
                                            <div class="myaccount-content">
                                                <h3>Dashboard</h3>
                                                <div class="welcome">
                                                    <p>Halo, <span style="color: red; font-style: italic;">@auth {{ auth()->user()->name }} @endauth</span></p>
                                                </div>

                                                <p class="mb-0">From your account dashboard. you can easily check & view your recent orders, manage your shipping and billing addresses and edit your password and account details.</p>
                                            </div>
                                        </div>
                                        <!-- Single Tab Content End -->

                                        <!-- Single Tab Content Start -->

                                        <!-- Single Tab Content Start -->
                                        <div class="tab-pane fade" id="address-edit" role="tabpanel">
                                            <div class="myaccount-content">
                                                <h3>My Address</h3>
                                                <address>
                                                    @auth
                                                        <p>Nama: {{ auth()->user()->name }}</p>
                                                        <p>Alamat: {{ auth()->user()->address ?? '' }}</p>
                                                        <p>LinkTree: {{ auth()->user()->linktree ?? '' }}</p>
                                                        <p>Nomor Telepon: {{ auth()->user()->phone_number ?? '' }}</p>
                                                    @endauth
                                                </address>

                                                <a href="/editaddreas" class="btn flosun-button secondary-btn theme-color  rounded-0"><i class="fa fa-edit mr-2"></i>Edit Address</a>
                                            </div>
                                        </div>
                                        <!-- Single Tab Content End -->

                                        <!-- Single Tab Content Start -->
                                        <div class="tab-pane fade" id="account-info" role="tabpanel">
                                            <div class="myaccount-content">
                                                <h3>Account Details</h3>
                                                <div class="account-details-form">
                                                    <form action="{{ route('update.account') }}" method="post">
                                                        @csrf
                                                        <fieldset>
                                                            <div class="row">
                                                                <div class="col-lg-6 col-custom">
                                                                    <div class="single-input-item mb-3">
                                                                        <label for="name" class="required mb-1">Name</label>
                                                                        <input type="text" id="name" placeholder="Name" name="name" value="{{ auth()->user()->name ?? '' }}" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="single-input-item mb-3">
                                                                <label for="store_name" class="required mb-1">Store Name</label>
                                                                <input type="text" id="store_name" placeholder="Store Name" name="store_name" value="{{ auth()->user()->store_name ?? '' }}" />
                                                            </div>
                                                            <div class="single-input-item mb-3">
                                                                <label for="email" class="required mb-1">Email Address</label>
                                                                <input type="email" id="email" placeholder="Email Address" name="email" value="{{ auth()->user()->email ?? '' }}" />
                                                            </div>
                                                        </fieldset>
                                                        <div class="single-input-item single-item-button">
                                                            <button class="btn flosun-button secondary-btn theme-color  rounded-0">Update</button>
                                                        </div>
                                                    </form>
                                                    <div class="single-input-item single-item-button">
                                                        <button class="btn flosun-button secondary-btn theme-color  rounded-0"><a href="/editpassword">Change Password</a></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- Single Tab Content End -->
                                    </div>
                                </div> <!-- My Account Tab Content End -->
                            </div>
                        </div> <!-- My Account Page End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- my account wrapper end -->

        <br><br><br>
    @endsection
