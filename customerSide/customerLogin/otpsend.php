<?php 

session_start();
require_once '../config.php';

$otpold = $_SESSION["otp"] ?? "";
$otpenter = $_POST["otpenter"] ?? "";

$email_err = $_SESSION["otperr"] ??"";

$email_chk=trim($_POST["email"])??"";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }

    // If there are no errors, check if the email exists in the database
    if (empty($email_err)) {
        $sql = "SELECT email FROM accounts WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                // Email exists in the database, proceed with further actions
                // For example, set a flag or redirect to a page
                // You can also fetch more data from $row if needed
                 $_SESSION["reset_email"] = $email;
            } else {
                // Email does not exist in the database
                // Set an error message or take appropriate action
                $_SESSION["otperr"] = "The email entered does not exist.";
                header("Location: forgot_password.php");
                exit;
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
        mysqli_free_result($result);
    }
    
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Generate and send OTP
    if (empty($email_err)) {
        // Generate a 6-digit OTP
        $otp = mt_rand(100000, 999999);

        // Store the OTP in a session variable for verification
        $_SESSION["otp"] = $otp;
        $_SESSION["reset_email"]= $email;

        // Send the OTP to the user's email
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.triadbyte.com/mail/send/gmail/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode([
                "to" => $email,
                "email" => $email,
                "sub" => "OTP for Password Reset",
                "con" => "Your OTP for password reset is: $otp",
                "html" => "
                            <!DOCTYPE html>
                            <html lang='en'>
                            <head>
                                <meta charset='UTF-8'>
                                <meta http-equiv='X-UA-Compatible' content='IE=edge'>
                                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                                <title>OTP for Login</title>
                                <style>
                                    body {
                                        font-family: 'Arial', sans-serif;
                                        margin: 0;
                                        padding: 0;
                                        background-color: #f8f8f8;
                                    }
                                    .container {
                                        max-width: 600px;
                                        margin: 0 auto;
                                        padding: 20px;
                                        background-color: #ffffff;
                                        border-radius: 10px;
                                        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                                    }
                                    .header {
                                        text-align: center;
                                        padding-bottom: 20px;
                                    }
                                    h1 {
                                        color: #333333;
                                        margin-top: 0;
                                    }
                                    p {
                                        color: #666666;
                                        line-height: 1.6;
                                        margin-bottom: 20px;
                                    }
                                    .otp {
                                        padding: 10px;
                                        background-color: #007bff;
                                        color: #ffffff;
                                        text-align: center;
                                        border-radius: 5px;
                                    }
                                    .footer {
                                        margin-top: 20px;
                                        text-align: center;
                                        font-size: 12px;
                                        color: #999999;
                                    }
                                    @media only screen and (max-width: 600px) {
                                        .container {
                                            padding: 10px;
                                        }
                                    }
                                </style>
                            </head>
                            <body>
                                <div class='container'>
                                    <div class='header'>
                                        <h1>J & K Cafe & Restro</h1>
                                    
                                    <p>Your OTP for forgot Password is:</p>
                                    <div class='otp'>$otp</div>
                                    <p>Please use this OTP to complete forgot Password.</p>
                                    <p>If you did not request this OTP, please ignore this email.</p>
                                    <p>Thank you for choosing J & K Cafe & Restro!</p>
                                    <div class='footer'>
                                        <p>This email was sent to: $email</p>
                                        <p>&copy; 2024 J & K Cafe & Restro. All rights reserved.</p>
                                    </div>
                                    </div>
                                </div>
                            </body>
                            </html>"
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer yaL22jz9lCA7SS1MuONX",
                "Content-Type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
    } 

}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
    body {
        font-family: 'Montserrat', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        background-color: #f8f9fa;
        background-image: url('../image/loginBackground.jpg');
        /* Set the background image path */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .forgot-password-container {
        max-width: 400px;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
    }
    </style>
</head>

<body>

    <div class="forgot-password-container">
        <h2 class="text-center">Forgot Password</h2>
        <form action="verify.php" method="post">
            <div class="form-group">
                <label for="email">Enter OTP Sent to : <?php echo $_POST["email"] ?? "" ?></label>

                <input type="number" pattern="[0-6]" class="form-control" id="otp" name="otpenter" required>
                <span class="text-danger"><?php echo $email_err; ?></span>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Verify</button>
        </form>
    </div>

</body>

</html>