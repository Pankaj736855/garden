<?php include "modal/front/commonmodal.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="modinatheme">
    <!-- ======== Page title ============ -->
    <title><?php echo (isset($meta_title))?$meta_title:'Your Brand'; ?></title>
    <meta name="description" content="<?php echo (isset($meta_desc))?$meta_desc:''; ?>">
    <meta name="keywords" content="<?php echo (isset($meta_keyword))?$meta_keyword:''; ?>">
    <meta name="robots" content="index, follow, archive">

    <!-- favicons Icons -->
    <link rel="icon" href="<?php echo base_url.'favicon.png'; ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url.'favicon-180x180.png'; ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url.'favicon-32x32.png'; ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url.'favicon-16x16.png'; ?>">
    <link rel="manifest" href="<?php echo base_url.'favicon.ico'; ?>">
    <link rel="canonical" href="<?php echo (isset($canonical))?$canonical:''; ?>" />

    <!--<< Bootstrap min.css >>-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!--<< Font Awesome.css >>-->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/font-awesome.css">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/animate.css">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/meanmenu.css">
    <!--<< Swiper Slider.css >>-->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/swiper-bundle.min.css">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/maing.css">
    <!--<< Style.css >>-->
    <link rel="stylesheet" href="<?php echo base_url.'public/front_assets/'; ?>css/styless.css">
    <?php echo $settings['head_codes']; ?>