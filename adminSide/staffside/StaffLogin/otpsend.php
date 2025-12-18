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
                "html" => "<span>Your OTP for password reset is: $otp</span>"
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer jA6w4OuPmRQu27K4ghdb",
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