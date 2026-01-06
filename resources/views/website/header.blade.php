<!-- Sticky Navbar Container -->
<div class="container-fluid ">
    <div class="row py-3 border-bottom">
        <div class="col-sm-4 col-lg-3 text-center text-sm-start">
            <div class="main-logo">
                <a href="http://127.0.0.1:8000/products">
                    <img src="{{url('frontend/images/logo.png')}}" alt="logo" class="img-fluid">
                </a>
            </div>
        </div>
        <div class="col-sm-6 offset-sm-2 offset-md-0 col-lg-5 d-none d-lg-block">
            <form id="search-form" action="{{ route('product.search') }}" method="GET">
                <div class="search-bar bg-white shadow p-2 rounded-4 d-flex align-items-center gap-2">
                    <input
                        type="text"
                        name="query"
                        class="form-control border-0 bg-transparent ps-3"
                        placeholder="  Search for products"
                        value="{{ request('query') }}"
                        style="box-shadow: none; font-size: 0.95rem;" />
                    <button type="submit" class="btn btn-dark rounded-3 d-flex align-items-center px-3 py-2">
                        <span class="ms-1 ">Search</span>
                    </button>
                </div>
            </form>
        </div>
        <div class="col-sm-8 col-lg-4 d-flex justify-content-center justify-content-sm-end align-items-center gap-4 mt-4 mt-sm-0">
            <ul class="d-flex list-unstyled align-items-center m-0 gap-3">
                <div class="cart d-none d-lg-block dropdown text-end">
                    <button class="border-0 bg-transparent d-flex flex-column align-items-center lh-1"
                        type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart">
                        <a href="#" id="cartIcon" class="position-relative me-3">
                            <i class="fa fa-shopping-cart fa-lg"></i>
                            <span id="cart-count" class="position-absolute top-1 start-100 text-dark translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
                        </a>
                        <span class="cart-total fs-5 fw-bold"></span>
                    </button>
                </div>
                <li class="nav-item">
                    <a href="{{ route('web.login.form') }}" class="nav-link">Login</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('web.register.form') }}" class="nav-link">Register</a>
                </li>
                <li class="d-lg-none"></li>
                <li class="d-lg-none">
                    <a href="#" class="rounded-circle bg-light p-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart">
                        <svg width="24" height="24" viewBox="0 0 24 24">
                            <use xlink:href="#cart"></use>
                        </svg>
                    </a>
                </li>
                <li class="d-lg-none">
                    <a href="#" class="rounded-circle bg-light p-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch" aria-controls="offcanvasSearch">
                        <svg width="24" height="24" viewBox="0 0 24 24">
                            <use xlink:href="#search"></use>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>

    </div>
    <div class="row py-3 sticky-top bg-white z-3">
        <div class="d-flex justify-content-center justify-content-sm-between align-items-center">
            <nav class="main-menu d-flex navbar navbar-expand-lg">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                    aria-controls="offcanvasNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header justify-content-center">
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end menu-list list-unstyled d-flex gap-md-3 mb-0">
                            <li class="nav-item active">
                                <a href="{{ route('products.category', 'moto') }}" class="nav-link">Moto</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a href="{{ route('products.category', 'food') }}" class="nav-link">Food</a>
                            </li>
                            <li class="nav-item"><a href="{{ route('products.category', 'fruite') }}" class="nav-link">Fruite</a></li>
                            <li class="nav-item">
                                <a href="{{ route('products.category', 'fashion') }}" class="nav-link">Fashion</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" role="button" id="pages" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>
                                <ul class="dropdown-menu" aria-labelledby="pages">
                                    <li><a href="#About Us" class="dropdown-item">About Us</a></li>
                                    <li><a href="#Service" class="dropdown-item">Service</a></li>
                                    <li><a href="#Contact Us" class="dropdown-item">Contact Us</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>