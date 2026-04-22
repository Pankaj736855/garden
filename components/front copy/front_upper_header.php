<!-- Preloader Start -->
<div id="preloader" class="preloader">
<div class="animation-preloader text-center">
    <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" style="width: 120px;" alt="<?php echo $settings['logo_alt']; ?>">
</div>
<div class="loader">
    <div class="row">
        <div class="col-3 loader-section section-left">
            <div class="bg"></div>
        </div>
        <div class="col-3 loader-section section-left">
            <div class="bg"></div>
        </div>
        <div class="col-3 loader-section section-right">
            <div class="bg"></div>
        </div>
        <div class="col-3 loader-section section-right">
            <div class="bg"></div>
        </div>
    </div>
</div>
</div>

<!--<< Mouse Cursor Start >>-->  
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

<!-- Back To Top Start -->
<div class="scroll-up">
<svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
</svg>
</div>

<!-- Offcanvas Area Start -->
<div class="fix-area">
<div class="offcanvas__info">
    <div class="offcanvas__wrapper">
        <div class="offcanvas__content">
            <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                <div class="offcanvas__logo">
                    <a href="<?php echo base_url; ?>">
                        <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" style="width: 150px;" alt="<?php echo $settings['logo_alt']; ?>">
                    </a>
                </div>
                <div class="offcanvas__close">
                    <button type="button" id="offcanvas_close" aria-label="offcanvas close">
                    <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <p class="text d-none d-xl-block">
                This involves interactions between a business and its customers. It's about meeting customers' needs and resolving their problems. Effective customer service is crucial.
            </p>
            <div class="mobile-menu fix mb-3"></div>
            <div class="offcanvas__contact">
                <h4>Contact Info</h4>
                <ul>
                    <li class="d-flex align-items-center">
                        <div class="offcanvas__contact-icon">
                            <i class="fal fa-map-marker-alt"></i>
                        </div>
                        <div class="offcanvas__contact-text">
                            <a target="_blank" href="<?php echo $settings['map_link']; ?>" target="_blank"><?php echo $settings['address']; ?></a>
                        </div>
                    </li>
                    <?php $arrem=explode(',',unserialize($settings['emails'])); ?>
                    <?php foreach($arrem as $em){ ?>
                    <li class="d-flex align-items-center">
                        <div class="offcanvas__contact-icon mr-15">
                            <i class="fal fa-envelope"></i>
                        </div>
                        <div class="offcanvas__contact-text">
                                <a href="mailto:<?php echo $em; ?>"><?php echo $em; ?></a>
                        </div>
                    </li>
                    <?php } ?>
                    <li class="d-flex align-items-center">
                        <div class="offcanvas__contact-icon mr-15">
                            <i class="fal fa-clock"></i>
                        </div>
                        <div class="offcanvas__contact-text">
                            <a target="_blank" href="#">Mon-friday, 09am -05pm</a>
                        </div>
                    </li>
                    <?php $arrph=explode(',',unserialize($settings['mobiles'])); ?>
                    <?php foreach($arrph as $ph){ ?>
                    <li class="d-flex align-items-center">
                        <div class="offcanvas__contact-icon mr-15">
                            <i class="far fa-phone"></i>
                        </div>
                        <div class="offcanvas__contact-text">
                            <a href="tel:<?php echo $ph; ?>"><?php echo $ph; ?></a>
                        </div>
                    </li>
                    <?php } ?>
                </ul>
                <div class="header-button mt-4">
                    <a href="<?php echo base_url.'contact-us'; ?>" class="theme-btn">Contact Us <i class="far fa-arrow-right"></i></a>
                </div>
                <div class="social-icon d-flex align-items-center">
                 <?php if(!empty($settings['facebook'])){ ?>
                                    <a href="https://www.facebook.com/shivshankarpackagingltd" aria-label="Read more about Shiv Shankar Enterprises on facebook." target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <?php } ?>
                                <?php if(!empty($settings['instagram'])){ ?>
                                    <a href="https://www.instagram.com/shivshankerpackaging/" aria-label="Read more about Shiv Shankar Enterprises on instagram." target="_blank"><i class="fab fa-instagram"></i></a>
                                <?php } ?>
                <!--<?php if(!empty($settings['twitter'])){ ?>-->
                <!--    <a href="<?php echo $settings['twitter']; ?>" aria-label="Read more about Shiv Shankar Enterprises on twitter." target="_blank"><i class="fab fa-twitter"></i></a>-->
                <!--<?php } ?>-->
                <!--<?php if(!empty($settings['youtube'])){ ?>-->
                <!--    <a href="<?php echo $settings['youtube']; ?>" aria-label="Read more about Shiv Shankar Enterprises on youtube." target="_blank"><i class="fab fa-youtube"></i></a>-->
                <!--<?php } ?>-->
                <!--<?php if(!empty($settings['linkedin'])){ ?>-->
                <!--    <a href="<?php echo $settings['linkedin']; ?>" aria-label="Read more about Shiv Shankar Enterprises on linkedin." target="_blank"><i class="fab fa-linkedin-in"></i></a>-->
                <!--<?php } ?>-->
                <!--<?php if(!empty($settings['pinterest'])){ ?>-->
                <!--    <a href="<?php echo $settings['pinterest']; ?>" aria-label="Read more about Shiv Shankar Enterprises on pinterest." target="_blank"><i class="fab fa-pinterest"></i></a>-->
                <!--<?php } ?>-->
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="offcanvas__overlay"></div>

<!-- Header Area Start -->
<header class="header-section-2">
<div class="header-top-section py-1">
    <div class="container">
        <div class="header-top-wrapper">
            <ul class="contact-list">
                
                <?php $arrph=explode(',',unserialize($settings['mobiles'])); ?>
                <?php foreach($arrph as $key=>$ph){ ?>
                <?php if($key == 1){ ?>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                    </svg>
                    <a href="tel:<?php echo $ph; ?>" class="link"><span class="__cf_email__"><?php echo $ph; ?></span></a>
                </li>
                <?php } ?>
                <?php } ?>
                <?php $arrem=explode(',',unserialize($settings['emails'])); ?>
                <?php if(isset($arrem[0])){ ?>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                      <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
                    </svg>
                    <a href="mailto:<?php echo $arrem[0]; ?>" class="link"><span class="__cf_email__"><?php echo $arrem[0]; ?></span></a>
                </li>
                <?php } ?>
            </ul>
            <div class="header-top-right">
                <div class="social-icon d-flex align-items-center">
                 <?php if(!empty($settings['facebook'])){ ?>
                                    <a href="https://www.facebook.com/shivshankarpackagingltd" aria-label="Read more about Shiv Shankar Enterprises on facebook." target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <?php } ?>
                                <?php if(!empty($settings['instagram'])){ ?>
                                    <a href="https://www.instagram.com/shivshankerpackaging/" aria-label="Read more about Shiv Shankar Enterprises on instagram." target="_blank"><i class="fab fa-instagram"></i></a>
                <!--                <?php } ?>-->
                <!--<?php if(!empty($settings['twitter'])){ ?>-->
                <!--    <a href="<?php echo $settings['twitter']; ?>" aria-label="Read more about Shiv Shankar Enterprises on twitter." target="_blank"><i class="fab fa-twitter"></i></a>-->
                <!--<?php } ?>-->
                <!--<?php if(!empty($settings['youtube'])){ ?>-->
                <!--    <a href="<?php echo $settings['youtube']; ?>" aria-label="Read more about Shiv Shankar Enterprises on youtube." target="_blank"><i class="fab fa-youtube"></i></a>-->
                <!--<?php } ?>-->
                <!--<?php if(!empty($settings['linkedin'])){ ?>-->
                <!--    <a href="<?php echo $settings['linkedin']; ?>" aria-label="Read more about Shiv Shankar Enterprises on linkedin." target="_blank"><i class="fab fa-linkedin-in"></i></a>-->
                <!--<?php } ?>-->
                <!--<?php if(!empty($settings['pinterest'])){ ?>-->
                <!--    <a href="<?php echo $settings['pinterest']; ?>" aria-label="Read more about Shiv Shankar Enterprises on pinterest." target="_blank"><i class="fab fa-pinterest"></i></a>-->
                <!--<?php } ?>-->
                </div>
               
            </div>
        </div>
    </div>
</div>
<div id="header-sticky" class="header-1 style-3" style="background-image: url('<?php echo base_url.'/public/static/header-bg.png'; ?>');background-size: cover;">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="row header-main">
                <div class="col-md-3 col-lg-5 col-sm-5 mb-hide tb-hide">
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="has-dropdown active menu-thumb">
                                        <a href="<?php echo base_url; ?>">
                                        Home 
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'about-us'; ?>">About Us</a>
                                    </li>
                                    <li class="has-dropdown active">
                                        <a href="<?php echo base_url.'products'; ?>">Products</a>
                                        <ul class="submenu productul">
                                        <?php foreach($categories as $category){ ?>
                                            <li><a href="<?php echo base_url.'products/'.$category['slug']; ?>"><?php echo $category['name']; ?></a></li>
                                        <?php } ?>
                                        </ul>
                                    </li>
                                    <?php if($pages->num_rows >0){ ?>
                                    <li class="has-dropdown">
                                        <a href="#">
                                            Pages
                                        </a>
                                        <ul class="submenu">
                                            <?php foreach($pages as $page){ ?>
                                                <li><a href="<?php echo base_url.$page['slug']; ?>"><?php echo $page['name']; ?></a></li>
                                            <?php } ?>
                                        </ul>
                                    </li>
                                    <?php } ?>
                                    <!--<li>-->
                                    <!--    <a href="<?php echo base_url.'certificates'; ?>">-->
                                    <!--        Certificates-->
                                    <!--    </a>-->
                                    <!--</li>-->
                                     <li>
                                        <a href="<?php echo base_url.'infrastructure'; ?>">
                                            Infrastructure
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-lg-2 col-sm-2 col-5 d-flex justify-content-center">
                    <div class="header-left">
                        <div class="logo">
                            <a href="<?php echo base_url; ?>" class="header-logo">
                                <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" alt="<?php echo $settings['logo_alt']; ?>">
                            </a>
                            <a href="<?php echo base_url; ?>" class="header-logo-2">
                                <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" alt="<?php echo $settings['logo_alt']; ?>">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 col-lg-5 col-sm-5 col-7 d-flex align-items-center justify-content-end gap-5">
                    <div class="mean__menu-wrapper w-100 d-flex justify-content-end align-items-center gap-4">
                        <div class="main-menu mb-hide tb-hide">
                            <nav id="mobile-menu">
                                <ul>
                                    <li>
                                        <a href="<?php echo base_url.'blog'; ?>">
                                            Blog
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'contact-us'; ?>">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="header-right d-flex justify-content-end align-items-center">
                            <span style="cursor: pointer;" class="search-trigger search-icon"><i class="fal fa-search"></i></span>
                            <!--<div class="menu-cart">-->
                            <!--    <button id="openButton" class="cart-icon">-->
                            <!--        <img src="<?php echo base_url.'public/static/main-menu.png'; ?>" alt="main-menu" style="width: 34px;">-->
                            <!--    </button>-->
                            <!--</div>-->
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar__toggle">
                                    <i class="far fa-bars"></i>
                                </div>
                            </div>
                        </div>
                        <div class="mb-hide">
                            <a href="<?php echo base_url.'contact-us'; ?>" class="theme-btn wow fadeInUp mx-auto" data-wow-delay=".3s">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                      <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z"/>
                                    </svg>
                                Enquire Now</a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
</header>

<!-- Sidebar Area Here -->
<div id="targetElement" class="side_bar slideInRight side_bar_hidden">
<div class="side_bar_overlay"></div>
<div class="cartmini__widget sidebarbox">
    <div class="row">
        <div class="col-md-12">
            <div class="logo mb-5">
                <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" alt="<?php echo $settings['logo_alt']; ?>">
            </div>
            <ul>
                <li><span class="fa fa-map text-dark me-2"></span><a href="<?php echo $settings['map_link']; ?>" target="_blank"><?php echo $settings['address']; ?></a></li>
                <?php $arrph=explode(',',unserialize($settings['mobiles'])); ?>
                <?php foreach($arrph as $ph){ ?>
                <li><span class="fa fa-phone text-dark me-2"></span><a href="tel:<?php echo $ph; ?>"><?php echo $ph; ?></a></li>
                <?php } ?>
                <?php $arrem=explode(',',unserialize($settings['emails'])); ?>
                <?php foreach($arrem as $em){ ?>
                <li><span class="fa fa-envelope text-dark me-2"></span><a href="mailto:<?php echo $em; ?>"><?php echo $em; ?></a></li>
                <?php } ?>
            </ul>
            <div class="social-icon d-flex align-items-center mt-4">
            <?php if(!empty($settings['facebook'])){ ?>
                <a href="<?php echo $settings['facebook']; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <?php } ?>
            <?php if(!empty($settings['instagram'])){ ?>
                <a href="<?php echo $settings['instagram']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            <?php } ?>
            <?php if(!empty($settings['twitter'])){ ?>
                <a href="<?php echo $settings['twitter']; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
            <?php } ?>
            <?php if(!empty($settings['youtube'])){ ?>
                <a href="<?php echo $settings['youtube']; ?>" target="_blank"><i class="fab fa-youtube"></i></a>
            <?php } ?>
            <?php if(!empty($settings['linkedin'])){ ?>
                <a href="<?php echo $settings['linkedin']; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <?php } ?>
            <?php if(!empty($settings['pinterest'])){ ?>
                <a href="<?php echo $settings['pinterest']; ?>" target="_blank"><i class="fab fa-pinterest"></i></a>
            <?php } ?>
            </div>
        </div>
    </div>
    <div class="cartmini__checkout">
        <div class="cartmini__checkout-btn">
            <a href="<?php echo base_url.'contact-us'; ?>" class="theme-btn mb-2 w-100"> Contact Us</a>
        </div>
    </div>
</div>
<button id="closeButton" class="x-mark-icon"><i class="fas fa-times"></i></button>
</div>

<!-- Search Area Start -->
<div class="search-wrap">
<div class="search-inner">
    <i class="fas fa-times search-close" id="search-close"></i>
    <div class="search-cell">
        <form id="search_form">
            <div class="search-field-holder">
                <input type="search" id="search_inp" class="main-search-input" placeholder="Search..." required="">
            </div>
        </form>
    </div>
</div>
</div>