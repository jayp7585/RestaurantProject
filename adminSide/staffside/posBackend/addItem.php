<?php
require_once '../config.php';

if (isset($_GET['addToCart'])) {
    $bill_id = intval($_GET['bill_id']);
    $item_id = $_GET['item_id'];
    $quantity = intval($_GET['quantity']);
    $table_id = $_GET['table_id'];
    $currentTime = date('Y-m-d H:i:s'); // Current time

    // Check if bill_id exists in the bills table
    $check_bill_sql = "SELECT * FROM bills WHERE bill_id = '$bill_id'";
    $check_bill_result = mysqli_query($conn, $check_bill_sql);

    if (mysqli_num_rows($check_bill_result) == 0) {
        // Bill ID does not exist in the bills table
        echo '<script>alert("Error: Invalid bill ID")</script>';
        // Handle the error as needed
    } else {
        // Proceed with inserting or updating bill_items
        $select_sql = "SELECT * FROM bill_items WHERE bill_id = '$bill_id' AND item_id = '$item_id'";
        $result = mysqli_query($conn, $select_sql);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                // Record exists, update quantity
                $update_quantity_sql = "UPDATE bill_items SET quantity = quantity + $quantity WHERE bill_id = '$bill_id' AND item_id = '$item_id'";
                if (mysqli_query($conn, $update_quantity_sql)) {
                    // Update the Kitchen table too
                    $update_kitchen_sql = "UPDATE Kitchen SET quantity = quantity + $quantity, time_submitted = '$currentTime' WHERE table_id = '$table_id' AND item_id = '$item_id'";
                    mysqli_query($conn, $update_kitchen_sql);

                    echo '<script>alert("Quantity updated successfully")</script>';
                    header("Location: orderItem.php?bill_id=" . urlencode($bill_id) . "&table_id=" . $table_id);
                } else {
                    echo '<script>alert("Error updating quantity: ' . mysqli_error($conn) . '")</script>';
                }
            } else {
                // Record doesn't exist, insert new record
                $insert_item_sql = "INSERT INTO bill_items (bill_id, item_id, quantity) VALUES ('$bill_id', '$item_id', '$quantity')";
                $insert_kitchen_sql = "INSERT INTO Kitchen (table_id, item_id, quantity, time_submitted) VALUES ('$table_id', '$item_id', '$quantity', '$currentTime')";

                if (mysqli_query($conn, $insert_item_sql) && mysqli_query($conn, $insert_kitchen_sql)) {
                    echo '<script>alert("Item added to cart successfully")</script>';
                    header("Location: orderItem.php?bill_id=" . urlencode($bill_id) . "&table_id=" . $table_id);
                } else {
                    echo '<script>alert("Error adding item to cart: ' . mysqli_error($conn) . '")</script>';
                }
            }
        } else {
            echo '<script>alert("Error checking bill item: ' . mysqli_error($conn) . '")</script>';
        }
    }
}
?>
