// Burger Toggle
const burger = document.querySelector('.burger');
const navMenu = document.querySelector('.nav-mobile');

burger.addEventListener('click', () => {
	navMenu.classList.toggle('active');
	burger.classList.toggle('active');
});

// Clear Cart
function clearCart() {
	localStorage.removeItem('cartItems');
	location.reload();
}

// Fetch Best Sellers
document.addEventListener('DOMContentLoaded', function () {
	const displayBestSellers = (items) => {
		const dataDisplay = document.getElementById('display-data');
		dataDisplay.innerHTML = '';

		items.forEach((item) => {
			if (item.availability !== 'Unavailable') {
				const dataElement = document.createElement('div');
				dataElement.classList.add('item');
                if (item.availability === 'Disabled') {
                    dataElement.classList.add('unavailable');
                }
				dataElement.innerHTML = `
						<div class="menu-imgs">
							${item.is_best_seller === 'yes' ? '<img class="bs" src="./menupics/bestseller.png" alt="Best Seller">' : ''}
							<img class="imgs" src="./menupics/${item.image}" alt="${item.name}">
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
								<button class="add-to-cart" data-itemId="${item.id}" data-itemName="${item.name}" data-itemPrice="${item.price}"  data-itemNamejap="${item.namejap}" data-itemImage="${item.image}" onclick="addToCart(this)" ${item.availability === 'Unavailable' ? 'disabled' : ''}>
									<div class="menu-btn">
										<img src="./menupics/cart.png" alt="cart">Add
									</div>
								</button>
							` : ''}
						</div>
					</div>
			`;
				dataDisplay.appendChild(dataElement);
			}
		});
	};

	fetch('fetch_products.php')
		.then((response) => response.json())
		.then((data) => {
			const bestSellers = data.filter((item) => item.is_best_seller === 'yes');
			displayBestSellers(bestSellers);
		})
		.catch((error) => console.error('Error fetching JSON data:', error));
});

const updateCartCount = () => {
	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
	let totalQuantity = 0;

	cartItems.forEach((item) => {
		totalQuantity += item.quantity;
	});

	const totalPriceElement = document.querySelector('#cart-count');
	totalPriceElement.textContent = `${totalQuantity}`;
};

updateCartCount();

function addToCart(button) {
	const itemId = button.getAttribute('data-itemId');
	const itemName = button.getAttribute('data-itemName');
	const itemNamejap = button.getAttribute('data-itemNamejap');
	const itemPrice = button.getAttribute('data-itemPrice');
	const itemCategory = button.parentNode.querySelector('.category').textContent;
	const itemImage = button.getAttribute('data-itemImage');
	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

	const existingItem = cartItems.find((item) => item.id === itemId);
	if (existingItem) {
		existingItem.quantity += 1;
	} else {
		const cartItem = {
			id: itemId,
			name: itemName,
			namejap: itemNamejap,
			price: itemPrice,
			category: itemCategory,
			image: itemImage,
			quantity: 1,
		};
		cartItems.push(cartItem);
	}

	localStorage.setItem('cartItems', JSON.stringify(cartItems));
	updateCartCount();
}

// Fetch Categories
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
		fetch('fetch_products.php')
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
                            ${item.category === 'Dinner' && item.availability === 'unlisoup' ? '<img class="bs" src="./menupics/unlisoup.png" alt="Unli soup and rice">' : ''}
                            <img class="imgs" src="./menupics/${item.image}" alt="${item.name}">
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
                                <button class="add-to-cart" data-itemId="${item.id}" data-itemName="${item.name}" data-itemPrice="${item.price}" data-itemNamejap="${item.namejap}" data-itemImage="${item.image}" onclick="addToCart(this)">
                                    <div class="menu-btn">
                                        <img src="./menupics/cart.png" alt="cart">Add
                                    </div>
                                </button>
                            ` : ''}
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

// Cart
document.addEventListener('DOMContentLoaded', function () {
	const displayItem = (items) => {
		const dataDisplay = document.getElementById('display-data-cart');
        
		if (items.length === 0) {
            dataDisplay.innerHTML = 'No orders yet';
			return;
		}

		items.forEach((item) => {
			const dataElement = document.createElement('div');
			dataElement.innerHTML = `
            <div class="item">
               	<div class="order-imgs">
			   		<img class="imgs" src="./menupics/${item.image}" alt="${item.name}">
               	</div>
               	<div class="subcontainer">
                 	<div class="order-info">
                    	<h2>${item.name}</h2>
                     	<p class="japanese-name">${item.namejap}</p>
                     	<div class="info">
                        	<span class="price">PHP${item.price}</span>
                        	<span class="category">${item.category}</span>
                     	</div>
                  	</div>
                  	<div class="quantity-controls">
                     	<button class="minus" id="subtract" onClick="minus(this)" data-itemId="${item.id}" data-itemCategory="${item.category}" data-itemName="${item.name}" data-itemPrice="${item.price}"  data-itemNamejap="${item.namejap}" data-itemImage="${item.image}">-</button>
                     	<p class="quantity">${item.quantity}</p>
                     	<button class="plus" id="add" onClick="plus(this)" data-itemId="${item.id}" data-itemCategory="${item.category}" data-itemName="${item.name}" data-itemPrice="${item.price}"  data-itemNamejap="${item.namejap}" data-itemImage="${item.image}">+</button>
                  	</div>
               	</div>
            </div>
          `;
			dataDisplay.appendChild(dataElement);
		});
	};

	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
	displayItem(cartItems);
});


// Reserved Items
document.addEventListener('DOMContentLoaded', function () {
    const displayItem = (items) => {
        const dataDisplay = document.getElementById('reserved-items');
        dataDisplay.innerHTML = '';

        if (items.length === 0) {
            dataDisplay.textContent = 'No orders yet!';
            return;
        }

        const uniqueItems = [];
        items.forEach((item) => {
            const existingItem = uniqueItems.find((uniqueItem) => uniqueItem.id === item.id);
            if (existingItem) {
                existingItem.quantity += item.quantity;
            } else {
                uniqueItems.push({ ...item });
            }
        });

        uniqueItems.forEach((item) => {
            const dataElement = document.createElement('div');
            dataElement.innerHTML = `<p>${item.quantity}x ${item.name} (${item.category})</p>`;
            dataDisplay.appendChild(dataElement);
        });

        const totalPrice = uniqueItems.reduce((total, item) => total + parseFloat(item.price) * item.quantity, 0);
        const totalPriceElement = document.createElement('div');
        totalPriceElement.innerHTML = `<p class="price">Total Price: PHP ${totalPrice.toFixed(2)}</p>`;
        dataDisplay.appendChild(totalPriceElement);
    };

    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    displayItem(cartItems);

    const form = document.getElementById('reservation_form');
    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            
            const reservedItems = cartItems.map(item => ({
                name: item.name,
                category: item.category,
                quantity: item.quantity,
                price: item.price,
                total_price: (item.quantity * item.price).toFixed(2)
            }));

            const formData = new FormData(form);
            formData.append('reservedItems', JSON.stringify(reservedItems));

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'gmail.php');
            xhr.onload = function () {
                const response = JSON.parse(xhr.responseText);
                if (response.status === "success") {
                    alert(response.message);
                    localStorage.removeItem('cartItems');
                    window.location.href = "index.php"; 
                } else {
                    alert(response.message);
                }
            };
            xhr.send(formData); 
        });
    }
});

// Update Cart Item Quantity
const updateCartItemQuantity = (quantity) => {
	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
	const itemId = localStorage.getItem('id');
	const itemIndex = cartItems.findIndex((item) => item.id === itemId);

	if (itemIndex !== -1) {
		cartItems[itemIndex].quantity = quantity;
		localStorage.setItem('cartItems', JSON.stringify(cartItems));
	}
};

// Plus Button
function plus(button) {
	const itemId = button.getAttribute('data-itemId');
	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
	const item = cartItems.find((item) => item.id === itemId);

	if (item) {
		item.quantity += 1;
		localStorage.setItem('cartItems', JSON.stringify(cartItems));
		const quantityElement = button.parentNode.querySelector('.quantity');
		quantityElement.textContent = item.quantity;
		updateTotalPrice();
		updateCartCount();
	}
}

// Minus Button
function minus(button) {
	const itemId = button.getAttribute('data-itemId');
	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
	const itemIndex = cartItems.findIndex((item) => item.id === itemId);

	if (itemIndex !== -1) {
		if (cartItems[itemIndex] && cartItems[itemIndex].quantity > 1) {
			cartItems[itemIndex].quantity -= 1;
		} else {
			cartItems.splice(itemIndex, 1);
			location.reload();
		}
		localStorage.setItem('cartItems', JSON.stringify(cartItems));
		const quantityElement = button.parentNode.querySelector('.quantity');
		if (cartItems[itemIndex]) {
			quantityElement.textContent = cartItems[itemIndex].quantity;
		} else {
			cartItems.splice(itemId);
			location.reload();
		}
		updateTotalPrice();
		updateCartCount();
	}
}

// Update Total Price
const updateTotalPrice = () => {
	const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
	let totalPrice = 0;

	cartItems.forEach((item) => {
		totalPrice += parseFloat(item.price) * item.quantity;
	});

	const totalPriceElement = document.querySelector('.totalprice');
	totalPriceElement.textContent = `Total Price: PHP ${totalPrice.toFixed(2)}`;
};

updateTotalPrice();

// Reservation
function reservation() {
	location.href = 'reservation.php';
}