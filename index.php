<?php
include "config.php";

$msg = "";


if (isset($_POST['submit'])) {
    $model = $_POST['model'];
    $brand = $_POST['brand'];
    $color = $_POST['color'];
    $date  = date("Y-m-d");

    $imageName = "";
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $sql = "INSERT INTO products (model, brand, color, image, created_at)
            VALUES ('$model', '$brand', '$color', '$imageName', '$date')";
    mysqli_query($conn, $sql);

    $msg = " Data submitted!";
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id=$id"));

    if (!empty($data['image'])) {
        @unlink("uploads/" . $data['image']);
    }

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    $msg = " Data deleted!";
}


$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
}


if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $model = $_POST['model'];
    $brand = $_POST['brand'];
    $color = $_POST['color'];

    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id=$id"));
    $imageName = $old['image'];

    if (!empty($_FILES['image']['name'])) {
        if (!empty($imageName)) {
            @unlink("uploads/" . $imageName);
        }
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $sql = "UPDATE products SET model='$model', brand='$brand', color='$color', image='$imageName' WHERE id=$id";
    mysqli_query($conn, $sql);

    $msg = " Data updated!";
    header("Location: index.php");
    exit();
}


$models = mysqli_query($conn, "SELECT DISTINCT model FROM products");
$brands = mysqli_query($conn, "SELECT DISTINCT brand FROM products");
$colors = mysqli_query($conn, "SELECT DISTINCT color FROM products");

?>
<!DOCTYPE html>
<html>

<head>
    <title>Entry Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="form-box">
            <h2 class="title">Entry Form</h2>
            <p class="message"><?php echo $msg; ?></p>

            <form method="post" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

                <div class="form-group">
                    <label>Model:</label>
                    <input list="modelList" name="model" required
                        value="<?php echo $editData['model'] ?? ''; ?>">
                    <datalist id="modelList">
                        <?php while ($m = mysqli_fetch_assoc($models)) { ?>
                            <option value="<?php echo $m['model']; ?>">
                            <?php } ?>
                    </datalist>
                </div>

                <div class="form-group">
                    <label>Brand:</label>
                    <input list="brandList" name="brand" required
                        value="<?php echo $editData['brand'] ?? ''; ?>">
                    <datalist id="brandList">
                        <?php while ($b = mysqli_fetch_assoc($brands)) { ?>
                            <option value="<?php echo $b['brand']; ?>">
                            <?php } ?>
                    </datalist>
                </div>

                <div class="form-group">
                    <label>Color:</label>
                    <input list="colorList" name="color" required
                        value="<?php echo $editData['color'] ?? ''; ?>">
                    <datalist id="colorList">
                        <?php while ($c = mysqli_fetch_assoc($colors)) { ?>
                            <option value="<?php echo $c['color']; ?>">
                            <?php } ?>
                    </datalist>
                </div>

                <div class="form-group">
                    <label>Image:</label>
                    <input type="file" name="image">
                </div>

                <div class="button-group">
                    <?php if ($editData) { ?>
                        <button type="submit" name="update" class="btn primary">Update</button>
                        <a href="index.php" class="btn cancel">Cancel</a>
                    <?php } else { ?>
                        <button type="submit" name="submit" class="btn primary">Submit</button>
                    <?php } ?>
                </div>

            </form>
        </div>

        <hr class="divider">

        <div class="table-box">
            <h3 class="subtitle">All Data</h3>

            <table class="data-table">
                <tr>
                    <th>Model</th>
                    <th>Brand</th>
                    <th>Color</th>
                    <th>Image</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

                <?php
                $all = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($all)) {
                ?>
                    <tr>
                        <td><?php echo $row['model']; ?></td>
                        <td><?php echo $row['brand']; ?></td>
                        <td><?php echo $row['color']; ?></td>
                        <td>
                            <?php if ($row['image']) { ?>
                                <img src="uploads/<?php echo $row['image']; ?>" class="table-img">
                            <?php } ?>
                        </td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="index.php?edit=<?php echo $row['id']; ?>" class="action-link edit">Edit</a> |
                            <a href="index.php?delete=<?php echo $row['id']; ?>"
                                onclick="return confirm('Are you sure?')"
                                class="action-link delete">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <br>
            <a href="report.php" target="_blank" class="report-link">Go to Report</a>

        </div>

    </div>

</body>

</html>