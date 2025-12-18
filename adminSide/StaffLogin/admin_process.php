<?php
session_start(); // Ensure session is started
?>
<?php
require_once "../config.php";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // User-provided input
    $provided_account_id = $_POST['account_id'];
    $provided_password = $_POST['password'];

    // Query to fetch staff record based on provided account_id
    $query = "SELECT * FROM Accounts WHERE account_id = '$provided_account_id'";
    $result = $conn->query($query);

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $stored_password = $row['password'];

        if ($provided_password === $stored_password) {
            // Password matches, login successful

            // Check if the account_id exists in the Staffs table
            $staff_query = "SELECT * FROM Staffs WHERE account_id = '$provided_account_id'";
            $staff_result = $conn->query($staff_query);

            if ($staff_result->num_rows === 1) {
                $staff_row = $staff_result->fetch_assoc();
                $logged_staff_name = $staff_row['staff_name']; // Get staff_name
                $message = "Login successful.<br> Welcome to J & K'S  Staff Panel.";
                $iconClass = "fa-check-circle";
                $cardClass = "alert-success";
                $bgColor = "#D4F4DD";
                $direction = "../panel/pos-panel.php"; // Success, go to staff panel

                // Store staff_name in session only if logging in as staff
                $_SESSION['logged_account_id'] = $provided_account_id;
                $_SESSION['logged_staff_name'] = $logged_staff_name;
                $_SESSION['logged_role'] = 'staff'; // Set role to 'staff'
            } else {
                // Staff ID not found in Staffs table
                $message = "Staff ID not found.<br>Please try again to choose a correct Staff ID.";
                $iconClass = "fa-times-circle";
                $cardClass = "alert-danger";
                $bgColor = "#FFA7A7"; // Custom background color for error
                $direction = "login.php"; // Fail, go back to login
            }

            // Redirect to admin panel if account ID is 1
            if ($provided_account_id == 1) {
                $_SESSION['logged_role'] = 'admin'; // Set role to 'admin'
                header("Location: ../panel/pos-panel.php");
                exit;
            } else {
                // Redirect to staff panel for other account IDs
                echo "<script>alert('You are not an admin'); window.location.href = 'admin.php';</script>";
                exit;
            }
        } else {
            $message = "Incorrect password.<br>Please try again to type your password.";
            $iconClass = "fa-times-circle";
            $cardClass = "alert-danger";
            $bgColor = "#FFA7A7"; // Custom background color for error
            $direction = "login.php"; //Fail back to login
        }
    } else {
        $message = "Staff ID not found.<br>Please try again to choose a correct Staff ID.";
        $iconClass = "fa-times-circle";
        $cardClass = "alert-danger";
        $bgColor = "#FFA7A7";
        $direction = "login.php"; //Fail back to login
    }
}

// Close the database connection
$conn->close();
?>
