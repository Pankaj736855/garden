<!-- Footer Section Start -->
        <footer class="main-footer main-footer--three">
            <div class="main-footer__bg" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/backgrounds/footer-bg2-1.jpg);"></div><!-- /.main-footer__bg -->
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/footer-shape3-1.png" alt="" class="main-footer__shape-one">
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/footer-shape3-2.png" alt="" class="main-footer__shape-two">
            <div class="main-footer__top">
                <div class="container">
                    <div class="row">
                        <div class="footer-widget__col footer-widget__col__col1">
                            <div class="footer-widget footer-widget--about">
                                <a href="<?php echo base_url; ?>">
                                        <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo2']; ?>" alt="logo-img" style="width: 200px; height: auto;">
                                    </a>
                                <p class="footer-widget__experience-text mt-3"> 
                                    <?php echo $settings['footer_tag_line']; ?></p>                               
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-md-6 -->
                        <div class="footer-widget__col  footer-widget__col__col2">
                            <div class="footer-widget footer-widget--links">
                                <h6 class="footer-widget__title">Links</h6>
                                <ul class="list-unstyled footer-widget__links">
                                   <li>
                                        <a href="<?php echo base_url; ?>" style="font-size: 16px;">
                                            Home
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'about-us'; ?>" style=" font-size: 16px;">
                                            About Us
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'products'; ?>" style=" font-size: 16px;">
                                            Products
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'certificates'; ?>" style="font-size: 16px;">
                                            Certificates
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'#'; ?>" style=" font-size: 16px;">
                                            Blog
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url.'contact-us'; ?>" style=" font-size: 16px;">
                                            Contact Us
                                        </a>
                                    </li>
                                </ul><!-- /.list-unstyled footer-widget__links -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-md-6 -->
                        <div class="footer-widget__col  footer-widget__col__col4">
                            <div class="footer-widget footer-widget--blog">
                                <h5 class="footer-widget__title">Categories</h5><!-- /.footer-widget__title -->
                                <div class="footer-widget__post-wrap">
                                    <div class="footer-widget__post-col">                                       
                                         <ul class="list-items">
                                    <?php foreach($categories as $category){ ?>
                                        <li>
                                            <a href="<?php echo base_url.'products/'.$category['slug']; ?>">
                                                <?php echo $category['name']; ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                                </div>
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-md-6 -->
                        </div>
                        <div class="footer-widget__col  footer-widget__col__col3">
                            <div class="footer-widget footer-widget--info">
                                <h6 class="footer-widget__title">Get In Touch</h6><!-- /.footer-widget__title -->
                               <ul class="footer-widget__info list-unstyled">
                                <li>
                                    <span class="footer-widget__info__icon">
                                        <i class="icon-pin"></i>
                                    </span>
                                    <p class="footer-widget__info__address">
                                        <?php echo $settings['address']; ?>
                                    </p>
                                </li>
                                <?php $arrem = explode(',', unserialize($settings['emails'])); ?>
                                <?php foreach($arrem as $em){ ?>
                                <li>
                                    <span class="footer-widget__info__icon">
                                        <i class="fa fa-envelope"></i><!-- Email icon -->
                                    </span>
                                    <a href="mailto:<?php echo $em; ?>"><?php echo $em; ?></a>
                                </li>
                                <?php } ?>
                                <?php $arrph = explode(',', unserialize($settings['mobiles'])); ?>
                                <?php foreach($arrph as $ph){ ?>
                                <li>
                                    <span class="footer-widget__info__icon">
                                       <i class="fa fa-phone"></i>  <!-- Phone icon -->
                                    </span>
                                    <a href="tel:<?php echo $ph; ?>"><?php echo $ph; ?></a>
                                </li>
                                <?php } ?>
                            </ul><!-- /.footer-widget__info list-unstyled -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-md-6 -->
                    </div><!-- /.row -->
                </div><!-- /.container -->
            </div><!-- /.main-footer__top -->
          <div class="main-footer__bottom">
    <div class="container">
        <div class="main-footer__bottom__inner d-flex justify-content-between align-items-center">
            <p class="main-footer__copyright">
              Copyright © <?php echo date('Y'); ?> <?php echo $settings['copyright']; ?>
            </p>
            <div class="main-footer__social-row d-flex align-items-center">
                <p class="main-footer__social-row-text mb-0 me-2">Social</p>
                <ul class="main-footer__social-list d-flex list-unstyled mb-0">
                    <?php if(!empty($settings['facebook'])){ ?>
                        <li>
                            <a href="<?php echo $settings['facebook']; ?>" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['twitter'])){ ?>
                        <li>
                            <a href="<?php echo $settings['twitter']; ?>" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['instagram'])){ ?>
                        <li>
                            <a href="<?php echo $settings['instagram']; ?>" target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </li>
                    </li>
                    <?php } ?>
                    <?php if(!empty($settings['pinterest'])){ ?>
                        <li>
                            <a href="<?php echo $settings['pinterest']; ?>" target="_blank">
                                <i class="fab fa-pinterest-p"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['youtube'])){ ?>
                        <li>
                            <a href="<?php echo $settings['youtube']; ?>" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['linkedin'])){ ?>
                        <li>
                            <a href="<?php echo $settings['linkedin']; ?>" target="_blank">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</div>
        </footer>
        <!-- Footer Section End -->
    </div><!-- /.page-wrapper -->
    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>
            <div class="logo-box">
                <a href="index.php" aria-label="logo image"><img src="images/logo-light.png" width="155" alt=""></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->
            <ul class="main-footer__social-list d-flex list-unstyled mb-0">
                    <?php if(!empty($settings['facebook'])){ ?>
                        <li>
                            <a href="<?php echo $settings['facebook']; ?>" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['twitter'])){ ?>
                        <li>
                            <a href="<?php echo $settings['twitter']; ?>" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['instagram'])){ ?>
                        <li>
                            <a href="<?php echo $settings['instagram']; ?>" target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </li>
                    </li>
                    <?php } ?>
                    <?php if(!empty($settings['pinterest'])){ ?>
                        <li>
                            <a href="<?php echo $settings['pinterest']; ?>" target="_blank">
                                <i class="fab fa-pinterest-p"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['youtube'])){ ?>
                        <li>
                            <a href="<?php echo $settings['youtube']; ?>" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(!empty($settings['linkedin'])){ ?>
                        <li>
                            <a href="<?php echo $settings['linkedin']; ?>" target="_blank">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div><!-- /.mobile-nav__social -->
        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->
   <div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>
    <div class="search-popup__content">
        <form role="search" method="get" class="search-popup__form" action="products.php">         
            <input type="text" name="p" id="search" placeholder="Search Here...">
            <button type="submit" aria-label="search submit" class="grdeen-btn">
                <span><i class="icon-search"></i></span>
            </button>
        </form>
    </div>
</div>
        <!-- /.search-popup__content -->
    </div>
    <!-- /.search-popup -->
    <a href="#" data-target="php" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__text">back top</span>
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    </a>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery-3.7.0.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/bootstrap-select.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jarallax.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery-ui.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.appear.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.circle-progress.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.validate.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/nouislider.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/tiny-slider.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/wNumb.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/owl.carousel.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/wow.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/imagesloaded.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/isotope.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/countdown.min.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.circleType.js"></script>
    <script src="<?php echo base_url; ?>public/front_assets/js/jquery.lettering.min.js"></script>
    <!-- template js -->
    <script src="<?php echo base_url; ?>public/front_assets/js/grdeen.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const year = new Date().getFullYear();
    document.querySelectorAll(".dynamic-year").forEach(el => {
        el.textContent = year;
    });
});
</script>