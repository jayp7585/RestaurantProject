<!-- updateReservation.php -->

<?php
// Include config file
require_once "../config.php";

// Initialize variables
$reservation_id = $customer_name = $table_id = $reservation_time = $reservation_date = $head_count = $special_request = "";

// Process form data when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $reservation_id = $_POST["reservation_id"];
    $customer_name = $_POST["customer_name"];
    $table_id = $_POST["table_id"];
    $reservation_time = $_POST["reservation_time"];
    $reservation_date = $_POST["reservation_date"];
    $head_count = $_POST["head_count"];
    $special_request = $_POST["special_request"];

    // Perform the update query
    $update_query = "UPDATE reservations SET customer_name='$customer_name', table_id='$table_id', reservation_time='$reservation_time', reservation_date='$reservation_date', head_count='$head_count', special_request='$special_request' WHERE reservation_id='$reservation_id'";

    if (mysqli_query($conn, $update_query)) {
        // Redirect to the reservation panel after a successful update
        header("location:../panel/reservation-panel.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

// Retrieve reservation details based on the reservation_id from the URL
if (isset($_GET["id"])) {
    $reservation_id = $_GET["id"];
    $select_query = "SELECT * FROM reservations WHERE reservation_id='$reservation_id'";

    if ($result = mysqli_query($conn, $select_query)) {
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_array($result);
            $customer_name = $row["customer_name"];
            $table_id = $row["table_id"];
            $reservation_time = $row["reservation_time"];
            $reservation_date = $row["reservation_date"];
            $head_count = $row["head_count"];
            $special_request = $row["special_request"];
        } else {
            echo "No records found with the given reservation ID.";
            exit();
        }
    } else {
        echo "Error: " . mysqli_error($conn);
        exit();
    }
} else {
    echo "Reservation ID not specified in the URL.";
    exit();
}

// Close connection
mysqli_close($conn);
?>

<!-- HTML form for updating reservation details -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Update Reservation</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2>Update Reservation</h2>
    <form id="updateForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="reservation_id" value="<?php echo $reservation_id; ?>">

        <div class="form-group">
            <label for="customer_name">Customer Name:</label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?php echo $customer_name; ?>" required>
        </div>

        <div class="form-group">
            <label for="table_id">Table ID:</label>
            <input type="text" class="form-control" id="table_id" name="table_id" value="<?php echo $table_id; ?>" required>
        </div>

        <div class="form-group">
            <label for="reservation_time">Reservation Time:</label>
            <input type="text" class="form-control" id="reservation_time" name="reservation_time" value="<?php echo $reservation_time; ?>" required>
        </div>

        <div class="form-group">
            <label for="reservation_date">Reservation Date:</label>
            <input type="text" class="form-control" id="reservation_date" name="reservation_date" value="<?php echo $reservation_date; ?>" required>
        </div>

        <div class="form-group">
            <label for="head_count">Head Count:</label>
            <input type="text" class="form-control" id="head_count" name="head_count" value="<?php echo $head_count; ?>" required>
        </div>

        <div class="form-group">
            <label for="special_request">Special Request:</label>
            <textarea class="form-control" id="special_request" name="special_request"><?php echo $special_request; ?></textarea>
        </div>

        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateConfirmationModal">Update Reservation</button>
    </form>
</div>

<!-- Bootstrap modal for update confirmation -->
<div class="modal" id="updateConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="updateConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateConfirmationModalLabel">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to update this reservation?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="confirmUpdateBtn">Confirm Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Bootstrap JS and jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- JavaScript to trigger modal on button click -->
<script>
    $('#confirmUpdateBtn').click(function () {
        $('#updateForm').submit();
    });
</script>

</body>
</html>
