<?php include "config/config.php"; ?>
<?php
$activelink="contact";
$arrayurl=(explode('/',$_SERVER['REQUEST_URI']));
$lastKey = array_key_last($arrayurl);
$lastValue = $arrayurl[$lastKey];
$metatags=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `meta_tags` WHERE `slug`='".$lastValue."'"));
if(!empty($metatags)){
  // Meta Tags
  $meta_title=$metatags['meta_title'];
  $meta_keyword=$metatags['meta_keyword'];
  $meta_desc=$metatags['meta_desc'];
  $canonical=base_url.'contact-us';
}
?>
<?php include "components/front/front_header.php"; ?>
<?php echo isset($metatags['head_codes'])?$metatags['head_codes']:''; ?>
<!-- <style>
.header-section-3 {
	position: relative;
}
.header-1.style-3 .header-main .main-menu ul li a {
	color: var(--header);
}
.header-1.style-3 .header-right .search-icon {
	color: var(--black);
}
.insersec {
	background-image: linear-gradient(80deg, #FF6B66 0%, #FEC281 100%);
}
.header-section-2 {
	position: relative;
}
.single-contact-card:hover {
	background-color: #01AEEF;
}
</style> -->
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<?php include "components/front/front_upper_header.php"; ?>

        <section class="page-header">
            <div class="page-header__bg"></div>
            <div class="page-header__shape wow fadeInUp" data-wow-delay="200ms"></div>
            <div class="page-header__overlay"></div>
            <!-- /.page-header__bg -->
            <div class="container">
                <h2 class="page-header__title">Contact</h2>
                <ul class="grdeen-breadcrumb list-unstyled">
                    <li><a href="index.html">Home</a></li>
                    <li><span>Contact</span></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
            </div><!-- /.container -->
        </section><!-- /.page-header -->

        <section class="contact-one">
            <div class="container">
                <h3 class="contact-one__title">
                    Do you have questions? Speak<br> with them through message
                </h3>
                <p class="contact-one__text">You can also reach out to us by phone or email are many variations</p><!-- /.contact-one__text -->
                <div class="contact-one__info-wrapper" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/shapes/contact-bg-1.png);">
                    <div class="row gutter-y-30">
                        <div class="col-lg-4 col-md-6">
                            <div class="contact-one__info">
                                <div class="contact-one__info__icon">
                                    <i class="icon-location"></i>
                                </div><!-- /.contact-one__info__icon -->
                                <h4 class="contact-one__info__title">Our office</h4><!-- /.contact-one__info__title -->
                                <a href="<?php echo $settings['map_link']; ?>" target="blank"><p><?php echo $settings['address']; ?></p></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="contact-one__info">
                                <div class="contact-one__info__icon">
                                    <i class="icon-telephone-call"></i>
                                </div><!-- /.contact-one__info__icon -->
                                <h4 class="contact-one__info__title">Make a call</h4><!-- /.contact-one__info__title -->
                                <?php $arrph=explode(',',unserialize($settings['mobiles'])); ?>
                        <?php foreach($arrph as $ph){ ?>
                        <a href="tel:<?php echo $ph; ?>"><p class="pt-0"><?php echo $ph; ?></p></a>
                        <?php } ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="contact-one__info">
                                <div class="contact-one__info__icon">
                                    <i class="icon-help"></i>
                                </div><!-- /.contact-one__info__icon -->
                                <h4 class="contact-one__info__title">Support</h4><!-- /.contact-one__info__title -->
                                <?php $arrem=explode(',',unserialize($settings['emails'])); ?>
                        <?php foreach($arrem as $em){ ?>
                        <a href="mailto:<?php echo $em; ?>"><p class="pt-0"><?php echo $em; ?></p></a>
                        <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.container -->
            <div class="container contact-one__container">
                <div class="contact-one__wrapper" style="background-image: url(https://bracketweb.com/grdeen-html/assets/images/backgrounds/contact-bg-2.jpg);">
                    <form class="form-one contact-one__form contact-form-validated " action="inc/sendemail.php">
                        <div class="form-one__group">
                            <div class="form-one__control ">
                                <input type="text" name="name" placeholder="Your Name">
                            </div><!-- /.form-one__control  -->
                            <div class="form-one__control">
                                <input type="email" name="email" placeholder="Email Address">
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control">
                                <input type="text" name="tel" placeholder="Phone">
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control">
                                <div class="form-one__control__select">
                                    <label class="sr-only" for="language-select">Choose Services</label>
                                    <!-- /#language-select.sr-only -->
                                    <select class="selectpicker" id="language-select">
                                        <option value="Choose Services">Choose Services</option>
                                        <option value="Choose Services 01">Choose Services 01</option>
                                        <option value="Choose Services 02">Choose Services 02</option>
                                    </select>
                                </div><!-- /.main-menu__language -->
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full">
                                <textarea name="message" placeholder="Your Message here"></textarea><!-- /# -->
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full text-center">
                                <button type="submit" class="grdeen-btn"><span>Send a message</span></button>
                            </div><!-- /.form-one__control -->
                        </div><!-- /.form-one__group -->
                    </form>
                    <div class="result"></div><!-- /.result -->
                </div>
            </div>

        </section><!-- /.contact-one -->
        <section class="contact-map">
            <div class="office-google-map-wrapper wow fadeInUp mb-0" data-wow-delay="200ms">
            <div class="container-fluid mt-0">
                <div class="col-lg-12">
                    <iframe src="<?php echo $settings['iframe_link']; ?>" style="border:0;height:550px; width:100%;" class="border-radius10" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
            <!-- /.google-map -->
        </section><!-- /.contact-map -->
       <?php include "components/front/front_footer_script.php"; ?>
    <script>
    document.getElementById("phone").addEventListener("keyup", function() {
        this.value = this.value.replace(/[^0-9]/g, "");
    });
    $(document).ready(function() {
        $('#phone').keyup(function(){
        //   $('#phone').css('color','#fff'); 
        });
    });
    //----- Form js Code
    $(document).ready(function() {
      var path = '<?php echo base_url ?>';
      $('#contactForm').submit(function(event){
        event.preventDefault();
        if($('#name').val()==""){
          $('#name').focus();
          return false;
        }
        if($('#phone').val()==""){
          $('#phone').focus();
          return false;
        }
        const phoneInput = document.getElementById('phone');
        const phoneValue = phoneInput.value;
        const phonePattern = /^\d{10,}$/;
        if (!phonePattern.test(phoneValue)) {
            $('#phone').css('color','red');
            $('#phone').focus();
            return false;
        }
        if($('#organization').val()==""){
          $('#organization').focus();
          return false;
        }
        if($('#message').val()==""){
          $('#message').focus();
          return false;
        }
        $('.subbtn').hide();
        $('.waitbtn').show();
        var formData = $('#contactForm').serialize() + '&type=1';
          $.ajax({
            type:'POST',
            url: path+'controller/frontcontroller.php',
            data:formData,
            success:function(data){
              var dataResult = JSON.parse(data);
              $('.subbtn').show();
              $('.waitbtn').hide();
              if(dataResult.Code==101){
                $('.loadmsg').html('<div class="alert alert-warning alert-dismissible fade show" role="alert">'+
                  '<strong>Mail setup error!</strong> Website mail setup is not working due to some reasons'+
                  '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'+
                '</div>');
              }else if(dataResult.Code==102){
                window.location.href=path+"thankyou";
              }else if(dataResult.Code==103){
                $('.loadmsg').html('<div class="alert alert-warning alert-dismissible fade show" role="alert">'+
                  '<strong>Mail failed!</strong> Your query is not being sent for some reason'+
                  '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'+
                '</div>');
              }
            }
          });
      });
    });
</script>
<?php include "components/front/front_footer.php"; ?>
