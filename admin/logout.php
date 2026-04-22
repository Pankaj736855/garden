<?php
include "../config/config.php";
if(isset($_SESSION['adminauth'])&&!empty($_SESSION['adminauth'])){
    unset($_SESSION['adminauth']);
    header("Location: ".base_url.'admin/login');
}