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

$models = mysqli_query($conn, "SELECT DISTINCT model FROM products");
$brands = mysqli_query($conn, "SELECT DISTINCT brand FROM products");
$colors = mysqli_query($conn, "SELECT DISTINCT color FROM products");

?>
<!DOCTYPE html>
<html>

<head>
    <title>Report</title>
    <link rel="stylesheet" href="report.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <h2 class="page-title">Report</h2>


            <form method="get" class="filter-form">

                <div class="form-row">
                    <div class="form-group">
                        <label>Date From:</label>
                        <input type="date" name="from" value="<?php echo $from; ?>">
                    </div>

                    <div class="form-group">
                        <label>Date To:</label>
                        <input type="date" name="to" value="<?php echo $to; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Model:</label>
                        <select name="model">
                            <option value="">All</option>
                            <?php while ($m = mysqli_fetch_assoc($models)) { ?>
                                <option value="<?php echo $m['model']; ?>"
                                    <?php if ($model == $m['model']) echo "selected"; ?>>
                                    <?php echo $m['model']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Brand:</label>
                        <select name="brand">
                            <option value="">All</option>
                            <?php while ($b = mysqli_fetch_assoc($brands)) { ?>
                                <option value="<?php echo $b['brand']; ?>"
                                    <?php if ($brand == $b['brand']) echo "selected"; ?>>
                                    <?php echo $b['brand']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Color:</label>
                        <select name="color">
                            <option value="">All</option>
                            <?php while ($c = mysqli_fetch_assoc($colors)) { ?>
                                <option value="<?php echo $c['color']; ?>"
                                    <?php if ($color == $c['color']) echo "selected"; ?>>
                                    <?php echo $c['color']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn">Search</button>
                    <a href="report.php" class="btn btn-light">Reset</a>
                    <a href="export.php?from=<?php echo $from; ?>&to=<?php echo $to; ?>&model=<?php echo $model; ?>&brand=<?php echo $brand; ?>&color=<?php echo $color; ?>" class="btn btn-light">
                        Download CSV
                    </a>
                </div>

            </form>
        </div>

        <div class="card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Model</th>
                        <th>Brand</th>
                        <th>Color</th>
                        <th>Image</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM products $where ORDER BY id DESC";
                    $res = mysqli_query($conn, $sql);

                    while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                        <tr>
                            <td><?php echo $row['model']; ?></td>
                            <td><?php echo $row['brand']; ?></td>
                            <td><?php echo $row['color']; ?></td>
                            <td>
                                <?php if ($row['image']) { ?>
                                    <img src="uploads/<?php echo $row['image']; ?>" class="product-image">
                                <?php } ?>
                            </td>
                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="back-link">
            <a href="index.php" class="btn btn-light">Back</a>
        </div>

    </div>

</body>

</html>