<?php
require_once dirname(__DIR__) . '/includes/db.php';
$conn = db_connect();

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:../auth/loginform.php');
   exit();
};

if(isset($_POST['add_product'])){
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $namejap = $_POST['namejap'];
   $namejap = filter_var($namejap, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $category = $_POST['category'];
   $category = filter_var($category, FILTER_SANITIZE_STRING);
   $description = $_POST['description'];
   $description = filter_var($description, FILTER_SANITIZE_STRING);
   $is_best_seller = $_POST['is_best_seller'];
   $is_best_seller = filter_var($is_best_seller, FILTER_SANITIZE_STRING);
   $availability = $_POST['availability'];
   $availability = filter_var($availability, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = './uploaded_img/'.$image;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ? AND category = ?");
   $select_products->execute([$name, $category]);

   if($select_products->rowCount() > 0){
      $message[] = 'Product already exists!';
   }else{
      if($image_size > 2000000){
         $message[] = 'Image size is too large';
      }else{
         move_uploaded_file($image_tmp_name, $image_folder);

         $insert_product = $conn->prepare("INSERT INTO `products`(name, namejap, category, price, image, description, availability, is_best_seller) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
         $insert_product->execute([$name, $namejap, $category, $price, $image, $description, $availability, $is_best_seller]);

         $_SESSION['message'] = 'New product added!';
         header('Location: ' . $_SERVER['PHP_SELF']);
         exit;
      }
   }
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_product_image = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
   $delete_product_image->execute([$delete_id]);
   $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
   unlink('./uploaded_img/'.$fetch_delete_image['image']);
   $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_product->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   header('location:products.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Products</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
   <link rel="stylesheet" href="../assets/css/admin_cms.css">
   <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body>
<nav>
    <header>
        <div class="logo-name">
            <div class="logo-image">
                <img src="../assets/images/logo.png" alt="">
            </div>
            <span class="logo_name">Sakura Restaurant</span>
        </div>
    </header>
    
    <div class="menu-items">
        <ul class="nav-links">
            <li><a href="dashboard.php">
                <i class="uil uil-estate"></i>
                <span class="link-name">Dashboard</span>
            </a></li>
            <li><a href="../booking/upcoming.php">
                <i class="uil uil-book-open"></i>
                <span class="link-name">Bookings</span>
            </a></li>
            <li><a href="products.php">
                <i class="uil uil-schedule"></i>
                <span class="link-name">Menu</span>
            </a></li>
            <li><a href="../teams/teams.php">
                <i class="uil uil-users-alt"></i>
                <span class="link-name">Teams</span>
            </a></li>
        </ul>
        
        <ul class="logout-mode">
            <li><span class="link-user"><?php echo htmlspecialchars($_SESSION['a_first_name'])?></span></li>
            <li class="mode">
                <a href="../logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<section class="dashboard">
        <div class="top">
            <div class="header">
            <i class="uil uil-angle-right toggle" id="toggle"></i>
                <span class="header-greetings">Good Day, <?php echo htmlspecialchars($_SESSION['a_first_name'])?>!</span>
            </div>
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <span class="text">Menu</span>
                </div>
<section class="add-products">
   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Add product</h3>
      <input type="text" required placeholder="Enter product name" name="name" maxlength="100" class="box">
      <input type="text" required placeholder="Enter product name in Japanese" name="namejap" maxlength="100" class="box">
      <input type="number" min="0" max="9999999999" required placeholder="Enter product price" name="price" onkeypress="if(this.value.length == 10) return false;" class="box">
      <select name="category" class="box" required>
         <option value="" disabled selected>Select Category --</option>
         <option value="Lunch">Lunch</option>
         <option value="Dinner">Dinner</option>
         <option value="Appetizer">Appetizer</option>
         <option value="Drink">Drink</option>
      </select>
      <input type="text" placeholder="Enter product description" name="description" maxlength="200" class="box">
      <button type="button" id="gen-desc-btn" onclick="generateDescription()" style="margin-top: 5px; padding: 6px 12px; background: #c0392b; color: white; border: none; border-radius: 4px; cursor: pointer;">Generate ✨</button>
      <select name="availability" class="box" required>
         <option value="" disabled selected>Select Availability --</option>
         <option id="Enabled" value="Enabled">Available</option>
         <option id="Disabled" value="Disabled">Unavailable</option>
      </select>
      <div class="checkbox-container">
         <input type="checkbox" name="is_best_seller" id="is_best_seller" class="box">
         <label for="is_best_seller">Best Seller</label>
      </div>
      <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp" required>
      <input type="submit" value="Add product" name="add_product" class="btn">
   </form>
</section>

<!-- Show products section starts -->
<div class="filter" id="categoryButtonsContainer">
      <span id="filterLabel">Filter |</span>
      <div id="categoryButtons">
          <button data-category="all">All</button>
          <button data-category="Lunch">Lunch</button>
          <button data-category="Dinner">Dinner</button>
          <button data-category="Appetizer">Appetizers</button>
          <button data-category="Drink">Drink</button>
      </div>
</div>

<section id="filtered-data" class="menu" style="padding-top: 10px; display: grid; gap: 2rem; grid-template-columns: 1fr 1fr 1fr 1fr;">
   <div class="menu-items">
   <?php
      $show_products = $conn->prepare("SELECT * FROM `products`");
      $show_products->execute();
      if($show_products->rowCount() > 0){
         while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="item" data-category="<?= $fetch_products['category']; ?>">
      <div class="menu-imgs">
         <img class="imgs" src="./uploaded_img/<?= $fetch_products['image']; ?>" alt="<?= $fetch_products['name']; ?>">
      </div>
      <div class="menu-info">
         <div class="menu-info-1">
            <div class="category"><?= $fetch_products['category']; ?></div>
            <div class="price">₱<?= $fetch_products['price']; ?></div>
         </div>
         <div class="menu-info-2">
            <div class="name"><?= $fetch_products['name']; ?></div>
            <div class="namejap"><?= $fetch_products['namejap']; ?></div>
            <div class="desc"><?= $fetch_products['description']; ?></div>
         </div>
      </div>
      <?php if($fetch_products['is_best_seller'] == 'yes') { ?>
         <div class="best-seller">Best Seller</div>
      <?php } ?>
      <div class="cms-btns">
         <a class="update option-btn" href="update_product.php?update=<?= $fetch_products['id']; ?>">Update</a>
         <a class="delete delete-btn" href="products.php?delete=<?= $fetch_products['id']; ?>" onclick="return confirm('Delete this product?');">Delete</a>
      </div>
   </div>
   <?php
         }
      }else{
         echo '<p class="empty">No products added yet!</p>';
      }
   ?>
   </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const categoryButtons = document.querySelectorAll('#categoryButtons button');
	const filteredDataContainer = document.getElementById('filtered-data');

	const resetButtonStyles = () => {
		categoryButtons.forEach((button) => {
			button.style.backgroundColor = '#D06D44';
			button.style.color = 'white';
		});
	};

	const setActiveButton = (button) => {
		resetButtonStyles();
		button.style.backgroundColor = '#BDE0EA';
		button.style.color = 'black';
	};

	const fetchDataAndDisplay = (category) => {
		fetch('../api/products.php')
			.then((response) => response.json())
			.then((data) => {
				let filteredData;
				if (category === 'all') {
					filteredData = data.filter((item) => item.availability !== 'Unavailable'); // Filter out unavailable items
				} else {
					filteredData = data.filter((item) => item.category.toLowerCase() === category.toLowerCase() && item.availability !== 'Unavailable'); // Filter out unavailable items
				}

				filteredDataContainer.innerHTML = '';
                filteredData.forEach((item) => {
                    const dataElement = document.createElement('div');
                    dataElement.classList.add('item');
                    if (item.availability === 'Disabled') {
                        dataElement.classList.add('unavailable');
                    }
                    dataElement.innerHTML = `
                        <div class="menu-imgs">
                            ${item.category === 'Dinner' && item.availability === 'unlisoup' ? '<img class="bs" src="./uploaded_img/unlisoup.png" alt="Unli soup and rice">' : ''}
                            <img class="imgs" src="./uploaded_img/${item.image}" alt="${item.name}">
                        </div>
                        <div class="menu-info">
                            <div class="menu-info-1">
                                <div class="category">${item.category}</div>
                                <div class="price">₱${item.price}</div>
                            </div>
                            <div class="menu-info-2">
                                <div class="name">${item.name}</div>
                                <div class="namejap">${item.namejap}</div>
                                <div class="desc">${item.description}</div>
                            </div>
                            ${item.availability !== 'Disabled' ? `
                            ` : ''}
                        </div>
                        <div class="cms-btns">
                            <a class="update option-btn" href="update_product.php?update=${item.id}">Update</a>
                            <a class="delete delete-btn" href="products.php?delete=${item.id}" onclick="return confirm('Delete this product?');">Delete</a>
                        </div>
                    `;
					filteredDataContainer.appendChild(dataElement);
				});
			})
			.catch((error) => console.error('Error fetching JSON data:', error));
	};

	categoryButtons.forEach((button) => {
		button.addEventListener('click', (event) => {
			const clickedButton = event.target;
			const category = clickedButton.getAttribute('data-category');

			setActiveButton(clickedButton);
			fetchDataAndDisplay(category);
		});
	});

	fetchDataAndDisplay('all');
	setActiveButton(categoryButtons[0]);
});
</script>

<script>
    const toggleButton = document.getElementById('toggle');
    const nav = document.querySelector('nav');

    toggleButton.addEventListener('click', () => {
        nav.classList.toggle('close');
    });
</script>

<?php
if(isset($_SESSION['message'])) {
    echo '<script>alert("' . $_SESSION['message'] . '");</script>';
    unset($_SESSION['message']); 
}
?>

<script>
function generateDescription() {
    const btn = document.getElementById('gen-desc-btn');
    const name = document.querySelector('input[name="name"]').value.trim();
    const japaneseName = document.querySelector('input[name="namejap"]').value.trim();
    const category = document.querySelector('select[name="category"]').value;

    btn.textContent = 'Generating...';
    btn.disabled = true;

    fetch('/api/generate-description.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: name, japanese_name: japaneseName, category: category }),
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            document.querySelector('input[name="description"]').value = data.description;
        }
    })
    .catch(() => alert('Failed to generate description.'))
    .finally(() => {
        btn.textContent = 'Generate ✨';
        btn.disabled = false;
    });
}
</script>
</body>
</html>