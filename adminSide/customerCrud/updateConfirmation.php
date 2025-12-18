<?php
require_once "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST["member_id"];
    $member_name = $_POST["member_name"];
    // Add other form fields here

    $update_query = "UPDATE Memberships SET member_name='$member_name' WHERE member_id='$member_id'";

    if (mysqli_query($conn, $update_query)) {
        header("location: ../customerCrud/customer-panel.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
