    <!-- Footer Section Start -->
    <footer class="footer-section section-bg" style="background-image: url('<?php echo base_url.'public/static/footer1.webp'; ?>');background-size:cover;">
        <div class="container">
            <div class="footer-widgets-wrapper">
                <div class="row">
                    <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12 wow fadeInUp" data-wow-delay=".2s">
                        <div class="widget-head footer-logo text-center">
                            <a href="<?php echo base_url; ?>">
                                <img src="<?php echo base_url.'public/uploads/settings/'.$settings['logo']; ?>" class="bg-white p-3" alt="<?php echo $settings['logo_alt']; ?>">
                            </a>
                        </div>
                        <div class="w-50 mx-auto text-center mt-4">
                            <p class="text-white"><?php echo $settings['footer_tag_line']; ?></p>
                        </div>
                        <hr class="my-4">
                    </div>
                    <div class="col-xl-3 col-sm-6 col-md-6 col-lg-4 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Location</h3>
                            </div>
                            <div class="footer-content">
                                <p>
                                    <?php echo $settings['address']; ?>
                                </p>
                                <div class="social-icon style-2 d-flex align-items-center">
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
                    <div class="col-xl-3 col-sm-6 col-md-6 col-lg-4 ps-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Useful Links</h3>
                            </div>
                            <ul class="list-items" style="columns: 2;">
                                <li><a href="<?php echo base_url.'about-us'; ?>">About Us</a></li>
                                <li><a href="<?php echo base_url.'products'; ?>">Products</a></li>
                                <!--<li><a href="<?php echo base_url.'certificates'; ?>">Certificates</a></li>-->
                                <li>
                                    <a href="<?php echo base_url.'infrastructure'; ?>">
                                        Infrastructure
                                    </a>
                                </li>
                                <li><a href="<?php echo base_url.'blog'; ?>">Blog</a></li>
                                <li><a href="<?php echo base_url.'contact-us'; ?>">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-sm-6 col-md-6 col-lg-4 ps-lg-5 wow fadeInUp" data-wow-delay=".8s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Our Categories</h3>
                            </div>
                            <ul class="list-items fotulauto">
                            <?php foreach($categories as $category){ ?>
                                <li>
                                    <a href="<?php echo base_url.'products/'.$category['slug']; ?>">
                                        <?php echo $category['name']; ?>
                                    </a>
                                </li>
                            <?php } ?>
                            </ul>
                        </div>
                    </div>
                   <div class="col-xl-3 col-sm-6 col-md-6 col-lg-4 wow fadeInUp" data-wow-delay=".6s">
    <div class="single-footer-widget">
        <div class="widget-head">
            <h3>Contact now</h3>
        </div>

        <ul class="contact-list-2">

            <!-- Dynamic numbers from admin -->
            <?php $arrph = explode(',', unserialize($settings['mobiles'])); ?>
            <?php foreach($arrph as $ph){ ?>
                <li class="mb-2">
                    <div class="content">
                        <h3>
                            <a href="tel:<?php echo trim($ph); ?>">
                                <?php echo trim($ph); ?>
                            </a>
                        </h3>
                    </div>
                </li>
            <?php } ?>

           <li class="mt-2 mb-0">
    <strong class="text-white">Contact Sales Managers</strong>
</li>

<li class="sale mb-1">
    <div class="content">
        <h3 class="mb-0">
            <a href="tel:+91-7419652501">+91-7419652501</a>
        </h3>
    </div>
</li>

<li class="mb-0">
    <div class="content">
        <h3 class="mb-0">
            <a href="tel:+91-9878614982">+91-9878614982</a>
        </h3>
    </div>
</li>
        </ul>
    </div>
</div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom" style="background: #d92b1a;">
            <div class="container">
                <div class="footer-bottom-wrapper justify-content-center">
                    <p class="wow text-white fadeInUp" data-wow-delay=".3s">Copyright © <?php echo date('Y'); ?> <?php echo $settings['copyright']; ?></p>
                </div>
            </div>
        </div>
    </footer>


    <?php
    $arrph=explode(',',unserialize($settings['mobiles']));
    $cleaned_ph = str_replace(array('+', '-'), '', $arrph[0]);
    ?>
    
    <div class="rs-video whatsapp-fixed">
        <div class="animate-border">
            <a alt="Whatsapp" class="video-vemo-icon btn-whatsapp" aria-label="WhatsApp" href="https://api.whatsapp.com/send?phone=<?php echo $cleaned_ph; ?>&text=Hello, I need some information about Shiv Shankar Enterprise" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                    <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
                </svg>
              <!--<div class="sm-red-dot"></div>-->
              <div id="quick-message" class="quick-message line-up">
                <p>
                  Continue to Chat
                </p>
                <div class="seta-direita">
                </div>
               </div>
            </a>
        </div>
    </div>
    
    <div class="rightfixed">
        <a class="btn btn-warning call-phone mb-4 d-flex align-items-center" href="tel:<?php echo $arrph[0]; ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="Call Now">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
          <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
        </svg>
        </a>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <!--<< Gsap Js >>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js" integrity="sha512-f8mwTB+Bs8a5c46DEm7HQLcJuHMBaH/UFlcgyetMqqkvTcYg4g5VXsYR71b3qC82lZytjNYvBj2pf0VekA9/FQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!--<< Gsap Split Text Js >>-->
    <script src="<?php echo base_url.'public/front_assets/'; ?>js/gsap-split-text.js"></script>
    <!--<< Counterup Js >>-->
    <script src="<?php echo base_url.'public/front_assets/'; ?>js/jquery.counterup.min.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.3.2/swiper-bundle.min.js" integrity="sha512-V1mUBtsuFY9SNr+ptlCQAlPkhsH0RGLcazvOCFt415od2Bf9/YkdjXxZCdhrP/TVYsPeAWuHa+KYLbjNbeEnWg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!--<< MeanMenu Js >>-->
    <script src="<?php echo base_url.'public/front_assets/'; ?>js/jquerys.meanmenu.min.js"></script>
    <!--<< Wow Animation Js >>-->
    <script src="<?php echo base_url.'public/front_assets/'; ?>js/wow.min.js"></script>
    <!--<< Main.js >>-->
    <script src="<?php echo base_url.'public/front_assets/'; ?>js/main.js"></script>
    
    <script>
	    setTimeout(function () {
          $('#quick-message').slideUp(300, function(){
            $(this).remove();
          });
        }, 9000);
	</script>
	
    <script>
        $(document).ready(function(){
           $('#search_form').submit(function(event){
            event.preventDefault();
              var path = '<?php echo base_url ?>';
              var search_inp=$('#search_inp').val();
              window.location.href=path+"search?p="+search_inp;
            });
        });
    </script>
    
    