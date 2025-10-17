<script>
    (function(d, t) {
        var BASE_URL = "https://app.chatwoot.com";
        var g = d.createElement(t),
            s = d.getElementsByTagName(t)[0];
        g.src = BASE_URL + "/packs/js/sdk.js";
        g.defer = true;
        g.async = true;
        s.parentNode.insertBefore(g, s);
        g.onload = function() {
            window.chatwootSDK.run({
                websiteToken: 'PEZRALqG8CQhCKAKnoQKEKjp',
                baseUrl: BASE_URL
            })
        }
    })(document, "script");
</script>

<div class="bsnav-mobile">
    <div class="bsnav-mobile-overlay"></div>
    <div class="navbar">
        <button class="navbar-toggler toggler-spring active"><span class="navbar-toggler-icon"></span>
        </button>
    </div>
</div>
<div class="bsnav">
    <div class="collapse navbar-collapse">
        <button class="navbar-toggler toggler-spring"><span class="navbar-toggler-icon"></span>
        </button>
        <ul class="navbar-nav navbar-mobile mr-0">
            <li class="nav-item list-inline-item active"><a class="nav-link" href="./home">Home</a></li>
            <li class="nav-item list-inline-item"><a class="nav-link" href="services">Services</a></li>
            <li class="nav-item list-inline-item"><a class="nav-link" href="about-us">About</a></li>
            <li class="nav-item list-inline-item"><a class="nav-link" href="contact-us">Contact Us</a></li>
            <li class="nav-item list-inline-item"><a href="login">Login</a></li>
            <li class="nav-item list-inline-item"><a href="signup">OPEN AN ACCOUNT </a></li>
        </ul>
    </div>
</div>
<header id="header" class="fixed-top header">
    <div class="container">
        <div class="top-bar b-bottom py-2">
            <div class="row d-flex align-items-center">
                <div class="col-md-4 d-flex text-md-left text-center justify-content-center justify-content-lg-start">
                    <ul class="list-inline m-0 socail_links">
                        <li class="list-inline-item"><a href="#"><i class="mdi mdi-facebook"></i></a>
                        </li>
                        <li class="list-inline-item"><a href="#"><i class="mdi mdi-twitter"></i></a>
                        </li>
                        <li class="list-inline-item"><a href="#"><i class="mdi mdi-google-plus"></i></a>
                        </li>
                        <li class="list-inline-item"><a href="#"><i class="mdi mdi-instagram"></i></a>
                        </li>
                        <li class="list-inline-item"><a href="#"><i class="mdi mdi-pinterest"></i></a>
                        </li>
                        <li class="list-inline-item"><a href="#"><i class="mdi mdi-linkedin"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-8 d-flex text-md-right text-center justify-content-center justify-content-lg-end">
                    <ul class="list-inline mb-0 text-white">
                        <li class="list-inline-item"> <a href="mailto:<?php echo $admin->getDetail($admin->admin_id, "email") ?>"><i class="mdi mdi-email"></i><?php echo $admin->getDetail($admin->admin_id, "email") ?></a>
                        </li>
                        <!-- <li class="list-inline-item"> <a href="tel:<?php echo $admin->getDetail($admin->admin_id, "phone") ?>"><i class="mdi mdi-phone"></i> <?php echo $admin->getDetail($admin->admin_id, "phone") ?></a>
                        </li> -->
                        <!-- <li class="list-inline-item dropdown"> <a class="nav-link dropdown-toggle p-0" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-earth"></i> language</a> -->

                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="navbar-main d-flex align-items-center py-3">
            <a class="navbar-brand logo pr-3" href="./home">
                <!-- <img src="images/logo.png" alt="logo"> -->
                <img src="assets/images/logo/logo3.PNG" style="width:120px;border-radius:50%;" alt="">
            </a>
            <div class="justify-content-lg-end d-none d-lg-flex ml-auto">
                <ul class="list-unstyled nav-menu m-0 pr-lg-3 pr-2">
                    <li class="nav-item list-inline-item active"><a class="nav-link" href="./home">Home</a></li>
                    <li class="nav-item list-inline-item"><a class="nav-link" href="services">Service</a></li>
                    <li class="nav-item list-inline-item"><a class="nav-link" href="about-us">About</a></li>
                    <li class="nav-item list-inline-item"><a class="nav-link" href="contact-us">Contact Us</a></li>

                    <li class="nav-item list-inline-item"><a href="login">Login</a></li>
                    <li class="nav-item list-inline-item"><a href="signup">OPEN AN ACCOUNT </a></li>
                </ul>
            </div>
            <div class="d-flex ml-lg-0 ml-auto">
                <button class="navbar-toggler toggler-spring toggler_bg-white"><span class="navbar-toggler-icon"></span></button>

                <div class="dropdown cart-dropdown ml-4">
                    <a class="nav-link navbar-icon-link p-0 text-white" href="#" id="cart">

                        <span>ONLINE BANKING</span>


                    </a>
                    <div class="shopping-cart">


                        <ul class="list-unstyled mb-0 shopping-cart-items">
                            <li>
                                <span class="item-name">Account Login</span>
                            </li>

                        </ul>
                        <!-- <form class="contact_form" action="https://creditvaultholdings.com/process/login.php" method="POST">

                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <input type="text" class="form-control" name="username" placeholder="Enter Account Id " required="">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <input type="password" class="form-control" name="password" placeholder="Enter Password " required="">
                                    </div>
                                </div>


                                <div class="text-center"><button type="submit" name="submit" class="btn btn-primary">Login Account</button></div>
                            </form> -->



                        <div class="col-md-12 form-group">
                            <hr>
                            <div style="text-align: right">
                                <label class="form-label-outside" for="contact-email-1">Don't have an account <a href="signup"> Click here</a> to Create one</label>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</header>
<!-- Search Form -->
<div id="search">
    <span class="close">X</span>
    <form role="search" id="searchform" method="get">
        <input value="" name="q" type="search" placeholder="Type to search" />
    </form>
</div>
<!-- Search Form / END -->