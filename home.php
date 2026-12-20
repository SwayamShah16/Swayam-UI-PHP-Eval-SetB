<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light" 
            >
                <div class="container">
                    <a class="navbar-brand" href="home.php">ChargePoint</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="home.php" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="add.php">Add Charge Station</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php">Logout</a>
                            </li>
                            
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="csv.php">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Generate CSV 
                            </button>
                        </form>
                        &nbsp;&nbsp;
                        <form class="d-flex my-2 my-lg-0" action="pdf.php">
                            <button
                                class="btn btn-outline-warning my-2 my-sm-0"
                                type="submit"
                            >
                                Generate PDF
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <!-- Flexbox container for aligning the toasts -->
            <div
                aria-live="polite"
                aria-atomic="true"
                class="d-flex justify-content-center align-items-center"
                style="min-height: 200px"
            >
                <!-- Then put toasts within -->
                <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <img
                            src="https://via.placeholder.com/20"
                            class="rounded me-2"
                            alt="Bootstrap"
                        />
                        <strong class="me-auto">ChargePoint</strong>
    
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="toast"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="toast-body">
                        <h3 class="text-center my-3 p-2">Welcome <?= $_SESSION["name"];?></h3>
                    </div>
                </div>
            </div>
            
            <div
                class="container text-center"
            >
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img style="height: 400px;width: 1000px;"
                                src="https://di-uploads-pod27.dealerinspire.com/woodhousehyundaiofomaha/uploads/2022/06/AdobeStock_452150355-1440x962.jpeg"
                                class="w-100 d-block"
                                alt="First slide"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Image 1</h3>
                                <p>fast Charging Station</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img style="height: 400px;width: 1000px;"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcREVU6b1Zi4mTtMweYcjXM1yD6IPA_uDKVKOvlfDgBnfCj-eVbP80BDqjo&s=10" 
                                alt="Second slide"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Image 2</h3>
                                <p>Public EV Charging</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img style="height: 400px;width: 1000px;"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTSOXU_brcSvMkhKuEcNPONM9lKXlZN1AknvUEO0_vyug&s=10"
                                class="w-100 d-block"
                                alt="Third slide"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Image 3</h3>
                                <p>Smart Charging Infrastructure</p>
                            </div>
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                
            </div>
            
            <?php $result = $conn -> query("select * from charge_station");?>
            <div
                class="container col-12 my-3 p-2 bordered shadow rounded"
            >
               <div
                class="table-responsive"
               >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <td> Station Name </td>
                            <td> Location </td>
                            <td> City </td>
                            <td> Connector Type </td>
                            <td> Power </td>
                            <td> Status </td>
                            <td> Technician Name </td>
                            <td> Technician Email </td>
                            <td> Inspection Time </td>
                            <td> Action </td>
                            <td> Action </td>
                        </tr>
                    </thead>
                    <?php while($row = $result -> fetch_assoc()){
                            if($_SESSION["id"]==$row["tid"]){?>
                    <tbody>
                        <tr>
                            <td><?=$row["stname"]?></td>
                            <td><?=$row["location"]?></td>
                            <td><?=$row["city"]?></td>
                            <td><?=$row["connector_type"]?></td>
                            <td><?=$row["power"]?></td>
                            <td><?=$row["status"]?></td>
                            <td><?=$row["technician"]?></td>
                            <td><?=$row["techemail"]?></td>
                            <td><?=$row["inspection_date"]?></td>
                            <td><a
                                name=""
                                id=""
                                class="btn btn-warning"
                                href="update.php?stname=<?=$row["stname"]?>"
                                role="button"
                                >update</a
                            >
                            </td>
                            <td><a
                                name=""
                                id=""
                                class="btn btn-danger"
                                href="delete.php?stname=<?=$row["stname"]?>"
                                role="button"
                                >Delete</a
                            >
                            </td>
                        </tr>
                    </tbody>
                    <?php
                        }}
                            ?>
                </table>
               </div>
               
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
        <script>
                const toastEl = document.querySelector(".toast");
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            </script>
            
    </body>
</html>
