<img width="1882" height="895" alt="image" src="https://github.com/user-attachments/assets/b85743cb-8543-498a-9f86-12c3df0c8ed8" />

<img width="1411" height="506" alt="image" src="https://github.com/user-attachments/assets/69910eaa-c795-4d9c-9d7d-12c3df0c8ed9" />

<img width="1862" height="896" alt="image" src="https://github.com/user-attachments/assets/1932c025-58a8-4188-8bba-bff9ba0a28f7" />

<img width="1882" height="901" alt="image" src="https://github.com/user-attachments/assets/3782ec4c-1bc3-4390-ae58-7ff806deb232" />

## `delete.php`

```php
<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
}

if($_SERVER["REQUEST_METHOD"]=== "GET"){
    $id = $_GET["id"];

    $sql = $conn -> prepare("delete from charge_station where id=?;");
    $sql -> bind_param("i",$id);
    if($sql->execute()){
        header("Location:home.php");
    }

}
?>
```

## `update.php`

```php
<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
    exit();
}

if(!isset($_GET["id"])){
    header("Location:home.php");
    exit();
}

$sid = $_GET["id"];

if($_SERVER["REQUEST_METHOD"]=== "POST"){
    $stname = $_POST["stname"];
    $location = $_POST["location"];
    $city = $_POST["city"];
    $connector_type = $_POST["connector_type"];
    $power = $_POST["power"];
    $status = $_POST["status"];
    $technician = $_POST["technician"];
    $techemail = $_POST["techemail"];
    $inspection_date = $_POST["inspection_date"];

    $sql = $conn -> prepare("update charging_stations set stname=?, location=?, city=?, connector_type=?, power=?, status=?, technician=?, techemail=?, inspection_date=? where sid=?");
    $sql -> bind_param("ssssissssi",$stname,$location,$city,$connector_type,$power,$status,$technician,$techemail,$inspection_date,$sid);
    if($sql -> execute()){
        header("Location:home.php");
        exit();
    }
}

$sql = $conn -> prepare("select * from charging_stations where sid=?;");
$sql -> bind_param("i",$sid);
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
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <main>
            <div class="container col-7 my-3 p-3 bordered shadow rounded">
                <h4 class="mb-3">Edit Charging Station</h4>
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="stname" class="form-label">Station Name</label>
                        <input type="text" class="form-control" name="stname" id="stname" required value="<?= htmlspecialchars($row["stname"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Station Location</label>
                        <input type="text" class="form-control" name="location" id="location" required value="<?= htmlspecialchars($row["location"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" name="city" id="city" required value="<?= htmlspecialchars($row["city"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="connector_type" class="form-label">Connector Type</label>
                        <input type="text" class="form-control" name="connector_type" id="connector_type" required value="<?= htmlspecialchars($row["connector_type"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="power" class="form-label">Charging Power (kW)</label>
                        <input type="number" class="form-control" name="power" id="power" required value="<?= htmlspecialchars($row["power"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Station Status</label>
                        <input type="text" class="form-control" name="status" id="status" required value="<?= htmlspecialchars($row["status"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="technician" class="form-label">Technician Name</label>
                        <input type="text" class="form-control" name="technician" id="technician" required value="<?= htmlspecialchars($row["technician"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="techemail" class="form-label">Technician Email</label>
                        <input type="email" class="form-control" name="techemail" id="techemail" required value="<?= htmlspecialchars($row["techemail"]) ?>" />
                    </div>
                    <div class="mb-3">
                        <label for="inspection_date" class="form-label">Last Inspection Date</label>
                        <input type="date" class="form-control" name="inspection_date" id="inspection_date" required value="<?= htmlspecialchars($row["inspection_date"]) ?>" />
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="home.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </main>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
```
