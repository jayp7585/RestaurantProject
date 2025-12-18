<?php
session_start(); // Ensure session is started
?>
<?php include '../inc/dashHeader.php'; ?>
<style>
    .wrapper{ width: 60%; padding-left: 200px; padding-top: 20px  }
</style>

<div class="wrapper">
    <div class="container-fluid pt-5 pl-600">
        <div class="row">
            <div class="m-50">
                <div class="mt-5 mb-3">
                    <h2 class="pull-left">Update Membership</h2>
                    <a href="../customerCrud/customer-panel.php" class="btn btn-light">Back to Customer Panel</a>
                </div>
                <?php
                // Include config file
                require_once "../config.php";

                if (isset($_GET['id'])) {
                    $member_id = $_GET['id'];

                    $sql = "SELECT M.member_id, M.member_name, M.points, M.account_id, A.email, A.phone_number
                            FROM Memberships M
                            INNER JOIN Accounts A ON M.account_id = A.account_id
                            WHERE M.member_id = '$member_id'";
                    
                    if ($result = mysqli_query($conn, $sql)) {
                        if (mysqli_num_rows($result) == 1) {
                            $row = mysqli_fetch_array($result);

                            echo '<form id="updateForm" action="updateConfirmation.php" method="post">';
                            echo '<input type="hidden" name="member_id" value="' . $row['member_id'] . '">';

                            echo '<div class="form-group">';
                            echo '<label for="member_name">Member Name:</label>';
                            echo '<input type="text" class="form-control" id="member_name" name="member_name" value="' . $row['member_name'] . '" required>';
                            echo '</div>';

                            echo '<div class="form-group">';
                            echo '<label for="email">Email:</label>';
                            echo '<input type="email" class="form-control" id="email" name="email" value="' . $row['email'] . '" required>';
                            echo '</div>';

                            echo '<div class="form-group">';
                            echo '<label for="phone_number">Phone Number:</label>';
                            echo '<input type="text" class="form-control" id="phone_number" name="phone_number" value="' . $row['phone_number'] . '" required>';
                            echo '</div>';

                            // Add other form fields here

                            echo '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateConfirmationModal">Update Membership</button>';
                            echo '</form>';
                        } else {
                            echo '<div class="alert alert-danger"><em>No records were found for the provided member ID.</em></div>';
                        }
                        mysqli_free_result($result);
                    } else {
                        echo "Oops! Something went wrong. Please try again later.";
                    }
                } else {
                    echo "Member ID not specified in the URL.";
                }

                mysqli_close($conn);
                ?>
            </div>
        </div>
    </div>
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
                Are you sure you want to update this membership?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" onclick="confirmUpdate()">Confirm Update</button>
            </div>
        </div>
    </div>
</div>

<?php include '../inc/dashFooter.php'; ?>
<script>
    function confirmUpdate() {
        document.getElementById("updateForm").submit();
    }
</script>
