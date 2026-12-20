<?php
include 'db.php';
require "vendor/autoload.php";

$result = $conn -> query("select * from charge_station;");

$pdf = new TCPDF();
$pdf = AddPage();
$pdf = setFont("times","I","12");

$html = "<table>
<tr>
    <td> Station Name </td>
    <td> Location </td>
    <td> City </td>
    <td> Connector Type </td>
    <td> Power </td>
    <td> Technician Name </td>
    <td> Technician Email </td>
</tr>";

while($row = $result -> fetch_assoc()){
    $html .= "<tr>
    <td>".$row["stname"]."</td>
    <td>".$row["location"]."</td>
    <td>".$row["city"]."</td>
    <td>".$row["connector_type"]."</td>
    <td>".$row["power"]."</td>
    <td>".$row["technician"]."</td>
    <td>".$row["techemail"]."</td>
    </tr>";
}

$html .= "</table>";

$pdf -> writeHtml($html,true,false.true,false,"");
$pdf -> Output("Stations.pdf","D");
?>