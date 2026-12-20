<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $stname = $_POST["stname"];
    $location = $_POST["location"];
    $city = $_POST["city"];
    $connector =$_POST["connector"];
    $power = $_POST["power"];
    $technician = $_POST["technician"];
    $email = $_POST["email"];
    $insp_time = $_POST["insp"];
    
    $sql = $conn -> prepare("insert into charge_station(stname,location,city,connector_type,power,status,technician,techemail,inspection_date) values(?,?,?,?,?,?,?,?,?);");
    $sql -> bind_param("ssssisssi",$stname,$location,$city,$connector,$power,$technician,$email,$insp_time);
    if($sql -> execute()){
        header("Location:home.php");
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Station Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="stname"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Location</label>
                        <input
                            type="text"
                            class="form-control"
                            name="location"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">connector type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="connector"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Power</label>
                        <input
                            type="number"
                            class="form-control"
                            name="power"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <input
                            type="text"
                            class="form-control"
                            name="status"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Technician Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="technician"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Technician Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Inspection Time</label>
                        <input
                            type="number"
                            class="form-control"
                            name="insp"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Add Product
                    </button>
                    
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
