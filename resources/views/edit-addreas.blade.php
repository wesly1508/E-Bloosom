@extends('layout.main2')

@section('content')
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3">Account</h3>
                        <ul>
                            <li><a href="/myaccountmitra">Dashboard</a></li>
                            <li>Edit Address</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Wishlist main wrapper start -->
<!-- resources/views/katalog-mitra.blade.php -->

    <div class="wishlist-main-wrapper mt-no-text">
        <div class="container container-default-2 custom-area">
            <div class="row">
                <div class="col-lg-12">
                    @if($partnerData)
                    <!-- Wishlist Table Area -->
                    <div class="wishlist-table table-responsive">
                        <form method="POST" action="{{ route('update.address.linktree') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h3>Edit MY Address</h3>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="address">Address</th>
                                        <th class="linktree">LinkTree</th>
                                        <th class="phone_number">Phone Number</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="address">
                                            <input type="text" name="address" value="{{ auth()->user()->address ?? '' }}" placeholder="U addreas">
                                        </td>
                                        <td class="linktree">
                                            <input type="text" name="linktree" value="{{ auth()->user()->linktree ?? '' }}" placeholder="U linktree">
                                        </td>
                                        <td class="phone_number">
                                            <input type="tel" name="phone_number" value="{{ auth()->user()->phone_number ?? '' }}" placeholder="U Phone Number">
                                        </td>
                                        <td class="pro-cart"><button type="submit" class="btn product-cart button-icon flosun-button dark-btn">Edit</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>

                        <!-- Existing Products Table -->
                        <br><br><br>
                        <br><br><br>
                        <h3>Your Addreas</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="address">Address</th>
                                    <th class="linktree">LinkTree</th>
                                    <th class="phone_number">Phone Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                @auth
                                    <td class="address">{{ auth()->user()->address ?? '' }}</td>
                                    <td class="linktree"> {{ auth()->user()->linktree ?? '' }}</td>
                                    <td class="phone_number">{{ auth()->user()->phone_number ?? '' }}</td>
                                @endauth
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p>No partner data found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <!-- Wishlist main wrapper end -->
   <br>
   <br>
   @endsection
