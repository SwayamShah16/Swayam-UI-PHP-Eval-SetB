<?php
include 'db.php';
header("Content-type:text/csv");
header("Content-disposition:attachment;filename=stations.csv");

$output = fopen("php://output","w");
fputcsv($output,array("Station Name,Location,City,Connector Type,Power,Status,Technician,Technician Email,Inspection Date"));

$result = $conn -> query("select * from charge_station");
while($row = $result -> fetch_assoc()){
    fputcsv($output,$row);
}
?>