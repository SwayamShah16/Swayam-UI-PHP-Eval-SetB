<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $stname = $_POST["stname"];
    $location = $_POST["location"];
    $city = $_POST["city"];
    $connector = $_POST["connector"];
    $power = $_POST["power"];
    $status = $_POST["status"];
    $technician = $_POST["technician"];
    $email = $_POST["email"];
    $insp_date = strtotime($_POST["insp"]);   // inspection_date column is INT -> store as timestamp
    $tid = $_SESSION["id"];                   // owner of the station (home.php filters on this)
    
    $sql = $conn -> prepare("insert into charge_station(stname,location,city,connector_type,power,status,technician,techemail,inspection_date,tid) values(?,?,?,?,?,?,?,?,?,?);");
    $sql -> bind_param("ssssisssii",$stname,$location,$city,$connector,$power,$status,$technician,$email,$insp_date,$tid);
    if($sql -> execute()){
        header("Location:home.php");
        exit();
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Add Charging Station | ChargePoint</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container col-8 my-3 p-2 bordered shadow rounded"
            >
                <h4 class="mb-3">Add Charging Station</h4>
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="stname" class="form-label">Station Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="stname"
                            id="stname"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Station Location</label>
                        <input
                            type="text"
                            class="form-control"
                            name="location"
                            id="location"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id="city"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="connector" class="form-label">Connector Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="connector"
                            id="connector"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="power" class="form-label">Charging Power (kW)</label>
                        <input
                            type="number"
                            class="form-control"
                            name="power"
                            id="power"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Station Status</label>
                        <input
                            type="text"
                            class="form-control"
                            name="status"
                            id="status"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="technician" class="form-label">Technician Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="technician"
                            id="technician"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Technician Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id="email"
                            required
                        />
                    </div>
                    <div class="mb-3">
                        <label for="insp" class="form-label">Last Inspection Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="insp"
                            id="insp"
                            required
                        />
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Add Station
                    </button>
                    <a href="home.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
