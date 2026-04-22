<?php include "config/config.php"; ?>
<?php
$activelink="/";
$metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='/'"));
// Get Latest Post
$latestposts=mysqli_query($conn,"SELECT * FROM `post` WHERE `status`=1 ORDER BY `id` DESC LIMIT 0,6");
// Get Testimonials
$testimonials=mysqli_query($conn,"SELECT * FROM `testimonial` WHERE `status`=1 ORDER BY `id` DESC");
// Get products
$products=mysqli_query($conn,"SELECT `display_img`,`display_img_alt`,`name`,`slug`,`cat_ids` FROM `products` WHERE `status`=1 ORDER BY `id` DESC LIMIT 0,8");
// Get Clients
// $clients=mysqli_query($conn,"SELECT * FROM `all_purpose` WHERE `status`=1 AND `category_id`=2");
// Get Certificate
$certificate=mysqli_query($conn,"SELECT * FROM `all_purpose` WHERE `status`=1 AND `category_id`=3");
// Get Gallery
// $gallery=mysqli_query($conn,"SELECT * FROM `all_purpose` WHERE `status`=1 AND `category_id`=1");
// Get Banners
$banners=mysqli_query($conn,"SELECT * FROM `banners` WHERE `category_id` IS NULL or `category_id`=0 AND `status`=1 ORDER BY `sort_sr` ASC");
//child cats
// $childcats=mysqli_query($conn,"SELECT * FROM `categories` WHERE `parent_id` >=1 AND `status`=1 LIMIT 0,4");
if(!empty($metatags)){
  // Meta Tags
  $meta_title=$metatags['meta_title'];
  $meta_keyword=$metatags['meta_keyword'];
  $meta_desc=$metatags['meta_desc'];
  $canonical=base_url;
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<?php include "components/front/front_upper_header.php"; ?>
    <!-- Hero Section Start -->
  <section class="hero-section hero-3 p-0">
    <div class="swiper hero-slider-2">
        <div class="swiper-wrapper">
            <?php foreach($banners as $banner){ ?>
            <div class="swiper-slide">
                <img src="<?php echo base_url.'public/uploads/banners/'.$banner['image']; ?>" 
                     alt="<?php echo $banner['alt']; ?>">
            </div>
            <?php } ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>      
<section class="about-one">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-one__image wow fadeInLeft" data-wow-delay="100ms">
                            <div class="about-one__shapetop"></div>
                            <img class="about-one__bigimage" src="https://bracketweb.com/grdeen-html/assets/images/resources/about-image1-1.jpg" alt="grdeen">
                            <div class="about-one__smimage">
                                <img src="https://bracketweb.com/grdeen-html/assets/images/resources/about-image1-2.jpg" alt="grdeen">
                            </div>
                            <div class="about-one__shapebottom"></div>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-delay="100ms">
                        <div class="about-one__content">
                            <div class="sec-title">
                                <div class="sec-title__img">
                                    <svg version="1.0" xmlns="http://www.w3.org/2000/svg" direction="rtl" width="12.000000pt" height="10.000000pt" viewBox="0 0 12.000000 10.000000" preserveAspectRatio="xMidYMid meet">
                                        <g transform="translate(0.000000,10.000000) scale(0.100000,-0.100000)" stroke="none">
                                            <path d="M58 84 c12 -8 22 -24 22 -34 0 -10 -10 -26 -22 -34 l-22 -16 27 0
			                                c17 0 32 9 43 25 15 23 15 27 0 50 -11 16 -26 25 -43 25 l-27 0 22 -16z" />
                                        </g>
                                    </svg>
                                </div>
                                <span class="sec-title__tagline">Introduce Our Company</span> 
                                <h2 class="sec-title__title">Brings your dream garden to life</h2>
                            </div>
                            <p class="about-one__content__text">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                                Quis ipsum suspendisse ultrices gravida. Risus commodo viverra
                            </p>
                            <div class="about-one__content__qualitwrap">
                                <h4 class="about-one__content__qualitwrap__title">Quality <br> gardening services</h4>
                                <p class="about-one__content__text qualit-text">Lorem ipsum dolor sit amet ultrices <br> gravida risus commodo viverra</p>
                                <div class="about-one__content__qualitwrap__pricesbox text-center">
                                    <strong class="about-one__content__qualitwrap__price">70K</strong>
                                    <span class="about-one__content__qualitwrap__text">Satisfied customers</span>
                                </div>
                            </div>
                            <p class="about-one__content__text">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                            </p>
                            <ul class="list-unstyled about-one__content__list">
                                <li><i class="icon-check-solid"></i>Lorem ipsum or lipsum as it is sometimes known</li>
                                <li><i class="icon-check-solid"></i>Professional gardening service for all your home</li>
                                <li><i class="icon-check-solid"></i>There are many variations of passages of Lorem Ipsum available</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="service-one">
            <div class="service-one__bg" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/backgrounds/service-bg1-1.jpg);"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 wow fadeInUp" data-wow-delay="100ms">
                        <div class="sec-title">
                            <div class="sec-title__img">
                                <svg version="1.0" xmlns="http://www.w3.org/2000/svg" direction="rtl" width="12.000000pt" height="10.000000pt" viewBox="0 0 12.000000 10.000000" preserveAspectRatio="xMidYMid meet">
                                    <g transform="translate(0.000000,10.000000) scale(0.100000,-0.100000)" stroke="none">
                                        <path d="M58 84 c12 -8 22 -24 22 -34 0 -10 -10 -26 -22 -34 l-22 -16 27 0
			                         c17 0 32 9 43 25 15 23 15 27 0 50 -11 16 -26 25 -43 25 l-27 0 22 -16z" />
                                    </g>
                                </svg>
                            </div>
                            <span class="sec-title__tagline">Our Services</span>
                            <h2 class="sec-title__title">The services we offer to <br> our clients</h2>
                        </div>
                    </div>
                </div>
                <div class="row gutter-y-30">
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="00ms">
                        <div class="service-one__item">
                            <div class="service-one__item__titlewrap d-flex flex-wrap align-items-center">
                                <div class="service-one__item__titlecol">
                                    <span class="service-one__item__count"></span>
                                    <h4 class="service-one__item__title"><a href="service-d-garden.html">Garden care</a></h4>
                                </div>
                                <div class="service-one__item__iconwrap">
                                    <div class="service-one__item__icon">
                                        <i class="icon-planting"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="service-one__item__text">Lorem ipsum dolor sit amet con lorem etur adipiscing elit sed do eiusmod ipsum tempor incididunt sed garden offer</p>
                            <div class="service-one__item__btmwrap d-flex align-items-center justify-content-between">
                                <a class="service-one__item__iconlink" href="service-d-garden.html">
                                    <i class="icon-right-up"></i>
                                </a>
                                <a class="service-one__item__link" href="service-d-garden.html">Discover More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="service-one__item">
                            <div class="service-one__item__titlewrap d-flex flex-wrap align-items-center">
                                <div class="service-one__item__titlecol">
                                    <span class="service-one__item__count"></span>
                                    <h4 class="service-one__item__title"><a href="service-d-spring.html">Spring cleaning</a></h4>
                                </div>
                                <div class="service-one__item__iconwrap">
                                    <div class="service-one__item__icon">
                                        <i class="icon-cutting"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="service-one__item__text">Lorem ipsum dolor sit amet con lorem etur adipiscing elit sed do eiusmod ipsum tempor incididunt sed garden offer</p>
                            <div class="service-one__item__btmwrap d-flex align-items-center justify-content-between">
                                <a class="service-one__item__iconlink" href="service-d-spring.html">
                                    <i class="icon-right-up"></i>
                                </a>
                                <a class="service-one__item__link" href="service-d-spring.html">Discover More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                        <div class="service-one__item">
                            <div class="service-one__item__titlewrap d-flex flex-wrap align-items-center">
                                <div class="service-one__item__titlecol">
                                    <span class="service-one__item__count"></span>
                                    <h4 class="service-one__item__title"><a href="service-d-lawn.html">Lawn care</a></h4>
                                </div>
                                <div class="service-one__item__iconwrap">
                                    <div class="service-one__item__icon">
                                        <i class="icon-gardener-1"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="service-one__item__text">Lorem ipsum dolor sit amet con lorem etur adipiscing elit sed do eiusmod ipsum tempor incididunt sed garden offer</p>
                            <div class="service-one__item__btmwrap d-flex align-items-center justify-content-between">
                                <a class="service-one__item__iconlink" href="service-d-lawn.html">
                                    <i class="icon-right-up"></i>
                                </a>
                                <a class="service-one__item__link" href="service-d-lawn.html">Discover More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>    
        <section class="about-four about-four--home5 section-space-bottom">
            <div class="container">
                <div class="about-four__wrapper">
                    <div class="row align-items-center">
                        <div class="col-xl-6">
                            <div class="about-four__image">
                                <img src="https://bracketweb.com/grdeen-html/assets/images/resources/about-image5-1.jpg" alt="about image">
                            </div>
                        </div>
                        <div class="col-xl-6 wow fadeInUp" data-wow-duration="1500ms">
                            <div class="about-four__content">
                                <div class="sec-title sec-title--two @@extraClassName">
                                    <div class="sec-title__img">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" direction="rtl" width="12.000000pt" height="10.000000pt" viewBox="0 0 12.000000 10.000000" preserveAspectRatio="xMidYMid meet">
                                            <g transform="translate(0.000000,10.000000) scale(0.100000,-0.100000)" stroke="none">
                                                <path d="M58 84 c12 -8 22 -24 22 -34 0 -10 -10 -26 -22 -34 l-22 -16 27 0
			                                c17 0 32 9 43 25 15 23 15 27 0 50 -11 16 -26 25 -43 25 l-27 0 22 -16z"></path>
                                            </g>
                                        </svg>
                                    </div>
                                    <span class="sec-title__tagline">About Us</span>
                                    <h2 class="sec-title__title">Providing the best <br> gardening services</h2>
                                </div>
                                <div class="about-four__desc">
                                    <p class="about-four__text">Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspen disse ultrices gravida. We are central to home</p>
                                </div>
                                <div class="about-four__inner">
                                    <div class="about-four__inner__row row gutter-y-30">
                                        <div class="col-md-6">
                                            <div class="about-four__inner__left">
                                                <div class="about-four__service">
                                                    <div class="about-four__service__list">
                                                        <span class="about-four__service__icon">
                                                            <i class="icon-plant"></i>
                                                        </span>
                                                        <h3 class="about-four__service__title">Affordable lawn care</h3>
                                                    </div>
                                                    <div class="about-four__service__list">
                                                        <span class="about-four__service__icon">
                                                            <i class="icon-high-quality"></i>
                                                        </span>
                                                        <h3 class="about-four__service__title">Best quality gardening services</h3>
                                                    </div>
                                                </div>
                                                <div class="about-four__project">
                                                    <span class="about-four__project__icon">
                                                        <i class="grdeen-two-icon-green-technology"></i>
                                                    </span>
                                                    <div class="about-four__project__content">
                                                        <h2 class="about-four__project__count count-box">
                                                            <span class="count-text" data-stop="200" data-speed="1500"></span>
                                                            <span>+</span>
                                                        </h2>
                                                        <h3 class="about-four__project__title">Individual Project done</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="about-four__inner__right">
                                                <ul class="about-four__list list-unstyled">
                                                    <li>
                                                        <span class="about-four__list__icon"><i class="icon-check-solid"></i></span>
                                                        Affordable lawn care
                                                    </li>
                                                    <li>
                                                        <span class="about-four__list__icon"><i class="icon-check-solid"></i></span>
                                                        Professional gardening
                                                    </li>
                                                    <li>
                                                        <span class="about-four__list__icon"><i class="icon-check-solid"></i></span>
                                                        Easily list your lawn and the lawn companies
                                                    </li>
                                                    <li>
                                                        <span class="about-four__list__icon"><i class="icon-check-solid"></i></span>
                                                        Best lawn services
                                                    </li>
                                                </ul>
                                                <a href="about.html" class="about-four__btn grdeen-btn">
                                                    <span>Find out more</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/about-shape5-1.png" alt="shape" class="about-four__shape-1">
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/about-shape5-2.png" alt="shape" class="about-four__shape-2">
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/about-shape5-3.png" alt="shape" class="about-four__shape-3">
        </section>
<section class="project-five section-space">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-lg-7">
                <h2 class="sec-title__title">
                    View some of our best <br> recent work
                </h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="#" class="btn btn-success">Find out more Project</a>
            </div>
        </div>
        <div class="project-carousel owl-carousel">
            <div class="item">
                <div class="project-card">
                    <img src="https://bracketweb.com/grdeen-html/assets/images/resources/project5-1.jpg">
                    <div class="overlay">
                        <h5>Gardening</h5>
                        <h4>Lawn care and mowing</h4>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="project-card">
                    <img src="https://bracketweb.com/grdeen-html/assets/images/resources/project5-2.jpg">
                    <div class="overlay">
                        <h5>Gardening</h5>
                        <h4>Garden design & landscaping</h4>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="project-card">
                    <img src="https://bracketweb.com/grdeen-html/assets/images/resources/project5-1.jpg">
                    <div class="overlay">
                        <h5>Gardening</h5>
                        <h4>Lawn care and mowing</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="testimonials-four">
    <div class="testimonials-four__inner">
        <div class="container">
            <div class="sec-title sec-title--two text-center">
                <span class="sec-title__tagline">OUR TESTIMONIALS</span>
                <h2 class="sec-title__title">Hear from our happy <br> customers review</h2>
            </div>
            <div class="testimonials-four__carousel owl-carousel owl-theme">
                <?php foreach($testimonials as $testimonial){ ?>
                <div class="item">
                    <div class="testimonials-four__card">
                        <div class="testimonials-four__card__inner">
                            <div class="testimonials-four__card__content">
                                <div class="testimonials-four__card__top">
                                    <div class="testimonials-four__card__info">                                 
                                        <div class="testimonials-four__card__image">
                                            <?php if(!empty($testimonial['image'])){ ?>
                                                <img src="<?php echo base_url.'public/uploads/testimonial/'.$testimonial['image']; ?>" alt="">
                                            <?php } else { ?>
                                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" alt="">
                                            <?php } ?>
                                        </div>
                                        <div class="testimonials-four__card__info__content">
                                            <h3 class="text-white"><?php echo $testimonial['name']; ?></h3>
                                            <span class="text-white"><?php echo $testimonial['designation']; ?></span>
                                        </div>
                                    </div>
                                </div>                         
                                <p class="text-white"><?php echo $testimonial['content']; ?></p>                       
                                <div class="testimonials-four__card__rating">                                  
                                    <?php for ($i = 1; $i <= $testimonial['rating']; $i++): ?>
                                        <i class="fa fa-star" style="color:#136a17;"></i>
                                    <?php endfor; ?>       
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
        <section class="why-choose-one section-space-bottom">
            <div class="container-fluid">
                <div class="why-choose-one__inner section-space-bottom">
                    <div class="container">
                        <div class="row gutter-y-50">
                            <div class="why-choose-one__column-1">
                                <div class="why-choose-one__content">
                                    <div class="sec-title sec-title--two @@extraClassName">
                                        <div class="sec-title__img">
                                            <svg version="1.0" xmlns="http://www.w3.org/2000/svg" direction="rtl" width="12.000000pt" height="10.000000pt" viewBox="0 0 12.000000 10.000000" preserveAspectRatio="xMidYMid meet">
                                                <g transform="translate(0.000000,10.000000) scale(0.100000,-0.100000)" stroke="none">
                                                    <path d="M58 84 c12 -8 22 -24 22 -34 0 -10 -10 -26 -22 -34 l-22 -16 27 0
			                                        c17 0 32 9 43 25 15 23 15 27 0 50 -11 16 -26 25 -43 25 l-27 0 22 -16z"></path>
                                                </g>
                                            </svg>
                                        </div>
                                        <span class="sec-title__tagline">WHY CHOOSE US</span>
                                        <h2 class="sec-title__title">Cultivate Your <br> Perfect Garden</h2>
                                    </div>
                                    <div class="why-choose-one__desc">
                                        <p class="why-choose-one__text">There are many variations of passages of lorem Ipsum available
                                            but the majority have suffered alteration in some form, by injected
                                            randomised words which don't look even slightly believable</p>
                                    </div>
                                    <div class="why-choose-one__projects">
                                        <div class="why-choose-one__projects__total">
                                            <h2 class="why-choose-one__projects__count count-box">
                                                <span class="count-text" data-stop="10" data-speed="1500"></span>
                                                <span>k</span>
                                            </h2>
                                        </div>
                                        <div class="why-choose-one__projects__content">
                                            <h3 class="why-choose-one__projects__title">Projects <br> Completed</h3>
                                            <p class="why-choose-one__projects__text">Lorem ipsum dolor sit amet</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="why-choose-one__column-2 wow fadeInRight" data-wow-duration="1500ms">
                                <div class="why-choose-one__image" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/resources/why-choose1-1.jpg);">
                                    <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="why-choose-one__video video-popup">
                                        <span class="why-choose-one__video__icon"><i class="fas fa-play"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="why-choose-one__shape">
                <img src=" https://bracketweb.com/grdeen-html/assets/images/shapes/why-choose-shape1-1.png" alt="shape" class="why-choose-one__shape__1">
                <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/why-choose-shape1-2.png" alt="shape" class="why-choose-one__shape__2">
                <div class="why-choose-one__shape__3" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/shapes/why-choose-shape1-3.png);"></div>
            </div>
        </section>      
<section class="team-two section-space-top">
            <div class="container">
                <div class="sec-title sec-title--two text-center">
                    <div class="sec-title__img">
                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" direction="rtl" width="12.000000pt" height="10.000000pt" viewBox="0 0 12.000000 10.000000" preserveAspectRatio="xMidYMid meet">
                            <g transform="translate(0.000000,10.000000) scale(0.100000,-0.100000)" stroke="none">
                                <path d="M58 84 c12 -8 22 -24 22 -34 0 -10 -10 -26 -22 -34 l-22 -16 27 0
			                c17 0 32 9 43 25 15 23 15 27 0 50 -11 16 -26 25 -43 25 l-27 0 22 -16z"></path>
                            </g>
                        </svg>
                    </div>
                    <span class="sec-title__tagline">Our Expert</span>
                    <h2 class="sec-title__title">Meet our senior expert <br> gardener</h2>
                </div>
               <div class="team-two__carousel grdeen-owl__carousel grdeen-owl__carousel--basic-nav owl-carousel owl-theme"
       <div class="team-two__carousel owl-carousel owl-theme"
     data-owl-options='{
        "items": 1,
        "margin": 30,
        "loop": true,
        "smartSpeed": 700,
        "nav": true,
        "navText": ["<", ">"],
        "dots": true,
        "autoplay": true,
        "autoplayTimeout": 3000,
        "responsive": {
            "0": { "items": 1 },
            "768": { "items": 2 },
            "992": { "items": 3 }
        }
     }'>
      <div class="item">
                        <div class="team-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                            <div class="team-card-two__content">
                                <div class="team-card-two__content__inner" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/shapes/team-card-shape2-1.png);"></div>
                                <div class="team-card-two__info">
                                    <div class="team-card-two__info__inner">
                                        <h4 class="team-card-two__name">
                                            <a href="team-details.html">Martin Je Kellis</a>
                                        </h4>
                                        <span class="team-card-two__designation">Senior Gardener</span>
                                    </div>
                                    <a href="team-details.html" class="team-card-two__btn">
                                        <span class="team-card-two__btn__icon"><i class="fas fa-angle-double-right"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="team-card-two__image">
                                <img src="https://bracketweb.com/grdeen-html/assets/images/team/team-img2-1.jpg" alt="Martin Je Kellis">
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="team-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="team-card-two__content">
                                <div class="team-card-two__content__inner" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/shapes/team-card-shape2-1.png);"></div>
                                <div class="team-card-two__info">
                                    <div class="team-card-two__info__inner">
                                        <h4 class="team-card-two__name">
                                            <a href="team-details.html">Alex Udami</a>
                                        </h4>
                                        <span class="team-card-two__designation">Senior Gardener</span>
                                    </div>
                                    <a href="team-details.html" class="team-card-two__btn">
                                        <span class="team-card-two__btn__icon"><i class="fas fa-angle-double-right"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="team-card-two__image">
                                <img src="https://bracketweb.com/grdeen-html/assets/images/team/team-img2-2.jpg" alt="Alex Udami">
                            </div>
                        </div>
                    </div>                  
                    <div class="item">
                        <div class="team-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="team-card-two__content">
                                <div class="team-card-two__content__inner" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/shapes/team-card-shape2-1.png);"></div>
                                <div class="team-card-two__info">
                                    <div class="team-card-two__info__inner">
                                        <h4 class="team-card-two__name">
                                            <a href="team-details.html">Solamin Karbi</a>
                                        </h4>
                                        <span class="team-card-two__designation">Senior Gardener</span>
                                    </div>
                                    <a href="team-details.html" class="team-card-two__btn">
                                        <span class="team-card-two__btn__icon"><i class="fas fa-angle-double-right"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="team-card-two__image">
                                <img src="https://bracketweb.com/grdeen-html/assets/images/team/team-img2-3.jpg" alt="Solamin Karbi">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/team-shape2-1.png" alt="shape" class="team-two__shape-1">
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/team-shape2-2.png" alt="shape" class="team-two__shape-2">
            <img src="https://bracketweb.com/grdeen-html/assets/images/shapes/team-shape2-3.png" alt="shape" class="team-two__shape-3">
            <div class="team-two__shape-4" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/shapes/team-shape2-4.png);"></div>
</section>

<script>
$(document).ready(function(){
    $('.project-carousel').owlCarousel({
        loop: true,
        margin: 25,
        autoplay: true,
        smartSpeed: 800,
        dots: true,
        nav: false,
        responsive:{
            0:{ items:1 },
            768:{ items:1 },
            992:{ items:2 } 
        }
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".hero-slider-2", {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 0,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        speed: 1000,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
});
</script>
<script>
$(document).ready(function(){
    $('.testimonials-four__carousel').owlCarousel({
        loop: true,
        margin: 30,
        autoplay: true,
        autoplayTimeout: 4000,
        smartSpeed: 800,
        dots: true,
        nav: false,
        responsive:{
            0:{ items:1 },
            768:{ items:1 },
            992:{ items:2 } // 👈 desktop pe 2 card
        }
    });
});
</script>
<script>
$(document).ready(function(){
    $('.team-two__carousel').owlCarousel({
        loop: true,
        margin: 30,
        autoplay: true,
        autoplayTimeout: 4000,
        smartSpeed: 800,
        dots: true,
        nav: false,
        responsive:{
            0:{ items:1 },
            768:{ items:2 },
            992:{ items:3 }
        }
    });
});
</script>
<?php include 'components/front/front_footer.php'; ?>
<?php include 'components/front/front_footer_script.php'; ?>