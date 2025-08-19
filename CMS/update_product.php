<?php
session_start();

// Database connection details
$db_name = 'mysql:host=localhost;dbname=signuptrial';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if the admin is logged in
$admin_id = $_SESSION['admin_id'];
if (!isset($admin_id)) {
   header('location:loginform.php');
   exit;
}

// Process form submission
if (isset($_POST['update'])) {

    $pid = $_POST['pid'];
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $namejap = filter_var($_POST['namejap'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);
    $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $availability = filter_var($_POST['availability'], FILTER_SANITIZE_STRING);
    $is_best_seller = isset($_POST['is_best_seller']) ? 'yes' : 'no';

    // Check for invalid price
    if ($price === false) {
        $_SESSION['message'] = 'Invalid price entered!';
        $_SESSION['status'] = 'error';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?update=' . $pid);
        exit;
    }

    try {
        if (!empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_folder = '/uploaded_img/' . $image;

            // Move the uploaded file to the specified folder
            if (!move_uploaded_file($image_tmp_name, $image_folder)) {
                throw new Exception('Failed to upload image');
            }

            // Update the product with the new image
            $update_product = $conn->prepare("UPDATE `products` SET name = ?, namejap = ?, category = ?, price = ?, description = ?, availability = ?, is_best_seller = ?, image = ? WHERE id = ?");
            $update_product->execute([$name, $namejap, $category, $price, $description, $availability, $is_best_seller, $image, $pid]);
        } else {
            // Update the product without changing the image
            $update_product = $conn->prepare("UPDATE `products` SET name = ?, namejap = ?, category = ?, price = ?, description = ?, availability = ?, is_best_seller = ? WHERE id = ?");
            $update_product->execute([$name, $namejap, $category, $price, $description, $availability, $is_best_seller, $pid]);
        }

        $_SESSION['message'] = 'Product updated!';
        $_SESSION['status'] = 'success';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?update=' . $pid);
        exit;
    } catch(PDOException $e) {
        $_SESSION['message'] = 'Error updating product: ' . $e->getMessage();
        $_SESSION['status'] = 'error';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?update=' . $pid);
        exit;
    }
}

$update_id = $_GET['update'];
$show_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
$show_products->execute([$update_id]);

if($show_products->rowCount() > 0){
   $fetch_products = $show_products->fetch(PDO::FETCH_ASSOC);
} else {
   $_SESSION['message'] = 'Product not found!';
   $_SESSION['status'] = 'error';
   header('Location: products.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Product</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">
   <link rel="stylesheet" href="../../style2.css">
   <style>
      .unavailable {
         background-color: #f2f2f2;
      }
   </style>
</head>
<body>

<!-- Update Product Section Starts -->
<section class="update-product">
   <h1 class="heading">Update Product</h1>

   <form action="" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="pid" value="<?= htmlspecialchars($fetch_products['id']); ?>">
      <img src="./uploaded_img/<?= htmlspecialchars($fetch_products['image']); ?>" alt="">
      <span>Update Name</span>
      <input type="text" required placeholder="Enter product name" name="name" maxlength="100" class="box" value="<?= htmlspecialchars($fetch_products['name']); ?>">
      <input type="text" required placeholder="Enter product Japanese name" name="namejap" maxlength="100" class="box" value="<?= htmlspecialchars($fetch_products['namejap']); ?>">
      <span>Update Price</span>
      <input type="number" min="0" max="9999999999" required placeholder="Enter product price" name="price" onkeypress="if(this.value.length == 10) return false;" class="box" value="<?= htmlspecialchars($fetch_products['price']); ?>">
      <span>Update Category</span>
      <select name="category" class="box" required>
         <option value="Lunch" <?= ($fetch_products['category'] == 'Lunch') ? 'selected' : ''; ?>>Lunch</option>
         <option value="Dinner" <?= ($fetch_products['category'] == 'Dinner') ? 'selected' : ''; ?>>Dinner</option>
         <option value="Drink" <?= ($fetch_products['category'] == 'Drink') ? 'selected' : ''; ?>>Drink</option>
         <option value="Appetizer" <?= ($fetch_products['category'] == 'Appetizer') ? 'selected' : ''; ?>>Appetizer</option>
      </select>
      <span>Update Description</span>
      <input type="text" required placeholder="Enter product description" name="description" maxlength="200" class="box" value="<?= htmlspecialchars($fetch_products['description']); ?>">
      <span>Update Availability</span>
      <select id="availability" name="availability" class="box" required>
         <option value="Available" <?= ($fetch_products['availability'] == 'Available') ? 'selected' : ''; ?>>Available</option>
         <option value="Unavailable" <?= ($fetch_products['availability'] == 'Unavailable') ? 'selected' : ''; ?>>Unavailable</option>
      </select>
      <div class="checkbox-container">
         <input type="checkbox" name="is_best_seller" id="is_best_seller" class="box" <?= ($fetch_products['is_best_seller'] == 'yes') ? 'checked' : ''; ?>>
         <label for="is_best_seller">Best Seller</label>
      </div>
      <span>Update Image</span>
      <input type="file" name="image" accept="image/*" class="box">
      <input type="submit" value="Update" name="update" class="btn">
      <a href="products.php" class="option-btn">Go back</a>
   </form>
</section>
<!-- Update Product Section Ends -->

<!-- Custom JS File Link -->
<script src="admin_script.js"></script>
<script src="script.js"></script>

<?php
if(isset($_SESSION['message'])) {
   echo '<script>alert("' . $_SESSION['message'] . '");';
   echo 'window.location.href = "products.php";</script>';
   unset($_SESSION['message']);
}
?>

</body>
</html>