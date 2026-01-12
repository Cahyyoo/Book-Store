    <!doctype html>
    <html lang="zxx">

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>BookStore</title>
        {{-- <link rel="icon" href="img/favicon.png"> --}}
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href={{ asset("css/bootstrap.min.css") }}>
        <!-- animate CSS -->
        <link rel="stylesheet" href={{ asset("css/animate.css") }}>
        <!-- owl carousel CSS -->
        <link rel="stylesheet" href={{ asset("css/owl.carousel.min.css") }}>
        <!-- font awesome CSS -->
        <link rel="stylesheet" href={{ asset("css/all.css") }}>
        <!-- flaticon CSS -->
        <link rel="stylesheet" href={{ asset("css/flaticon.css") }}>
        <link rel="stylesheet" href={{ asset("css/themify-icons.css") }}>
        <!-- font awesome CSS -->
        <link rel="stylesheet" href={{ asset("css/magnific-popup.css") }}>
        <!-- swiper CSS -->
        <link rel="stylesheet" href={{ asset("css/slick.css") }}>
        <!-- style CSS -->
        <link rel="stylesheet" href={{ asset("css/style.css") }}>
    </head>

    <body>
        <!--::header part start::-->
        <header class="main_menu home_menu">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <a class="navbar-brand" href="/home"> BookStore </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="menu_icon"><i class="fas fa-bars"></i></span>
                            </button>

                            <div class="collapse navbar-collapse main-menu-item" id="navbarSupportedContent">
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link" href="/home">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="about.html">about</a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="blog.html" id="navbarDropdown_1"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            product
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown_1">
                                            <a class="dropdown-item" href="product_list.html"> product list</a>
                                            <a class="dropdown-item" href="single-product.html">product details</a>
                                            
                                        </div>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="blog.html" id="navbarDropdown_3"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            pages
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown_2">
                                            <a class="dropdown-item" href="login.html"> 
                                                login
                                                
                                            </a>
                                            <a class="dropdown-item" href="checkout.html">product checkout</a>
                                            <a class="dropdown-item" href="cart.html">shopping cart</a>
                                            <a class="dropdown-item" href="confirmation.html">confirmation</a>
                                            <a class="dropdown-item" href="elements.html">elements</a>
                                        </div>
                                    </li>
                                    
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="blog.html" id="navbarDropdown_2"
                                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            blog
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown_2">
                                            <a class="dropdown-item" href="blog.html"> blog</a>
                                            <a class="dropdown-item" href="single-blog.html">Single blog</a>
                                        </div>
                                    </li>
                                    
                                    <li class="nav-item">
                                        <a class="nav-link" href="contact.html">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header part end-->

        <!-- breadcrumb part start-->
        <section class="breadcrumb_part">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb_iner">
                            <h2>checkout</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb part end-->

    <!--================Checkout Area =================-->
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-5" style="margin: auto">
            <div class="order_box">
                <h2>Your Order</h2>
                <ul class="list">
                <li>
                    <a>Product
                    <span>Total</span>
                    </a>
                </li>
                <li>
                    <a>{{ $buku->judul }}
                    <span style="position: absolute; right:38%">x {{ $detpenjualan->jumlah }} </span>
                    <span class="last">Rp {{ number_format(($buku->harga_jual - $buku->harga_jual * $buku->diskon / 100), 2) }}</span>
                    </a>
                </li>
                </ul>
                <ul class="list list_2">
                <li>
                    <a>Total
                    <span>Rp {{ number_format(($buku->harga_jual - $buku->harga_jual * $buku->diskon / 100) * $detpenjualan->jumlah, 2) }}</span>
                    </a>
                </li>
                </ul>
                <a class="btn_3" href="/checkout-single-dua">Confirm Your Order</a>
            </div>
            </div>
        </div>
    </div>
    <!--================End Checkout Area =================-->

    <!--::footer_part start::-->
    <footer class="footer_part">
        <div class="footer_iner section_bg">
            <div class="container">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-8">
                        <div class="footer_menu">
                            <div class="footer_logo">
                                <a href="/home"><img src="img/logo.png" alt="#"></a>
                            </div>
                            <div class="footer_menu_item">
                                <a href="/home">Home</a>
                                <a href="about.html">About</a>
                                <a href="product_list.html">Products</a>
                                <a href="#">Pages</a>
                                <a href="blog.html">Blog</a>
                                <a href="contact.html">Contact</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="social_icon">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-google-plus-g"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <!--::footer_part end::-->

    <!-- jquery plugins here-->
    <script src="js/jquery-1.12.1.min.js"></script>
    <!-- popper js -->
    <script src="js/popper.min.js"></script>
    <!-- bootstrap js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- easing js -->
    <script src="js/jquery.magnific-popup.js"></script>
    <!-- swiper js -->
    <script src="js/swiper.min.js"></script>
    <!-- swiper js -->
    <script src="js/mixitup.min.js"></script>
    <!-- particles js -->
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <!-- slick js -->
    <script src="js/slick.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/waypoints.min.js"></script>
    <script src="js/contact.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.form.js"></script>
    <script src="js/jquery.validate.min.js"></script>
    <script src="js/mail-script.js"></script>
    <!-- custom js -->
    <script src="js/custom.js"></script>
    </body>

    </html>