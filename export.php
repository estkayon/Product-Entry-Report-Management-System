<?php
include "config.php";

$from  = $_GET['from'] ?? "";
$to    = $_GET['to'] ?? "";
$model = $_GET['model'] ?? "";
$brand = $_GET['brand'] ?? "";
$color = $_GET['color'] ?? "";

$where = "WHERE 1=1";

if ($from != "" && $to != "") {
    $where .= " AND created_at BETWEEN '$from' AND '$to'";
}
if ($model != "") {
    $where .= " AND model='$model'";
}
if ($brand != "") {
    $where .= " AND brand='$brand'";
}
if ($color != "") {
    $where .= " AND color='$color'";
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=report.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["ID", "Model", "Brand", "Color", "Image", "Date"]);

$sql = "SELECT * FROM products $where ORDER BY id DESC";
$res = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    fputcsv($output, [
        $row['id'],
        $row['model'],
        $row['brand'],
        $row['color'],
        $row['image'],
        $row['created_at']
    ]);
}
fclose($output);
exit();
