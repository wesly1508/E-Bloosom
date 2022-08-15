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
                            <li><a href="/myaccountmitra">Dashboard</a> </li>
                            <li>Edit Password</li>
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
                    <!-- Wishlist Table Area -->
                    <div class="wishlist-table table-responsive">
                        <form action="{{ route('update.password') }}" method="post">
                            @csrf
                            <h3>Edit MY Address</h3>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="address">Password</th>
                                        <th class="new-pwd">New Password</th>
                                        <th class="phone_number">Re Enter Password</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="current-pwd">
                                            <input type="password" name="current_password" placeholder="Current Password">
                                        </td>
                                        <td class="new_password">
                                            <input type="password" name="new_password" placeholder="New Password">
                                        </td>
                                        <td class="confirm_password">
                                            <input type="password" name="confirm_password" placeholder="Confirm Password">
                                        </td>
                                        <td class="pro-cart"><button type="submit" class="btn product-cart button-icon flosun-button dark-btn">Edit</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Wishlist main wrapper end -->
   <br>
   <br>
   @endsection
