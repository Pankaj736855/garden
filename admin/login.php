<?php include "../config/config.php"; ?>
<?php
if(isset($_SESSION['adminauth']) && !empty($_SESSION['adminauth'])){
    redirectFront(base_url.'admin/dashboard');
}
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>Admin Penel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo base_url.'public/admin_assets/' ?>favicon.ico">
    <!-- Layout config Js -->
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?php echo base_url.'public/admin_assets/' ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="<?php echo base_url.'public/admin_assets/' ?>css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="<?php echo base_url.'public/admin_assets/' ?>css/app.min.css" rel="stylesheet" type="text/css">
    <!-- custom Css-->
    <link href="<?php echo base_url.'public/admin_assets/' ?>css/custom.min.css" rel="stylesheet" type="text/css">
    <style>
        .logincard {
            width: 350px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
</head>

<body>

    <div class="auth-page-wrapper pt-5">

        <!-- auth page content -->
        <div class="auth-page-content-ban">
            <div class="card mt-4 logincard">
                <div class="card-body p-4">
                    <div class="text-center mt-2">
                        <h5 class="text-primary">Welcome Back !</h5>
                        <p class="text-muted">Sign in to continue to Dashboard.</p>
                    </div>
                    <div class="p-2 mt-4">
                        <form id="loginForm">

                            <div class="mb-3">
                                <label for="username" class="form-label">Username/Email</label>
                                <input type="text" class="form-control" name="username" id="username" placeholder="Enter username">
                            </div>

                            <div class="mb-3">
                                <div class="float-end">
                                    <a href="<?php echo base_url.'admin/forgot-password'; ?>" style="cursor: pointer;" class="text-muted">Forgot password?</a>
                                </div>
                                <label class="form-label" for="password-input">Password</label>
                                <div class="position-relative auth-pass-inputgroup mb-3">
                                    <input type="password" name="pwd" id="pwd" class="form-control pe-5 password-input" placeholder="Enter password">
                                    <button onclick="myFunction()" class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                </div>
                            </div>

                            <div>
                                <small class="text-danger loginmsg" style="display: none;">
                                    Please enter correct login detail!
                                </small>
                            </div>

                            <!-- <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="auth-remember-check">
                                <label class="form-check-label" for="auth-remember-check">Remember me</label>
                            </div> -->

                            <div class="mt-4">
                                <input type="hidden" value="1" name="type">
                                <button class="btn btn-success w-100 subbtn" type="submit">Sign In</button>
                                <button class="btn btn-dark w-100 waitbtn" type="button" disabled style="display: none;">Please wait..</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end auth page content -->

        <!-- footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>document.write(new Date().getFullYear())</script> copyright. all rights reserved
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/simplebar.min.js"></script>
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/waves.min.js"></script>
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/feather.min.js"></script>
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/lord-icon-2.1.0.js"></script>
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/plugins.js"></script>
    <!-- particles app js -->
    <script src="<?php echo base_url.'public/admin_assets/' ?>js/app.js"></script>
    <script>
        function myFunction() {
            var x = document.getElementById("pwd");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
    <script>
    $('#loginForm').submit(function(event){
        event.preventDefault();
        if(loginForm.username.value==""){
            loginForm.username.focus();
        }else if(loginForm.pwd.value==""){
            loginForm.pwd.focus();
        }else{
            $('.subbtn').hide();
            $('.waitbtn').show();
            var formdata=$('#loginForm').serialize();
            var path='<?php echo base_url ?>';
            $.ajax({
                url : path+'controller/admincontroller.php',
                type: 'post',
                data: formdata,
                success: function(response){
                var dataResult = JSON.parse(response);
                    $('.subbtn').show();
                    $('.waitbtn').hide();
                    if(dataResult.Code==201){
                        $('.loginmsg').slideUp();
                        window.location.href=path+"admin/dashboard";
                    }else if(dataResult.Code==202){
                        $('.loginmsg').slideDown();
                    }
                }
            });
        }
    });
    </script>

</body>

</html>