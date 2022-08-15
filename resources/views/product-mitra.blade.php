@extends('layout.main2')

@section('content')
<!-- off-canvas menu start -->
<aside class="off-canvas-wrapper" id="mobileMenu">
    <div class="off-canvas-overlay"></div>
    <div class="off-canvas-inner-content">
        <div class="btn-close-off-canvas">
            <i class="fa fa-times"></i>
        </div>
        <div class="off-canvas-inner">
            <div class="search-box-offcanvas">
                <form>
                    <input type="text" placeholder="Search product..." />
                    <button class="search-btn"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</aside>
</header>
<!-- Header Area End Here -->
<!-- Blog Area Wrapper Start Here -->
<div class="blog-area-wrapper">
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3">Ulasan Product</h3>
                        <ul>
                            <li><a href="/katalog-mitra">Product</a></li>
                            <li style="font-family: Arial;">
                                {{ ($product->title) }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Blog Main Area Start Here -->
    <div class="blog-main-area">
        <div class="container container-default custom-area">
            <div class="row">
                <div class="col-12 col-custom widget-mt">
                    <!-- Blog Details wrapper Area Start -->
                    <div class="blog-post-details"href="{{ route('product-mitra', $product->id) }}">


                        <figure class="blog-post-thumb mb-5">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" />
                        </figure>
                        <section class="blog-post-wrapper product-summery">
                            <div class="section-content section-title" >
                                <h1 style="text-align: center; font-family: Blackadder ITC;">{{ ($product->title) }}</h1>
                                <blockquote class="blockquote mb-4">
                                    {{ ($product->description) }}
                                </blockquote>
                                <h3 style="text-align: center;"> Rp{{ ($product->price) }}</h3>
                                <ul>
                                    <li><h1 class="title-3"><a href="{{ route('edit.product', $product->id) }}" style=" color:red;">Edit Product</a></h1></li>
                                </ul>
                            </div>

                        </section>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Blog Main Area End Here -->
</div>
<!-- Blog Area Wrapper End Here -->
<br>
<br>

@endsection
