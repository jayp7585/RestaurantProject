<?php
session_start();

// Redirect to login if OTP session variable is not set
if (!isset($_SESSION["otp"])) {
    header("location: login.php");
    exit;
}

// Initialize variables for OTP verification
$otp = $otp_err = "";
$email = ""; // Initialize email variable

// Check if the user is logged in and get their email address
if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate OTP
    if (empty(trim($_POST["otp"]))) {
        $otp_err = "Please enter the OTP.";
    } else {
        $otp = trim($_POST["otp"]);
        // Check if the entered OTP matches the stored OTP
        if ($_SESSION["otp"] != $otp) {
            $otp_err = "The OTP you entered is incorrect.";
        } else {
            // OTP verification successful, send email and redirect to home page
            unset($_SESSION["otp"]); // Remove OTP session variable

            // Email configuration
            $curl = curl_init();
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
                    "sub" => "Welcome to J & K Cafe & Restro",
                    "con" => "Welcome to J & K Cafe & Restro! Thank you for logging in. We're delighted to have you as a member of our community. Explore our menu, place your orders, and enjoy delicious meals with us. If you have any questions or need assistance, feel free to contact us. We look forward to serving you!",
                    "html" => "
                    <!DOCTYPE html>
                    <html lang='en'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta http-equiv='X-UA-Compatible' content='IE=edge'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Welcome to J & K Cafe & Restro</title>
                        <style>
                            body {
                                font-family: 'Arial', sans-serif;
                                background-color: #f8f8f8;
                                margin: 0;
                                padding: 0;
                            }
                            .container {
                                max-width: 600px;
                                margin: 0 auto;
                                padding: 20px;
                                background-color: #ffffff;
                                border-radius: 10px;
                                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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
                            .button {
                                display: inline-block;
                                padding: 12px 24px;
                                background-color: #007bff;
                                color: #ffffff;
                                text-decoration: none;
                                border-radius: 5px;
                                transition: background-color 0.3s ease;
                            }
                            .button:hover {
                                background-color: #0056b3;
                            }
                            .footer {
                                text-align: center;
                                color: #999999;
                                font-size: 12px;
                                margin-top: 20px;
                            }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>
                                <h1>Welcome to J & K Cafe & Restro</h1>
                            </div>
                            <p>Thank you for logging in. We're delighted to have you as a member of our community. Explore our menu, place your orders, and enjoy delicious meals with us. If you have any questions or need assistance, feel free to contact us. We look forward to serving you!</p>
                            <a href='http://localhost/RestaurantProject/customerSide/home/home.php' class='button'>Visit our website</a> 
                            <div class='footer'>
                                This email was sent from J & K Cafe & Restro. Please do not reply to this email.
                            </div>
                        </div>
                    </body>
                    </html>        
                    "
                ]),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer yaL22jz9lCA7SS1MuONX",
                    "Content-Type: application/json"
                ],
            ]);


            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            header("location: ../home/home.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
    .otp-container {
            padding: 50px;
            /* Adjust the padding as needed */
            border-radius: 10px;
            /* Add rounded corners */
            margin: 100px auto;
            /* Center the container horizontally */
            max-width: 500px;
            /* Set a maximum width for the container */
        }

        body {
            font-family: 'Montserrat', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            /* Remove default margin */
            background-color: black;
            background-image: url('../image/loginBackground.jpg');
        /* Set the background image path */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        color: white;
        }

        h2 {
            text-align: center;
            font-family: 'Montserrat', serif;
        }

        p {
            font-family: 'Montserrat', serif;
        }

        .form-group {
            margin-bottom: 15px;
            /* Add space between form elements */
        }

        ::placeholder {
            font-size: 12px;
            /* Adjust the font size as needed */
        }

        .text-danger {
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container otp-container">
        <h2>OTP Verification</h2>
        <p>Please enter the OTP sent to your email.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <input type="text" name="otp" class="form-control" placeholder="Enter OTP">
                <span class="text-danger"><?php echo $otp_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Submit">
                <a href="login.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>

</html>
