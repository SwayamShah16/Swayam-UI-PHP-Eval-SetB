<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
    exit();
}

if(!isset($_GET["stname"])){
    header("Location:home.php");
    exit();
}

$old_stname = $_GET["stname"];   // name of the station being edited (before any change)

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $stname = $_POST["stname"];
    $location = $_POST["location"];
    $city = $_POST["city"];
    $connector_type = $_POST["connector_type"];
    $power = $_POST["power"];
    $status = $_POST["status"];
    $technician = $_POST["technician"];
    $techemail = $_POST["techemail"];
    $inspection_date = strtotime($_POST["inspection_date"]);   // INT column -> timestamp

    $sql = $conn -> prepare("update charge_station set stname=?, location=?, city=?, connector_type=?, power=?, status=?, technician=?, techemail=?, inspection_date=? where stname=? and tid=? limit 1");
    $sql -> bind_param("ssssisssisi",$stname,$location,$city,$connector_type,$power,$status,$technician,$techemail,$inspection_date,$old_stname,$_SESSION["id"]);
    if($sql -> execute()){
        header("Location:home.php");
        exit();
    }
}

$sql = $conn -> prepare("select * from charge_station where stname=? and tid=? limit 1;");
$sql -> bind_param("si",$old_stname,$_SESSION["id"]);
$sql -> execute();
$row = $sql -> get_result() -> fetch_assoc();

if(!$row){
    header("Location:home.php");
    exit();
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Edit Charging Station | ChargePoint</title>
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
                class="container col-7 my-3 p-3 bordered shadow rounded"
            >
                <h4 class="mb-3">Edit Charging Station</h4>
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="stname" class="form-label">Station Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="stname"
                            id="stname"
                            required
                            value="<?= htmlspecialchars($row["stname"]) ?>"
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
                            value="<?= htmlspecialchars($row["location"]) ?>"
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
                            value="<?= htmlspecialchars($row["city"]) ?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="connector_type" class="form-label">Connector Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="connector_type"
                            id="connector_type"
                            required
                            value="<?= htmlspecialchars($row["connector_type"]) ?>"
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
                            value="<?= htmlspecialchars($row["power"]) ?>"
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
                            value="<?= htmlspecialchars($row["status"]) ?>"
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
                            value="<?= htmlspecialchars($row["technician"]) ?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="techemail" class="form-label">Technician Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="techemail"
                            id="techemail"
                            required
                            value="<?= htmlspecialchars($row["techemail"]) ?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="inspection_date" class="form-label">Last Inspection Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="inspection_date"
                            id="inspection_date"
                            required
                            value="<?= $row["inspection_date"] ? date("Y-m-d",$row["inspection_date"]) : "" ?>"
                        />
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Update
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