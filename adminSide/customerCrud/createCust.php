<?php
session_start(); // Ensure session is started

include '../inc/dashHeader.php';

// Include config file
require_once "../config.php";

// Define variables and initialize them
$member_id = $member_name = $points = $account_id = "";
$member_id_err = $member_name_err = $points_err = "";
$email = $email_err = $register_date = $register_date_err = "";
$phone_number = $phone_number_err = $password = $password_err = "";

// Function to get the next available account ID
function getNextAvailableAccountID($conn) {
    $sql = "SELECT MAX(account_id) as max_account_id FROM Accounts";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Error: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result);
    $next_account_id = $row['max_account_id'] + 1;
    return $next_account_id;
}

// Function to get the next available Member ID
function getNextAvailableMemberID($conn) {
    $sql = "SELECT MAX(member_id) as max_member_id FROM Memberships";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Error: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result);
    $next_member_id = $row['max_member_id'] + 1;
    return $next_member_id;
}

// Get the next available Member ID and Account ID
$next_member_id = getNextAvailableMemberID($conn);
$next_account_id = getNextAvailableAccountID($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process form data
    $member_id = $_POST['member_id'];
    $member_name = $_POST['member_name'];
    $points = $_POST['points'];
    $account_id = $_POST['account_id'];
    $email = $_POST['email'];
    $register_date = $_POST['register_date'];
    $phone_number = $_POST['phone_number'];
    $password = trim($_POST["password"]);
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if the account_id exists in the accounts table
    $sql_check_account = "SELECT account_id FROM Accounts WHERE account_id = ?";
    $stmt_check_account = mysqli_prepare($conn, $sql_check_account);
    mysqli_stmt_bind_param($stmt_check_account, "i", $account_id);
    mysqli_stmt_execute($stmt_check_account);
    mysqli_stmt_store_result($stmt_check_account);
    $account_exists = mysqli_stmt_num_rows($stmt_check_account) > 0;
    mysqli_stmt_close($stmt_check_account);

    if (!$account_exists) {
        // Insert the account_id into the accounts table if it doesn't exist
        $sql_insert_account = "INSERT INTO Accounts (account_id) VALUES (?)";
        $stmt_insert_account = mysqli_prepare($conn, $sql_insert_account);
        mysqli_stmt_bind_param($stmt_insert_account, "i", $account_id);
        mysqli_stmt_execute($stmt_insert_account);
        mysqli_stmt_close($stmt_insert_account);
    }
    
    // Hash the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert the membership record into the memberships table
    $sql_insert_membership = "INSERT INTO Memberships (member_id, member_name, points, account_id, email, register_date, phone_number, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert_membership = mysqli_prepare($conn, $sql_insert_membership);
    mysqli_stmt_bind_param($stmt_insert_membership, "isiiisss", $member_id, $member_name, $points, $account_id, $email, $register_date, $phone_number, $password_hash);
    if (mysqli_stmt_execute($stmt_insert_membership)) {
        // Redirect to a success page or do something else
        header("Location: success.php");
        exit();
    } else {
        echo "Error executing statement: " . mysqli_stmt_error($stmt_insert_membership);
    }
    mysqli_stmt_close($stmt_insert_membership);
}
?>

<head>
    <meta charset="UTF-8">
    <title>Create New Membership</title>
    <style>
    .wrapper {
        width: 1300px;
        padding-left: 200px;
        padding-top: 80px;
    }

    #account_id {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        color: #333;
    }

    #account_id option {
        color: #333;
    }

    #account_id option:checked {
        background-color: #007bff;
        color: #fff;
    }

    #account_id:required:invalid {
        color: #999;
        border-color: #f00;
    }

    #account_id:required:valid {
        border-color: #28a745;
        color: #333;
    }
    </style>
</head>

<div class="wrapper">
    <h3>Create New Membership</h3>
    <p>Please fill in Membership Information <a href="../panel/customer-panel.php" class="btn btn-light">Back to
            customer Panel</a></p>

    <form method="POST" action="success_createMembership.php" class="ht-600 w-50">
        <div class="form-group">
            <label for="member_id" class="form-label">Member ID:</label>
            <input min="1" type="number" name="member_id" placeholder="1"
                class="form-control <?php echo $member_id_err ? 'is-invalid' : ''; ?>" id="member_id" required
                value="<?php echo $next_member_id; ?>" readonly><br>
            <div class="invalid-feedback">
                <?php echo $member_id_err; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="member_name" class="form-label">Member Name:</label>
            <input type="text" name="member_name" placeholder="j & k Hatsoff"
                class="form-control <?php echo $member_name_err ? 'is-invalid' : ''; ?>" id="member_name" required
                value="<?php echo $member_name; ?>"><br>
            <div class="invalid-feedback">
                <?php echo $member_name_err; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="points">Points:</label>
            <input type="number" name="points" id="points" placeholder="1234" required
                class="form-control <?php echo $points_err ? 'is-invalid' : ''; ?>" value="<?php echo $points; ?>"><br>
            <div class="invalid-feedback">
                <?php echo $points_err; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="account_id" class="form-label">Account ID:</label>
            <input min="1" type="number" name="account_id" placeholder="99" class="form-control" id="account_id"
                required value="<?php echo $next_account_id; ?>" readonly><br>
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email:</label>
            <input type="text" name="email" placeholder="j & k12@dining.bar.com"
                class="form-control <?php echo $email_err ? 'is-invalid' : ''; ?>" id="email" required
                value="<?php echo $email; ?>"><br>
            <div class="invalid-feedback">
                <?php echo $email_err; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="register_date">Register Date:</label>
            <input type="date" name="register_date" id="register_date" required
                class="form-control <?php echo $register_date_err ? 'is-invalid' : ''; ?>"
                value="<?php echo $register_date; ?>"><br>
            <div class="invalid-feedback">
                <?php echo $register_date_err; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="phone_number" class="form-label">Phone Number:</label>
            <input type="text" name="phone_number" placeholder="+60101231234"
                class="form-control <?php echo $phone_number_err ? 'is-invalid' : ''; ?>" id="phone_number" required
                value="<?php echo $phone_number; ?>"><br>
            <div class="invalid-feedback">
                <?php echo $phone_number_err; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="j & k1234@" id="password" required
                class="form-control <?php echo $password_err ? 'is-invalid' : ''; ?>"
                value="<?php echo $password; ?>"><br>
            <div class="invalid-feedback">
                <?php echo $password_err; ?>
            </div>
        </div>

        <div class="form-group mb-5">
            <input type="submit" name="submit" class="btn btn-dark" value="Create Membership">
        </div>
    </form>
</div>

<?php include '../inc/dashFooter.php'; ?>