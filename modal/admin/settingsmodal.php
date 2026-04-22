<?php
AuthAdmin();
$rec_edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `settings`"));
?>