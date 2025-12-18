<?php

session_start();

if (isset($_SESSION["otp"]) && $_POST["otpenter"]){

    if($_SESSION["otp"] == $_POST["otpenter"]){
        header("Location: verify_otp.php");
    } else {
        $_SESSION["otperr"] = "Wrong OTP";
        header("Location: otpsend.php");
    }

}

?>