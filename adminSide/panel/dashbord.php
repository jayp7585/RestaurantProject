<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

<div class="container-fluid mt-3">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="list-group">
                <a href="#" class="list-group-item list-group-item-action active">Dashboard</a>
                <a href="#" class="list-group-item list-group-item-action">Item Sales</a>
                <a href="#" class="list-group-item list-group-item-action">Revenue Statistics</a>
                <a href="#" class="list-group-item list-group-item-action">Reservations</a>
                <a href="#" class="list-group-item list-group-item-action">Tables</a>
                <a href="#" class="list-group-item list-group-item-action">Staff</a>
                <a href="#" class="list-group-item list-group-item-action">Bills</a>
            </div>
        </div>
        <!-- Content -->
        <div class="col-md-9">
            <h2>Dashboard</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Item Sales</h5>
                            <p class="card-text">View and manage item sales.</p>
                            <a href="#" class="btn btn-primary">View Sales</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Revenue Statistics</h5>
                            <p class="card-text">View revenue statistics.</p>
                            <a href="#" class="btn btn-primary">View Statistics</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Reservations</h5>
                            <p class="card-text">Manage restaurant reservations.</p>
                            <a href="#" class="btn btn-primary">View Reservations</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Tables</h5>
                            <p class="card-text">View and manage restaurant tables.</p>
                            <a href="#" class="btn btn-primary">View Tables</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Staff</h5>
                            <p class="card-text">Manage restaurant staff.</p>
                            <a href="#" class="btn btn-primary">View Staff</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Bills</h5>
                            <p class="card-text">View and manage bills.</p>
                            <a href="#" class="btn btn-primary">View Bills</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
