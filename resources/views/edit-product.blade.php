@extends('layout.main2')

@section('content')
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3">MY product</h3>
                        <ul>
                            <li><a href="/katalog-mitra">Katalog</a></li>
                            <li>Update</li>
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
                        <form action="{{ route('update.product', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h3>Edit Product</h3>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="pro-thumbnail">Image</th>
                                        <th class="pro-title">Product</th>
                                        <th class="pro-deskripsi">Deskripsi</th>
                                        <th class="pro-price">Price</th>
                                        <th class="pro-edit">Update</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="pro-thumbnail">
                                            <input type="file" name="product_image" accept="image/*">
                                        </td>
                                        <td class="pro-title">
                                            <input type="text" name="product_title" value="{{ $product->title }}" placeholder="Product Title">
                                        </td>
                                        <td class="pro-deskripsi">
                                            <input type="text" name="product_description" value="{{ $product->description }}" placeholder="Product Description">
                                        </td>
                                        <td class="pro-price">
                                            <input type="number" name="product_price" value="{{ $product->price }}" placeholder="Price Product">
                                        </td>
                                        <td class="pro-edit"><button type="submit" class="btn product-cart button-icon flosun-button dark-btn">Update</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>

                        <!-- Existing Products Table -->
                        <br><br><br>
                        <br><br><br>
                        <h3>EXISTING PRODUCTS</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="pro-thumbnail">Image</th>
                                    <th class="pro-title">Product</th>
                                    <th class="pro-deskripsi">Deskripsi</th>
                                    <th class="pro-price">Price</th>
                                    <th class="pro-remove">Remove</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td class="pro-thumbnail"><img src="/storage/{{ $product->image}}" alt="Product Image" class="img-fluid"></td>
                                    <td class="pro-title">{{ $product->title }}</td>
                                    <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $product->description }}</td>
                                    <td class="pro-price">Rp {{ $product->price }}</td>
                                    <td class="pro-remove">
                                        <form action="{{ route('delete.product', $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"  style="color: red !important">Delete</button>
                                        </form>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist main wrapper end -->
   <br>
   <br>
   @endsection
