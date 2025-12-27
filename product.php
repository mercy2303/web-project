
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Clothing Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        header {
            background: goldenrod;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            padding: 20px;
        }

        .product-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 8px #ccc;
            text-align: center;
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-card h3 {
            margin: 10px 0;
        }

        .product-card p {
            font-size: 16px;
            color: goldenrod;
            font-weight: bold;
        }

        .product-card button {
            margin-top: 10px;
            padding: 8px 14px;
            background: goldenrod;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .product-card button:hover {
            background:gold;
        }

        .cart-link {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff4500;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>
    <h1> Female's Shop</h1>
</header>


<a class="cart-link" href="cart.html">Go to Cart 🛒</a>

<div class="product-grid">

   
    <div class="product-card" data-name="Casual T-Shirt" data-price="15">
        <img src="prof.jpg" alt="Casual T-Shirt">
        <h3> T-Shirt</h3>
             <p>$15</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Formal Shirt" data-price="25">
        <img src="photo_2025-11-16_04-00-35.jpg" alt="Formal Shirt">
        <h3>Hoodie</h3>
        <p>$25</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Hoodie" data-price="28">
        <img src="photo_2025-11-16_04-01-47.jpg" alt="Hoodie">
        <h3>Shirt</h3>
        <p>$28</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Sweatshirt" data-price="30">
        <img src="photo_2025-11-16_04-01-18.jpg" alt="Sweatshirt">
        <h3>Sweatshirt</h3>
        <p>$30</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Winter Jacket" data-price="55">
        <img src="pp (1).jpg" alt="Winter Jacket">
        <h3>Winter Shirt</h3>
        <p>$55</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Polo Shirt" data-price="22">
        <img src="lo.jpg" alt="Polo Shirt">
        <h3>Polo Shirt</h3>
        <p>$22</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Blue Jeans" data-price="35">
        <img src="ee.jpg" alt="Blue Jeans">
        <h3>Short Skirt</h3>
        <p>$35</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Slim Fit Pants" data-price="32">
        <img src="uu.jpg" alt="Slim Fit Pants">
        <h3>White Dress</h3>
        <p>$32</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>


<div class="product-card" data-name="Track Pants" data-price="18">
        <img src="ss.jpg" alt="Track Pants">
        <h3>new balance</h3>
        <p>$18</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Cotton Shorts" data-price="14">
        <img src="https://via.placeholder.com/150" alt="">
        <h3></h3>
        <p>$14</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Suit Blazer" data-price="65">
        <img src="https://via.placeholder.com/150" alt="">
        <h3></h3>
        <p>$65</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

    <div class="product-card" data-name="Mens Vest" data-price="12">
        <img src="https://via.placeholder.com/150" alt="">
        <h3></h3>
        <p>$12</p>
        <button onclick="addToCart(this)">Add to Cart</button>
    </div>

</div>

<script>
function addToCart(button) {
    const card = button.parentElement;
    const productName = card.dataset.name;
    const productPrice = card.dataset.price;

    let cart = JSON.parse(localStorage.getItem('cart')) || [];

 
    cart.push({ name: productName, price: productPrice });
    localStorage.setItem('cart', JSON.stringify(cart));

    alert(${productName} added to cart!);
}
</script>

</body>
</html>