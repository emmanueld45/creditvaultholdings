    <?php
    // $current_page = $_SERVER['SCRIPT_NAME'];
    // $current_page = substr($current_page, 1);
    // $current_page = explode("/", $current_page);
    // $current_page = explode(".", $current_page[1]);
    // $current_page = $current_page[0];
    $current_page = basename($_SERVER['PHP_SELF']);
    $current_page = explode(".", $current_page);
    $current_page = $current_page[0];
    ?>
    <div class="sidebar-wrapper sidebar-theme">

        <nav id="sidebar">
            <div class="profile-info">
                <figure class="user-cover-image"></figure>
                <div class="user-info" aria-expanded="true">
                    <img src="../profile-images/<?php echo $user->getDetail($session_id, "image"); ?>" alt="avatar">
                    <h5><?php echo $user->getDetail($session_id, "firstname") . " " . $user->getDetail($session_id, "lastname"); ?></h5>
                    <p class=""><?php echo $user->getDetail($session_id, "account_type") ?></p>
                </div>
            </div>
            <div class="shadow-bottom"></div>
            <ul class="list-unstyled menu-categories" id="accordionExample">
                <li class="menu <?php if ($current_page == "index") {
                                    echo "active";
                                } ?>">
                    <a href="./" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Dashboard</span>
                        </div>


                    </a>
                </li>

                <li class="menu <?php if ($current_page == "deposit") {
                                    echo "active";
                                } ?>">
                    <a href="./deposit" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Online Deposit</span>
                        </div>


                    </a>
                </li>

                <li class="menu <?php if ($current_page == "domestic-transfer") {
                                    echo "active";
                                } ?>">
                    <a href="./domestic-transfer" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-share">
                                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
                                <polyline points="16 6 12 2 8 6"></polyline>
                                <line x1="12" y1="2" x2="12" y2="15"></line>
                            </svg>
                            <span>Domestic Transfer</span>
                        </div>


                    </a>
                </li>

                <li class="menu <?php if ($current_page == "wire-transfer") {
                                    echo "active";
                                } ?>">
                    <a href="./wire-transfer" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-wifi">
                                <path d="M5 12.55a11 11 0 0 1 14.08 0"></path>
                                <path d="M1.42 9a16 16 0 0 1 21.16 0"></path>
                                <path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>
                                <line x1="12" y1="20" x2="12.01" y2="20"></line>
                            </svg>
                            <span>Wire Transfer</span>
                        </div>


                    </a>
                </li>
                <li class="menu <?php if ($current_page == "card") {
                                    echo "active";
                                } ?>">
                    <a href="./card" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            <span>Bank Card</span>
                        </div>


                    </a>
                </li>

                <li class="menu <?php if ($current_page == "loan") {
                                    echo "active";
                                } ?>">
                    <a href="./loan" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-download">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            <span>Loan & Mortgages</span>
                        </div>


                    </a>
                </li>



                <li class="menu">
                    <a href="#starkit" data-toggle="collapse" aria-expanded="" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            <span>All Transaction Logs</span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                    </a>
                    <ul class="collapse submenu list-unstyled" id="starkit" data-parent="#accordionExample">
                        <li>
                            <a href="./deposit-transactions"> Deposit Transaction </a>
                        </li>
                        <li>
                            <a href="./credit-debit_transactions"> Credit / Debit Transaction </a>
                        </li>
                        <li>
                            <a href="./wire-transactions"> Wire Transaction </a>
                        </li>
                        <li>
                            <a href="./domestic-transactions"> Domestic Transaction </a>
                        </li>
                        <li>
                            <a href="./loan-transactions"> Loan Transaction </a>
                        </li>
                        <li>
                            <a href="./withdrawal-transactions"> All Withdrawal</a>
                        </li>

                    </ul>
                </li>



                <li class="menu <?php if ($current_page == "withdrawal") {
                                    echo "active";
                                } ?>">
                    <a href="./withdrawal" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Withdrawal</span>
                        </div>


                    </a>
                </li>

                <li class="menu <?php if ($current_page == "account-manager") {
                                    echo "active";
                                } ?>">
                    <a href="./account-manager" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Account Manager</span>
                        </div>


                    </a>
                </li>

                <li class="menu ">
                    <a href="#starter-kit" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                                </path>
                            </svg>
                            <span>Settings</span>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                    </a>
                    <ul class="collapse submenu list-unstyled" id="starter-kit" data-parent="#accordionExample">
                        <li>
                            <a href="./profile"> Profile </a>
                        </li>
                        <li>
                            <a href="./edit-profile"> Account </a>
                        </li>
                    </ul>
                </li>

            </ul>

        </nav>

    </div>



    <link rel="stylesheet" href="../assets/css/root.css?v=<?php echo uniqid(); ?>">
    <a href="https://t.me/creditvaultsupport" target="_blank">
        <img src="../assets/images/telegram.webp" class="telegram-icon" alt="telegram" />
    </a>

    <a href="https://api.whatsapp.com/send?phone=<?php echo $admin->formatWhatsappPhone($admin->getDetail($admin->admin_id, "phone")); ?>&text=" target="_blank">
        <img src="../assets/images/whatsapp1.png" class="whatsapp-icon" alt="whatsapp" />
    </a>
    <script src="../assets/js/jquery.min.js"></script>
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
   <script>
  (function(d,t) {
    var BASE_URL="https://app.chatwoot.com";
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.defer = true;
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: 'PEZRALqG8CQhCKAKnoQKEKjp',
        baseUrl: BASE_URL
      })
    }
  })(document,"script");
</script>
