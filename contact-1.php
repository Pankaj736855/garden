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
<?php include "components/front/front_body.php"; ?>
<?php echo isset($metatags['body_codes'])?$metatags['body_codes']:''; ?>
<?php include "components/front/front_upper_header.php"; ?>

<!-- Breadcrumb Wrapper Start -->
<div class="breadcrumb-section section-bg-2">
    <div class="container-fluid">
        <div class="breadcrumb-wrapper bg-cover"
            style="background-image: url('<?php echo base_url.'public/static/contact-bred.webp';?>');">
            <!--<div class="flower-shape">-->
            <!--    <img src="https://devsaidul.com/ui/prinoz-gsap/assets/img/flower-shape.png" alt="img">-->
            <!--</div>-->
            <!--<div class="star-shape">-->
            <!--    <img src="https://devsaidul.com/ui/prinoz-gsap/assets/img/star-shape.png" alt="img">-->
            <!--</div>-->
            <div class="container">
                <div class="page-heading center">
                    <h6>Wonderpac India</h6>
                    <h1>Contact Us</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="contact-info-section fix section-padding section-bg-2">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="contact-info-items text-center">
                    <div class="icon">
                        <img src="<?php echo base_url.'public/static/location.png'; ?>" alt="icon-img">
                    </div>
                    <div class="content">
                        <h3>Address</h3>
                        <a href="<?php echo $settings['map_link']; ?>" target="blank"><p><?php echo $settings['address']; ?></p></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                <div class="contact-info-items active text-center">
                    <div class="icon">
                        <img src="<?php echo base_url.'public/static/phone.png'; ?>" alt="icon-img">
                    </div>
                    <div class="content">
                        <h3>Phone Number</h3>
                        <?php $arrph=explode(',',unserialize($settings['mobiles'])); ?>
                        <?php foreach($arrph as $ph){ ?>
                        <a href="tel:<?php echo $ph; ?>"><p class="pt-0"><?php echo $ph; ?></p></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                <div class="contact-info-items text-center">
                    <div class="icon">
                       <img src="<?php echo base_url.'public/static/mail.png'; ?>" alt="icon-img">
                    </div>
                    <div class="content">
                        <h3>Mail Address</h3>
                        <?php $arrem=explode(',',unserialize($settings['emails'])); ?>
                        <?php foreach($arrem as $em){ ?>
                        <a href="mailto:<?php echo $em; ?>"><p class="pt-0"><?php echo $em; ?></p></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--<< Contact Section Start >>-->
<section class="contact-section section-padding pt-0 section-bg-2">
    <div class="container">
        <div class="contact-area">
            <div class="row justify-content-between">
                <div class="col-xl-6 col-lg-6">
                    <div class="map-content-area">
                        <h3 class="wow fadeInUp" data-wow-delay=".3s"> Have questions or need printing solutions?</h3>
                        <p class="wow fadeInUp" data-wow-delay=".5s">
                            Contact our expert team today for reliable support, quick responses, and customized services tailored to your business needs.
                        </p>
                        <div class="google-map wow fadeInUp" data-wow-delay=".7s">
                            <iframe src="<?php echo $settings['iframe_link']; ?>" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 mt-5 mt-lg-0">
                    <div class="contact-form-items">
                        <div class="contact-title">
                            <h3 class="wow fadeInUp" data-wow-delay=".3s">Fill Up The Form</h3>
                            <p class="wow fadeInUp" data-wow-delay=".5s">Your email address will not be published. Required fields are marked *</p>
                        </div>
                        <form id="contactForm" method="POST">
                            <div class="row g-4">
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".3s">
                                    <div class="form-clt">
                                        <input type="text" name="name" id="name" placeholder="Your Name*">
                                        <div class="icon">
                                            <i class="fal fa-user"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="text" name="email" id="email" placeholder="Email Address*">
                                        <div class="icon">
                                            <i class="fal fa-envelope"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="form-clt">
                                        <input type="tel" name="phone" id="phone" placeholder="Phone Number*">
                                        <div class="icon">
                                            <i class="fal fa-phone"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 wow fadeInUp" data-wow-delay=".7s">
                                    <div class="form-clt-big form-clt">
                                        <textarea name="message" id="message" placeholder="Enter Your Messege here"></textarea>
                                        <div class="icon">
                                            <i class="fal fa-edit"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="loadmsg"></div>
                                </div>
                                <div class="col-lg-6 wow fadeInUp" data-wow-delay=".8s">
                                    <button type="submit" class="theme-btn subbtn">
                                        <i class="fal fa-paper-plane"></i> Submit
                                    </button>
                                    <button type="submit" class="theme-btn waitbtn" style="display: none;">
                                        <i class="fal fa-paper-plane"></i> Please wait..
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
