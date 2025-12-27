<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Product Control</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f4f4;
}

nav{
    width:100%;
    height:70px;
    background:goldenrod;
    color:white;
    display:flex;
    align-items:center;
    padding-left:20px;
}

.container{
    display:flex;
    margin:20px;
}

/* left menu */
.menu{
    width:250px;
    background:#ddd;
    padding:15px;
}

.menu h3{
    margin-bottom:10px;
}

.menu button{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:none;
    cursor:pointer;
}

.menu button.active{
    background:goldenrod;
    color:white;
}

/* main */
.main{
    flex:1;
    background:white;
    padding:20px;
    margin-left:20px;
}

/* form */
form{
    margin-bottom:20px;
}

form input{
    width:30%;
    padding:8px;
    margin-right:10px;
}

form button{
    padding:8px 15px;
    background:goldenrod;
    color:white;
    border:none;
    cursor:pointer;
}

/* table */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:goldenrod;
    color:white;
}

.delete{
    background:red;
    color:white;
    border:none;
    padding:5px 10px;
    cursor:pointer;
}
</style>
</head>

<body>

<nav>
    <h2>Admin Dashboard - Product Control</h2>
</nav>

<div class="container">

    <!-- CATEGORY MENU -->
    <div class="menu">
        <h3>Categories</h3>
        <button class="active" onclick="selectCategory('menCloth')">Men Clothes</button>
        <button onclick="selectCategory('femaleCloth')">Female Clothes</button>
        <button onclick="selectCategory('menShoes')">Men Shoes</button>
        <button onclick="selectCategory('femaleShoes')">Female Shoes</button>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h3 id="title">Men Clothes</h3>
        <br>

        <!-- ADD PRODUCT -->
        <form onsubmit="addProduct(event)">
            <input type="text" id="name" placeholder="Product Name" required>
            <input type="number" id="price" placeholder="Price" required>
            <input type="text" id="image" placeholder="Image URL" required>
         </form>

        <!-- PRODUCT LIST -->
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table"></tbody>
        </table>

    </div>
</div>

<script>
let current = "menCloth";

let products = JSON.parse(localStorage.getItem("productsData")) || {
    menCloth: [],
    femaleCloth: [],
    menShoes: [],
    femaleShoes: []
};

function selectCategory(cat){
    current = cat;

    document.querySelectorAll(".menu button")
        .forEach(b => b.classList.remove("active"));

    event.target.classList.add("active");

    document.getElementById("title").innerText =
        event.target.innerText;

    showProducts();
}

function addProduct(e){
    e.preventDefault();

    let product = {
        name: name.value,
        price: price.value,
        image: image.value
    };

    products[current].push(product);
    localStorage.setItem("productsData", JSON.stringify(products));

    e.target.reset();
    showProducts();
}

function showProducts(){
    let table = document.getElementById("table");
    table.innerHTML = "";

    products[current].forEach((p,i)=>{
        table.innerHTML += `
        <tr>
            <td><img src="${p.image}" width="50"></td>
            <td>${p.name}</td>
            <td>$${p.price}</td>
            <td>
                <button class="delete" onclick="removeProduct(${i})">
                    Delete
                </button>
            </td>
        </tr>
        `;
    });
}

function removeProduct(i){
    products[current].splice(i,1);
    localStorage.setItem("productsData", JSON.stringify(products));
    showProducts();
}

showProducts();
</script>

</body>
</html>
