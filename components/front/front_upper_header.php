
<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div id="preloader">
    <div class="preloader-img"></div>
</div>
    <!-- /.preloader -->
    <div class="page-wrapper">
        <div class="topbar-one topbar-one--four topbar-one--five">
            <div class="container-fluid">
                <div class="topbar-one__inner">
                    <ul class="list-unstyled topbar-one__info">
                        <li class="topbar-one__info__item">
                            <div class="topbar-one__info__iconwrap">
                                <i class="icon-pin"></i>
                            </div>
                            <a href="<?php echo $settings['map_link']; ?>" target="_blank"><?php echo $settings['address']; ?></a>
                        </li>
                        <?php 
                        $arrem = explode(',', unserialize($settings['emails']));
                        $em = $arrem[0]; 
                        ?>
                        <li class="topbar-one__info__item">
                            <div class="topbar-one__info__iconwrap">
                                <i class="icon-email"></i>
                            </div>
                            <a href="mailto:<?php echo $em; ?>">
                                <span><?php echo $em; ?></span>
                            </a>
                        </li>
                   <?php 
                        $arrph = explode(',', unserialize($settings['mobiles']));
                        $ph = !empty($arrph[0]) ? $arrph[0] : '';?>

                        </ul><!-- /.list-unstyled topbar-one__info -->

                        <div class="topbar-one__right">
                            <div class="topbar-one__right__openitme d-flex align-items-center gap-2">
                                
                                <div class="topbar-one__right__iconwrap">
                                    <i class="fas fa-phone-square-alt"></i>
                                </div>

                                <div class="offcanvas__contact-text">
                                    <a href="tel:<?php echo $ph; ?>"><?php echo $ph; ?></a>
                                </div>
                        <p class="topbar-one__text mb-0">
                            <?php echo !empty($settings['office_time']) ? $settings['office_time'] : ''; ?>
                        </p>

                            </div>
                        </div>
                        <div class="topbar-one__social">
                            <?php if(!empty($settings['facebook'])){ ?>
                                        <a href="<?php echo $settings['facebook']; ?>" aria-label="Read more about Wonderpac India on facebook." target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <?php } ?>
                                    <?php if(!empty($settings['twitter'])){ ?>
                                        <a href="<?php echo $settings['twitter']; ?>" aria-label="Read more about Wonderpac India on twitter." target="_blank"><i class="fab fa-twitter"></i></a>
                                    <?php } ?>
                                    <?php if(!empty($settings['instagram'])){ ?>
                                        <a href="<?php echo $settings['instagram']; ?>" aria-label="Read more about Wonderpac India on instagram." target="_blank"><i class="fab fa-instagram"></i></a>
                                    <?php } ?>
                                    <?php if(!empty($settings['pinterest'])){ ?>
                                        <a href="<?php echo $settings['pinterest']; ?>" aria-label="Read more about Wonderpac India on pinterest." target="_blank"><i class="fab fa-pinterest-p"></i></a>
                                    <?php } ?>
                                    <?php if(!empty($settings['youtube'])){ ?>
                                        <a href="<?php echo $settings['youtube']; ?>" aria-label="Read more about Wonderpac India on youtube." target="_blank"><i class="fab fa-youtube"></i></a>
                                    <?php } ?>
                                    <?php if(!empty($settings['linkedin'])){ ?>
                                        <a href="<?php echo $settings['linkedin']; ?>" aria-label="Read more about Wonderpac India on linkedin." target="_blank"><i class="fab fa-linkedin"></i></a>
                                    <?php } ?>
                        </div><!-- /.topbar-one__social -->
                    </div><!-- /.topbar-one__right -->
                </div><!-- /.topbar-one__inner -->
            </div><!-- /.container-fluid -->
        </div><!-- /.topbar-one -->

        <header class="main-header main-header--five main-header--four  sticky-header sticky-header--normal">
            <div class="container">
                <div class="main-header__inner">
                    <div class="main-header__logo">
                        <a href="<?php echo base_url; ?>">
                            <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" alt="<?php echo $settings['logo_alt']; ?>">
                        </a>
                    </div><!-- /.main-header__logo -->
                    
                    <nav class="main-header__nav main-menu">
                        <ul class="main-menu__list">                         
                                            <li><a href="<?php echo base_url; ?>">Home</a></li>
                                            <li><a href="<?php echo base_url.'about-us'; ?>">About Us</a></li>
                                            <li>
                                                <a href="<?php echo base_url.'products'; ?>">
                                                    Products
                                                </a>
                                                <ul class="submenu">
                                                    <?php foreach($categories as $category){ ?>
                                                        <li><a href="<?php echo base_url.'products/'.$category['slug']; ?>"><?php echo $category['name']; ?></a>
                                                        <ul class="submenu">
                                                            <?php $subcategories=mysqli_query($conn,"SELECT * FROM `categories` WHERE `status`=1 AND `parent_id`='".$category['id']."' ORDER BY `sr` ASC"); ?>
                                                            <?php foreach($subcategories as $subcategoriesrc){ ?>
                                                                <li><a href="<?php echo base_url.'products/'.$subcategoriesrc['slug']; ?>"><?php echo $subcategoriesrc['name']; ?></a></li>
                                                            <?php } ?>
                                                        </ul>
                                                        </li>
                                                    <?php } ?>
                                                </ul>
                                            </li>
                                            <?php if($pages->num_rows >0){ ?>
                                            <li>
                                                <a href="<?php echo base_url.'products'; ?>">
                                                    Products
                                                </a>
                                                <ul class="submenu">
                                                    <?php foreach($pages as $page){ ?>
                                                        <li><a href="<?php echo base_url.$page['slug']; ?>"><?php echo $page['name']; ?></a></li>
                                                    <?php } ?>
                                                </ul>
                                            </li>
                                            <?php } ?>
                                            
                                            <li><a href="<?php echo base_url.'certificates'; ?>">Certificates</a></li>
                                            <li><a href="<?php echo base_url.'#'; ?>">Blog</a></li>
                                            <li><a href="<?php echo base_url.'contact-us'; ?>">Contact Us</a></li>
                                        </ul>
                    </nav><!-- /.main-header__nav -->
                    <div class="main-header__right">
                        <div class="mobile-nav__btn mobile-nav__toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- /.mobile-nav__toggler -->
                        <a href="#" class="search-toggler main-header__search">
                            <div class="main-header__search__icon">
                                <i class="icon-search" aria-hidden="true"></i>
                            </div>
                            <span class="sr-only">Search</span>
                        </a><!-- /.search-toggler -->
                        <a href="<?php echo base_url.'contact-us'; ?>" class="grdeen-btn main-header__btn">
                            <span>Get A Quote</span>
                        </a><!-- /.thm-btn main-header__btn -->
                    </div><!-- /.main-header__right -->
                </div><!-- /.main-header__inner -->
            </div><!-- /.container -->
            
        </header><!-- /.main-header -->
    
        <script>
document.addEventListener("DOMContentLoaded", function () {
    window.addEventListener("load", function () {
        var preloader = document.getElementById("preloader");
        if(preloader){
            preloader.style.opacity = "0";
            preloader.style.visibility = "hidden";
            setTimeout(function(){
                preloader.remove();
            }, 500);
        }
    });
});
</script>