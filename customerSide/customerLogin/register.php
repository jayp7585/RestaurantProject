<?php
require_once '../config.php';
session_start();

$email = $member_name = $password = $phone_number = "";
$email_err = $member_name_err = $password_err = $phone_number_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format.";
    } else {
        $email = trim($_POST["email"]);
        // Check if the email already exists
        $sql_check_email = "SELECT account_id FROM Accounts WHERE email = ?";
        if ($stmt_check_email = mysqli_prepare($conn, $sql_check_email)) {
            mysqli_stmt_bind_param($stmt_check_email, "s", $email);
            mysqli_stmt_execute($stmt_check_email);
            mysqli_stmt_store_result($stmt_check_email);
            if (mysqli_stmt_num_rows($stmt_check_email) > 0) {
                $email_err = "Email already exists.";
            }
            mysqli_stmt_close($stmt_check_email);
        } else {
            $email_err = "Oops! Something went wrong. Please try again later.";
        }
    }

    if (empty(trim($_POST["member_name"]))) {
        $member_name_err = "Please enter your member name.";
    } else {
        $member_name = trim($_POST["member_name"]);
    }

    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter a password.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Password must have at least 6 characters.";
    } else {
        $password = trim($_POST["password"]);
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    if (empty(trim($_POST["phone_number"]))) {
        $phone_number_err = "Please enter your phone number.";
    } else {
        $phone_number = trim($_POST["phone_number"]);
    }

    if (empty($email_err) && empty($member_name_err) && empty($password_err) && empty($phone_number_err)) {
        mysqli_autocommit($conn, false);
        $error = false;

        $sql_accounts = "INSERT INTO Accounts (email, password, phone_number, register_date) VALUES (?, ?, ?, NOW())";
        if ($stmt_accounts = mysqli_prepare($conn, $sql_accounts)) {
            mysqli_stmt_bind_param($stmt_accounts, "sss", $email, $password_hash, $phone_number);
            if (!mysqli_stmt_execute($stmt_accounts)) {
                $error = true;
            }
            mysqli_stmt_close($stmt_accounts);
        } else {
            $error = true;
        }

        if (!$error) {
            $last_account_id = mysqli_insert_id($conn);
            $sql_memberships = "INSERT INTO Memberships (member_name, points, account_id) VALUES (?, ?, ?)";
            if ($stmt_memberships = mysqli_prepare($conn, $sql_memberships)) {
                $points = 0;
                mysqli_stmt_bind_param($stmt_memberships, "sii", $member_name, $points, $last_account_id);
                if (!mysqli_stmt_execute($stmt_memberships)) {
                    $error = true;
                }
                mysqli_stmt_close($stmt_memberships);
            } else {
                $error = true;
            }
        }

        if ($error) {
            mysqli_rollback($conn);
            echo "Oops! Something went wrong. Please try again later.";
        } else {
            mysqli_commit($conn);

            // Get the last inserted member_id
            $sql_get_member_id = "SELECT member_id FROM Memberships WHERE account_id = ?";
            if ($stmt_get_member_id = mysqli_prepare($conn, $sql_get_member_id)) {
                mysqli_stmt_bind_param($stmt_get_member_id, "i", $last_account_id);
                mysqli_stmt_execute($stmt_get_member_id);
                mysqli_stmt_bind_result($stmt_get_member_id, $last_member_id);
                mysqli_stmt_fetch($stmt_get_member_id);
                mysqli_stmt_close($stmt_get_member_id);
            }

            // Send thank you email
            $curl = curl_init();

            $logo_path = "../image/logo.png";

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
                    "sub" => "Thank You for Registering at J & K Cafe & Restro",
                    "con" => "Dear Customer,\n\nThank you for registering at J & K Cafe & Restro. We are delighted to welcome you to our community!\n\nYour user ID is: $last_member_id\n\nWe look forward to serving you and providing you with a memorable dining experience.\n\nBest regards,\nThe J & K Cafe & Restro Team",
                    "html" => "<span>Dear Customer,<br><br>Thank you for registering at J & K Cafe & Restro. We are delighted to welcome you to our community!<br><br>Your user ID is: $last_member_id<br><br>We look forward to serving you and providing you with a memorable dining experience.<br><br>Best regards,<br>The J & K Cafe & Restro Team</span>",
                    "attachments" => [
                        [
                            "name" => "logo.png",
                            "path" => $logo_path
                        ]
                    ]
                ]),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer jA6w4OuPmRQu27K4ghdb",
                    "Content-Type: application/json"
                ],
            ]);

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            header("location: register_process.php");
            exit;
        }

        mysqli_autocommit($conn, true);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: black;
            background-image: url('../image/loginBackground.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: white;
        }

        .register-container {
            padding: 50px;
            border-radius: 10px;
            margin: 100px auto;
            max-width: 500px;
        }

        .register_wrapper {
            width: 400px;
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

        }

        ::placeholder {
            font-size: 12px;
        }

        .fa-flip {
            animation: fa-flip 3s infinite;
        }

        @keyframes fa-flip {
            0% {
                transform: scale(1) rotateY(0);
            }

            50% {
                transform: scale(1.2) rotateY(180deg);
            }

            100% {
                transform: scale(1) rotateY(360deg);
            }
        }

        .hello {

            height: 40px;


            width: 320px;
        }
    </style>
</head>

<body>

    <div class="register-container">
        <div class="register_wrapper">
            <section id="header">
                <div class="header container">
                    <div class="nav-bar">
                        <div class="brand">
                            <img src="../image/logo.png" class="hello">
                        </div>

                        <form action="register.php" method="post">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email"
                                    required>
                                <span class="text-danger">
                                    <?php echo $email_err; ?>
                                </span>
                            </div>

                            <div class="form-group">
                                <label>Member Name</label>
                                <input type="text" name="member_name" class="form-control"
                                    placeholder="Enter Member Name" required>
                                <span class="text-danger">
                                    <?php echo $member_name_err; ?>
                                </span>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter Password"
                                    required>
                                <span class="text-danger">
                                    <?php echo $password_err; ?>
                                </span>
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone_number" class="form-control"
                                    placeholder="Enter Phone Number" required>
                                <span class="text-danger">
                                    <?php echo $phone_number_err; ?>
                                </span>
                            </div>

                            <button style="background-color:black;" class="btn btn-dark" type="submit" name="register"
                                value="Register">Register</button>
                        
                            <a href="../home/home.php" class="btn btn-secondary">Back</a>
                        </div>

                        </form>

                        <p style="margin-top:1em; color:white;">Already have an account? <a
                                href="../customerLogin/login.php">Proceed
                                to Login</a></p>
                    </div>
                </div>
</body>

</html>
