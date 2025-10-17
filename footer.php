    <div class="contact-info">
        <div class="bg-primary container position-relative">
            <div class="row">
                <div class="col-md-6 mb-30">
                    <div class="media">
                        <div class="d-flex mr-3">
                            <i class="mdi mdi-home" style="background:royalblue;"></i>
                        </div>
                        <div class="media-body">
                            <h5 class="mt-0 f-e-gilory">Head Office</h5>
                            14 Bargate Dr, Wolverhampton West Midlands, WV6 0QW, United Kingdom
                        </div>
                    </div>
                </div>
                <!--/.col-->
                <!-- <div class="col-md-4 mb-30">
                    <div class="media">
                        <div class="d-flex mr-3">
                            <i class="mdi mdi-phone-in-talk" style="background:royalblue;"></i>
                        </div>
                        <div class="media-body">
                            <h5 class="mt-0 f-e-gilory">Call Us</h5>
                            <?php echo $admin->getDetail($admin->admin_id, "phone") ?>
                        </div>
                    </div>
                </div> -->
                <!--/.col-->
                <div class="col-md-6 mb-30">
                    <div class="media">
                        <div class="d-flex mr-3">
                            <i class="mdi mdi-email" style="background:royalblue;"></i>
                        </div>
                        <div class="media-body">
                            <h5 class="mt-0 f-e-gilory">Mail Us</h5>
                            <?php echo $admin->getDetail($admin->admin_id, "email") ?>
                        </div>
                    </div>
                </div>
                <!--/.col-->
            </div>
        </div>
    </div>
    <!--End Map-->
    <div class="section footer py-100-70 pb-0 position-relative bg-img" style="background-image: url(images/footer-bg-01.jpg);">
        <div class="bg_overlay bg-dark"></div>
        <div class="container">
            <div class="row pt-4">
                <div class="col-lg-4 col-md-6 mb-30">
                    <a href="./home" class="logo-footer">
                        <img src="assets/images/logo/logo3.PNG" class="img-fluid" style="width:120px;border-radius:50%;" alt="logo">
                    </a>
                    <div class="footer_address">
                        <address class="add info d-flex">
                            <i class="mdi mdi-map-marker"></i>
                            <span class="text">
                                14 Bargate Dr, Wolverhampton West Midlands, WV6 0QW, United Kingdom
                            </span>
                        </address>
                        <!-- <div class="phone info d-flex">
                            <i class="mdi mdi-phone-in-talk"></i> <span class="text">Phone: <a href="#">
                                    <?php echo $admin->getDetail($admin->admin_id, "phone") ?></a></span>
                        </div> -->
                        <div class="email info d-flex">
                            <i class="mdi mdi-email"></i> <span class="text">Email: <a href="#">
                                    <?php echo $admin->getDetail($admin->admin_id, "email") ?></a></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="list_post">
                        <div class="item">
                            <div class="date">
                                We have a very clear vision – to be the best bank for customers. Our support of businesses continues to be recognised by many of the leading publications within the financial services industry.
                            </div>
                        </div>
                        <div class="item">
                            <div class="date">We have created a corporate culture founded upon strong organisational values and performance-driven operating standards.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-30">
                    <h3>Our Services</h3>
                    <ul class="list-unstyled f_services_list">
                        <li><a href="about-us">Loans </a></li>
                        <li><a href="about-us">Personal Banking </a></li>
                        <li><a href="about-us">Money Transfers</a></li>
                        <li><a href="about-us">Investment</a></li>
                        <li><a href="about-us">Strategic Advisory & Research</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom py-4 mt-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-md-left text-center">
                        <p class="m-0 copyright_text">Copyright 2008 - 2022 CreditVaultHoldings. All Rights Reserved</p>
                    </div>
                    <div class="col-md-6 text-md-right text-center pt-4 pt-md-0">
                        <ul class="list-inline m-0 social_links">
                            <li class="list-inline-item"><a href="#"><i class="mdi mdi-facebook"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="mdi mdi-twitter"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="mdi mdi-google-plus"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="mdi mdi-instagram"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="mdi mdi-pinterest"></i></a></li>
                            <li class="list-inline-item"><a href="#"><i class="mdi mdi-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <link rel="stylesheet" href="assets/css/root.css?v=<?php echo uniqid(); ?>">
    <a href="https://t.me/creditvaultsupport" target="_blank">
        <img src="assets/images/telegram.webp" class="telegram-icon" alt="telegram" />
    </a>

    <a href="https://api.whatsapp.com/send?phone=<?php echo $admin->formatWhatsappPhone($admin->getDetail($admin->admin_id, "phone")); ?>&text=" target="_blank">
        <img src="assets/images/whatsapp1.png" class="whatsapp-icon" alt="whatsapp" />
    </a>
    <script src="assets/js/jquery.min.js"></script>
    <button class="google-translate-btn">Change Language</button>
    <div class="google-translate-container close">
        <button class="close-btn google-translate-close-btn">X</button>
        <div id="google_translate_element"></div>
    </div>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en'
            }, 'google_translate_element');
        }
    </script>

    <script>
        $(".google-translate-btn").click(function() {
            console.log("clicked")
            $(".google-translate-container").show()
        })

        $(".google-translate-close-btn").click(function() {
            $(".google-translate-container").hide()
        })
    </script>