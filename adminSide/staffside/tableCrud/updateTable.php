<?php
session_start(); // Ensure session is started
?>
<?php include '../inc/dashHeader.php'; ?>

<style>
    .wrapper {
        width: 50%;
        padding-left: 200px;
        padding-top: 20px
    }
</style>
<div class="wrapper">
    <div class="container-fluid pt-5 pl-600">
        <div class="row">
            <div class="m-50">
                <div class="mt-5 mb-3">
                    <h2 class="pull-left">Update Table</h2>
                </div>
                <form method="POST" action="../panel/table-panel.php" class="ht-600 w-50">
                    <?php
                    require_once "../config.php";
                    if (isset($_GET['id'])) {
                        $table_id = $_GET['id'];
                        $sql = "SELECT * FROM Restaurant_Tables WHERE table_id = '$table_id';";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        if ($row) {
                            ?>
                            <div class="form-group">
                                <label for="table_id" class="form-label">Table ID:</label>
                                <input type="text" name="table_id" class="form-control" id="table_id" value="<?php echo $row['table_id']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="capacity">Capacity:</label>
                                <input type="number" name="capacity" class="form-control" id="capacity" value="<?php echo $row['capacity']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="is_available">Availability:</label>
                                <select name="is_available" class="form-control" id="is_available" required>
                                    <option value="1" <?php echo $row['is_available'] ? 'selected' : ''; ?>>Yes</option>
                                    <option value="0" <?php echo !$row['is_available'] ? 'selected' : ''; ?>>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="submit" class="btn btn-dark" value="Update">
                                <a href="../panel/table-panel.php" class="btn btn-light">Back to Table Panel</a>
                            </div>
                        <?php
                        } else {
                            echo '<div class="alert alert-danger"><em>Table not found.</em></div>';
                        }
                    } else {
                        echo '<div class="alert alert-danger"><em>Table ID not specified.</em></div>';
                    }
                    mysqli_close($conn);
                    ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../inc/dashFooter.php'; ?>
