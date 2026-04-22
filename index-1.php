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
$banners=mysqli_query($conn,"SELECT * FROM `banners` WHERE `category_id` IS NULL or `category_id`=0 AND `status`=1");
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

<style>
    .swiper-container-banner {
      overflow-x: hidden;
    }
    .work-process-card-items .content h3 {
    	margin-bottom: 8px;
    	font-size: 22px;
    }

</style>
    <div class="swiper-container-banner">
        <div class="swiper-wrapper">
            
                <!--<div class="swiper-slide">-->
                <!--    <video autoplay="" loop="true" muted="" style="width:100%;" class="custom-video" playsinline="" controlslist="nodownload" poster="">-->
                <!--        <source src="<?php echo base_url.'public/static/banner-01.mp4'; ?>" type="video/mp4">-->
                <!--    </video>-->
                <!--</div>-->
        
                <?php foreach($banners as $banner){ ?>
                <div class="swiper-slide">
                    <img src="<?php echo base_url.'public/uploads/banners/'.$banner['image']; ?>" style="width: 100%;" alt="<?php echo $banner['alt']; ?>" class="img-fluid" />
                </div>
                <?php } ?>
        </div>
    </div>
    
<!-- Good Quality Section Start -->
<section class="good-quality-section fix section-padding bg-cover">
    <div class="container">
        <div class="good-quality-wrapper">
            <div class="row g-4">
                
                <div class="col-lg-12">
                    <div class="good-quality-content">
                        <div class="section-title">
                            <h1 class="split-text right mb-3">
                                Packaging Bag Manufacturer & Supplier in India
                            </h1>
                            <h2 class="split-text right" style="font-size: 26px;">
                                A Legacy of Durability, Trusted By Renowned Industries!
                            </h2>
                        </div>
                        <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            Since 2005, Shiv Shankar Enterprises has supplied top-grade Packaging solutions
                            that support diverse industries with unmatched customer care. We have assisted
                            many companies in growing their businesses in the last 20 years. We create
                            designs that stand out, demand attention, and let your brand stand out.
                        </p>
                        <p class="mt-3 wow fadeInUp" data-wow-delay=".5s">
                            Our printing vividly illustrates every element with intense details, vibrant
                            colors, and pixel-level precision. From the simplest custom logos to the most
                            intricate design patterns, the minimum effort produces the maximum result. We
                            wisely track every single layer to ensure that the durability and aesthetics of your
                            product create a positive impression.
                        </p>
                    </div>
                </div>
                <!--<div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">-->
                <!--    <div class="quality-image reveal fix">-->
                <!--        <img src="<?php echo base_url.'public/static/A-Legacy-Durability01.webp'; ?>" alt="A Legacy of Durability, Trusted By Renowned Industries!">-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</section>



 <!-- Feature Section Start -->
    <section class="feation-section fix section-padding py-0 bg-cover" style="background: #d92b1a;">
        <div class="">
            <div class="feature-wrapper border-0">
                <!--<div class="section-title mb-0 text-center">-->
                    <marquee><h3 class="split-text right df-txt fnt1 text-white" style="font-size: 38px;">
                        The first impression your product makes is the one that lasts forever!
                    </h3></marquee>
                <!--</div>-->
            </div>
        </div>
    </section>

<!-- Section Start -->
<section class="shop-section fix section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="section-title">
                    <h3 class="split-text right">
                        What We Offer
                    </h3>
                    <p>
                        Transforming ordinary packaging into extraordinary marketing power!
                    </p>
                </div>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-end mb-hide">
                <a href="<?php echo base_url.'products'; ?>" class="theme-btn wow fadeInUp" data-wow-delay=".5s">View All</a>
            </div>
        </div>
        
        <div class="swiper-container-product" style="overflow: hidden;">
            <div class="swiper-wrapper">
                <?php foreach($categories as $category){ ?>
                <div class="swiper-slide">
                <div class="service-card-items p-0 gap-1">
                    <div class="service-thumb">
                        <a href="<?php echo base_url.'products/'.$category['slug']; ?>">
                            <?php if(!empty($category['image'])){ ?>
                                <img src="<?php echo base_url.'public/uploads/category/'.$category['image']; ?>" loading="lazy" alt="<?php echo $category['alt']; ?>" style="width: 244px;">
                            <?php }else{ ?>
                                <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" loading="lazy" alt="<?php echo $category['alt']; ?>" style="width: 244px;">
                            <?php } ?>
                        </a>
                    </div>
                    <div class="service-content p-3">
                        <h3><a href="<?php echo base_url.'products/'.$category['slug']; ?>"><?php echo $category['name']; ?></a></h3>
                        <p>
                            <?php echo $category['tag_line']; ?>
                        </p>
                        <a href="<?php echo base_url.'products/'.$category['slug']; ?>" class="link-btn">View More <i class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <!--<div class="text-center mt-4">-->
        <!--    <a href="<?php echo base_url.'products'; ?>" class="theme-btn wow fadeInUp" data-wow-delay=".5s">View All</a>-->
        <!--</div>-->
    </div>
</section>


<!-- Catagories Section Start -->
    <section class="catagories-section section-padding section-bg fix" style="background-image: url('<?php echo base_url.'public/static/Industries-We-Serve-bg.webp'; ?>');background-size:cover;">
        <div class="container">
            <div class="section-title text-center">
                <div class="section-title">
                    <h3 class="split-text right text-white">
                        Industries We Serve
                    </h3>
                    <p class="mt-4 wow fadeInUp text-white" data-wow-delay=".3s">
                        A proactive approach transforming industrial packaging standards
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="catagories-card-items">
                        <div class="thumb">
                            <img src="<?php echo base_url.'public/static/Rice-Industry.webp'; ?>" loading="lazy" alt="Rice Industry">
                        </div>
                        <div class="content">
                            <h3>Rice Industry</h3>
                            <p>
                                We specialize in producing high-quality customized rice bags -BOPP laminated PP woven rice bags.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="catagories-card-items">
                        <div class="thumb">
                            <img src="<?php echo base_url.'public/static/Animal-Pet-Food-Industry.webp'; ?>" loading="lazy" alt="Animal & Pet Food Industry">
                        </div>
                        <div class="content">
                            <h3>Animal & Pet Food Industry</h3>
                            <p>
                                We also offer a variety of packaging options for animal and pet food packaging including bulk bags, pinch bottom bags and pouches.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="catagories-card-items">
                        <div class="thumb">
                            <img src="<?php echo base_url.'public/static/Seeds-Agriculture-Industry.webp'; ?>" loading="lazy" alt="Seeds & Agriculture Industry">
                        </div>
                        <div class="content">
                            <h3>Seeds & Agriculture Industry</h3>
                            <p>
                                We offer several different seed and agro product packaging options including woven, PP.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="catagories-card-items">
                        <div class="thumb">
                            <img src="<?php echo base_url.'public/static/ConsumerProducts1.webp'; ?>" loading="lazy" alt="Consumer Products">
                        </div>
                        <div class="content">
                            <h3>Consumer Products</h3>
                            <p>
                                We create innovative and customized packaging solutions for a variety of consumer products using BOPP bags, standy pouches and pinch bottom pouches.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="catagories-card-items">
                        <div class="thumb">
                            <img src="<?php echo base_url.'public/static/WallPutty.webp'; ?>" loading="lazy" alt="Wall Putty">
                        </div>
                        <div class="content">
                            <h3>Wall Putty & Adhesives</h3>
                            <p>
                                We offer long-lasting PP and woven packaging solutions that maintain wall putty and adhesives secure from moisture, and store them safely.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <!-- About Section Start -->
    <section class="about-section-2 section-padding fix">
        <div class="container">
            <div class="about-wrapper-2">
                <div class="row g-4">
                    <div class="col-lg-6 d-flex align-items-center">
                        <div class="about-content">
                            <div class="section-title">
                                <h3 class="split-text right">
                                    We Care For Our Planet
                                </h3>
                            </div>
                            <p class="mt-3 mt-md-0 wow fadeInUp df-txt fnt1" data-wow-delay=".5s">
                                Crafting solutions, mindful and green,<br>
                                Packaging that honors what’s unseen.<br>
                                Reusable, safe, with purpose aligned,<br>
                                A conscious path for humankind
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 wow img-custom-anim-top" data-wow-duration="1.5s" data-wow-delay="0.1s">
                        <img src="<?php echo base_url.'public/static/We-Care-For-Our-Planet1.webp'; ?>" loading="lazy" class="img-fluid" alt="We Care For Our Planet" />
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Testimonial Section Start -->
<section class="testimonial-section fix bg-cover section-padding" style="background: #eee;">
    <div class="container">
        <div class="section-title text-center">
            <div class="sub-title wow fadeInUp">
                <span>Testimonials</span>
            </div>
            <h3 class="split-text right">
                Excellence You Can Trust
            </h3>
        </div>
    
    <div class="swiper testimonial-slider">
        <div class="swiper-wrapper">
            <?php foreach($testimonials as $testimonial){ ?>
            <div class="swiper-slide">
                <div class="testimonial-box-items">
                    <!-- <div class="star">--> 
                    <!--    <?php
                    // <!--    $rating = $testimonial['rating'];-->
                    // <!--    ?>-->
                    // <!--    <?php for ($i = 1; $i <= $rating; $i++): ?>-->
                    // <!--        <i class="fas fa-star"></i>-->
                    // <!--    <?php endfor; ?>-->

                    <!--</div> -->
                    <p><?php echo $testimonial['content']; ?></p>
                    <div class="client-info">
                        <?php if(!empty($testimonial['image'])){ ?>
                        <div class="client-img bg-cover" style="background-image: url('<?php echo base_url.'public/uploads/testimonial/'.$testimonial['image']; ?>');"></div>
                        <?php } ?>
                        <div class="content">
                            <h4><?php echo $testimonial['name']; ?></h4>
                            <span><?php echo $testimonial['designation']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    </div>
</section>


<?php if($latestposts->num_rows > 0){ ?>
<section class="news-section fix section-padding pt-0">
<div class="container">
    <div class="section-title text-center">
        <div class="sub-title wow fadeInUp">
            <span>Blog</span>
        </div>
        <h3 class="split-text right">
            Ideas, updates and inspiration for smarter &amp; advanced packaging
        </h3>
        <p>
            Discover insights, trends and innovations in packaging that help your business stay ahead
        </p>
    </div>
    <div class="row">
        
        <?php foreach($latestposts as $post){ ?>
        <div class="col-xl-4 col-lg-6">
            <div class="single-news-style-1 reveal fix">
                <div class="news-image">
                    <?php if(!empty($post['image'])){ ?>
                    <img src="<?php echo base_url.'public/uploads/post/'.$post['image']; ?>" loading="lazy" class="img-fluid" alt="<?php echo $post['alt']; ?>">
                    <?php }else{ ?>
                    <img src="<?php echo base_url.'public/front_assets/static/placeholder.png'; ?>" loading="lazy" class="img-fluid" alt="<?php echo $post['alt']; ?>">
                    <?php } ?>
                    <div class="post-cat">
                        <a href="<?php echo base_url.'blog/'.$post['slug']; ?>" class="cat-name"><?php echo date("d M, Y", strtotime($post['date'])); ?></a>                    
                    </div>
                </div>
                <div class="news-content">
                    <div class="author-item mb-3">
                        <!--<ul>-->
                        <!--    <li><i class="fal fa-calendar-alt"></i><?php echo date("d M, Y", strtotime($post['date'])); ?></li>-->
                        <!--</ul>-->
                        <div class="post-author d-flex align-items-center">
                            <p><?php echo $post['author']; ?></p>
                        </div>
                    </div>
                    <h3>
                        <a href="<?php echo base_url.'blog/'.$post['slug']; ?>">
                            <?php echo $post['name']; ?>
                        </a>
                    </h3>
                    <p>
                        <?php echo $post['tag_line']; ?>
                    </p>
                    <a href="<?php echo base_url.'blog/'.$post['slug']; ?>" class="link-btn">
                    Read More<i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php } ?>
        
    </div>
</div>
</section>
<?php } ?>

<?php include "components/front/front_footer_script.php"; ?>
<script>
new Swiper(".swiper-container-product", {
        speed: 2000,
        loop: true,
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".dot",
            clickable: true,
        },
        breakpoints: {
            1199: {
                slidesPerView: 2,
            },
            991: {
                slidesPerView: 2,
            },
            767: {
                slidesPerView: 1,
            },
            575: {
                slidesPerView: 1,
            },
            0: {
                slidesPerView: 1,
            },
        },
            
        });
</script>

<script>
new Swiper(".swiper-container-banner", {
        speed: 2000,
        loop: true,
        autoplay: {
            delay: 12000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".dot",
            clickable: true,
        },
        breakpoints: {
            1199: {
                slidesPerView: 1,
            },
            991: {
                slidesPerView: 1,
            },
            767: {
                slidesPerView: 1,
            },
            575: {
                slidesPerView: 1,
            },
            0: {
                slidesPerView: 1,
            },
        },
            
        });
</script>
<?php include "components/front/front_footer.php"; ?>