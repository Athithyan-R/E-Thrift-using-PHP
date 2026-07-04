<?php
include('../db.php'); // Include the database connection

// Check if a delete request has been made
if (isset($_GET['delete'])) {
    $products_id = intval($_GET['delete']);

    // Query to delete the product
    $delete_product = "DELETE FROM products WHERE products_id = $products_id";
    $run_delete = mysqli_query($con, $delete_product);

    if ($run_delete) {
        echo "<script>alert('Product Deleted Successfully');</script>";
        echo "<script>window.open('delete.php','_self');</script>";
    } else {
        echo "<script>alert('Failed to delete product');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Products</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .top {
            font-size: 28px;
            background-color: #e6e6e6;
            text-align: center;
            padding: 8px 0;
            margin-bottom: 20px;
            box-shadow: 0 -20px 15px -10px rgba(155, 155, 155, 0.3) inset,
                0 20px 15px -10px rgba(155, 155, 155, 0.3) inset,
                0 0 10px rgba(0, 0, 0, 0.1);
        }
        .product-img {
            max-width: 150px;
            max-height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <div class="row">
        <div class="col-lg-12">
            <div class="top">
                <i class="fa fa-trash fa-fw"></i> Manage Products
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-product-hunt fa-fw"></i> All Products
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product Image</th>
                                <th>Product Name</th>
                                <th>Product Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            // Fetch all products from the database
                            $get_products = "SELECT * FROM products";
                            $run_products = mysqli_query($con, $get_products);

                            while ($product_row = mysqli_fetch_array($run_products)) {
                                $products_id = $product_row['products_id'];
                                $product_title = $product_row['product_title'];
                                $product_img1 = $product_row['product_img1'];
                                $product_price = $product_row['product_price'];
                                echo "<tr>";
                                echo "<td><img src='../img/products/$product_img1' class='product-img' alt='$product_title'></td>";
                                echo "<td>$product_title</td>";
                                echo "<td>$product_price</td>";
                                echo "<td><a href='delete.php?delete=$products_id' class='btn btn-danger'>Delete</a></td>";
                                echo "</tr>";
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>

