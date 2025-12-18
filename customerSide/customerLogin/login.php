
<?php
// Include your database connection code here
require_once '../config.php';
session_start();

// Define variables for email and password
$email = $password = "";
$email_err = $password_err = "";

// Check if the form was submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);

        // Check if email exists in the database
        $sql_check_email = "SELECT * FROM Accounts WHERE email = ?";
        if ($stmt_check_email = mysqli_prepare($conn, $sql_check_email)) {
            mysqli_stmt_bind_param($stmt_check_email, "s", $param_email);
            $param_email = $email;
            mysqli_stmt_execute($stmt_check_email);
            mysqli_stmt_store_result($stmt_check_email);
            if (mysqli_stmt_num_rows($stmt_check_email) == 0) {
                $email_err = "You are not a member of our restaurant.";
            }
            mysqli_stmt_close($stmt_check_email);
        }
    }

    // Validate password if email is valid
    if (empty($email_err) && empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Check input errors before checking authentication
    if (empty($email_err) && empty($password_err)) {
        // Prepare a select statement
        $sql = "SELECT * FROM Accounts WHERE email = ?";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_email);

            // Set parameters
            $param_email = $email;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Get the result
                $result = mysqli_stmt_get_result($stmt);

                // Fetch the result row
                $row = mysqli_fetch_assoc($result);

                // Verify the password using password_verify
                if (password_verify($password, $row["password"])) {
                    // Password is correct, start a new session and send OTP to the user's email
                    $_SESSION["loggedin"] = true;
                    $_SESSION["email"] = $email;
                    $_SESSION["username"] = explode("@", $row["email"])[0];
                    $_SESSION["account_id"] = $row["account_id"];

                    // Generate OTP
                    $otp = rand(100000, 999999);

                    // Store OTP in session
                    $_SESSION["otp"] = $otp;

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
                            "email" => "$email", // Assuming this is your email address
                            "sub" => "OTP for Login",
                            "con" => "Your OTP for login is: $otp",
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
    <div style='font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2'> 
        <div style='margin:50px auto;width:70%;padding:20px 0'> 
            <div style='border-bottom:1px solid #eee'> 
                <a href='' style='font-size:1.4em;color: #00466a;text-decoration:none;font-weight:600'>J & K Cafe & Restro</a> 
            </div> 
            <p style='font-size:1.1em'>Hi,</p> 
            <p>Your OTP for login is:</p>
            <h2 style='background: #00466a;margin: 0 auto;width: max-content;padding: 0 10px;color: #fff;border-radius: 4px;'>$otp</h2> 
            <p>Please use this OTP to complete your login.</p> 
            <p>If you did not request this OTP, please ignore this email.</p> 
            <p>Thank you for choosing J & K Cafe & Restro!</p> 
            <hr style='border:none;border-top:1px solid #eee' /> 
            <div style='float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300'> 
                <p>J & K Cafe & Restro</p> 
                <p>Your Address</p> 
            </div> 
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

                    // Redirect the user to the OTP verification page
                    header("location: otp_verification.php");
                    exit;
                } else {
                    // Password is incorrect
                    $password_err = "The password you entered is incorrect.";
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close the statement
            mysqli_stmt_close($stmt);
        }
    }
}

// Close the database connection
mysqli_close($conn);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
    /* Your CSS styles here */
    .login-container {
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

    .login_wrapper {
        width: 400px;
        /* Adjust the container width as needed */
        padding: 20px;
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

    <section id="header">
        <div class="header container">
            <div class="nav-bar">
                <div class="brand">
                    <img src="../image/logo.png" class="hello">
                </div>
                <div class="container">
                    <h2>Login</h2>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                value="<?php echo $email; ?>">
                            <span class="text-danger">
                                <?php echo $email_err; ?>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Enter your password">
                            <span class="text-danger">
                                <?php echo $password_err; ?>
                            </span>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Login">
                            <a href="../home/home.php"  class="btn btn-secondary">Back</a>
                        </div>
                        <div class="form-group">
                            <a href="forgot_password.php" class="btn btn-link">Forgot Password?</a>
                        </div>

                        <p>Don't have an account? <a href="register.php">Register here</a>.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

</body>

</html>
