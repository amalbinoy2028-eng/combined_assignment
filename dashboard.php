<?php
session_start();
if (!isset($_SESSION['loggedIn'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FABBIES CATERINGS</title>
<style>
/* GENERAL STYLES */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0;
    background: url('background.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}
h1,h2,h3{margin:10px 0;}
.container{display:flex; gap:20px; flex-wrap:wrap; padding:20px;}
.card{
    background: rgba(255,255,255,0.95);
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover{
    transform: translateY(-5px);
    box-shadow:0 12px 30px rgba(0,0,0,0.3);
}
.menu-item, .cart-item{
    border-radius:8px;
    padding:10px;
    margin-bottom:8px;
    cursor:pointer;
    transition: all 0.2s ease;
}
.menu-item:hover{ background:#ff7f50; color:white; transform: scale(1.02);}
button{
    padding:8px 14px; border:none; border-radius:8px; cursor:pointer;
    transition: all 0.2s ease;
}
.btn{background:#007bff; color:white;}
.btn:hover{background:#0056b3;}
.btn-remove{background:#dc3545; color:white;}
.btn-remove:hover{background:#a71d2a;}
.btn-small{font-size:12px; padding:4px 8px;}
input,textarea,select{width:100%; padding:8px; margin:5px 0; border:1px solid #ccc; border-radius:8px; outline:none;}
input:focus, textarea:focus{border-color:#007bff;}
.flex{display:flex; justify-content:space-between; align-items:center;}
.left{flex:1; min-width:300px;}
.right{flex:1; min-width:300px;}
.scroll{max-height:250px; overflow-y:auto;}
.logout-btn{background:red; color:white; border:none; padding:10px 16px; border-radius:8px; margin-top:10px; cursor:pointer;}
.logout-btn:hover{background:#a71d2a;}
footer{margin-top:20px;}
</style>
</head>
<body>

<div class="card" style="text-align:center; background:rgba(0,0,0,0.6); color:white;">
    <h1>FABBIES CATERINGS & MANAGEMENTS</h1>
    <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
</div>

<div class="container">
<!-- LEFT SIDE -->
<div class="left">
    <div class="card scroll">
        <h2 style="text-align:center; color:#ff7f50;">Veg Menu</h2>
        <div id="vegMenu"></div>
    </div>
    <div class="card scroll">
        <h2 style="text-align:center; color:#ff4500;">Non-Veg Menu</h2>
        <div id="nonVegMenu"></div>
    </div>
    <div class="card scroll">
        <h2 style="text-align:center; color:#32cd32;">Cart</h2>
        <div id="cart"></div>
        <div id="cartTotal"><b>Total: ₹0</b></div>
        <button class="btn" onclick="placeOrder()">PROCEED</button>
    </div>
</div>

<!-- RIGHT SIDE -->
<div class="right">
    <div class="card scroll">
        <h2 style="text-align:center; color:#ff69b4;">Ice Cream Menu</h2>
        <div id="iceCreamMenu"></div>
    </div>

    <div class="card">
        <h2>Food Customization</h2>
        <textarea id="foodCustom" placeholder="Enter customization (less spicy, extra cheese)"></textarea>
    </div>

    <div class="card">
        <h2 style="text-align:center;">Delivery Details</h2>
        <label>Date:</label>
        <input type="date" id="deliveryDate">
        <label>Time:</label>
        <input type="time" id="deliveryTime">
        <label>Location:</label>
        <textarea id="deliveryLocation" placeholder="Enter delivery address"></textarea>
    </div>

    <div class="card">
        <h2 style="text-align:center;">Customer Details</h2>
        <input id="custName" placeholder="Customer Name" />
        <input id="custContact" placeholder="Contact (Phone/Email)" />
        <textarea id="custNotes" placeholder="Notes / Instructions"></textarea>
        <button class="btn" onclick="placeOrder()">Place Order</button>
    </div>
</div>
</div>

<footer style="text-align:center;">
    <div class="card" style="background:rgba(0,0,0,0.6); color:white;">
        <p><b>Note:</b> Minimum 12 quantity for serve food and maximum up to 2000</p>
        <p>&copy; AMAL BINOY BCA AJCE</p>
        <button class="logout-btn" onclick="logout()">Logout</button>
    </div>
</footer>

<script>
// Menu arrays
const vegMenu = [
    {id:1,name:"Chapathi one set",price:20},
    {id:2,name:"Porotta one set",price:12},
    {id:3,name:"Meals (13 curry)",price:170},
    {id:4,name:"Paneer Curry",price:180},
    {id:5,name:"Dosa (per plate)",price:40},
    {id:6,name:"Veg-Biryani",price:160},
    {id:7,name:"Payasam (10 ltr)",price:5065}
];
const nonVegMenu = [
    {id:8,name:"Chicken Fry",price:150},
    {id:9,name:"Chicken Biryani",price:200},
    {id:10,name:"Beef Capsa",price:250},
    {id:11,name:"Fish Curry",price:180},
    {id:12,name:"Fish Fry",price:170},
    {id:13,name:"Beef Fry",price:220}
];
const iceCreamMenu = [
    {id:101,name:"Vanilla Ice Cream 1box",price:160},
    {id:102,name:"Chocolate Ice Cream 1box",price:170},
    {id:103,name:"Strawberry Ice Cream 1box",price:165},
    {id:104,name:"Butterscotch Ice Cream 1box",price:175}
];
let cart = [];

// Render menus
function renderMenu(menuArray, containerId){
    const div = document.getElementById(containerId);
    div.innerHTML = '';
    menuArray.forEach(item=>{
        div.innerHTML += `<div class="menu-item" onclick="addToCart(${item.id}, '${containerId}')">${item.name} - ₹${item.price}</div>`;
    });
}
renderMenu(vegMenu,'vegMenu');
renderMenu(nonVegMenu,'nonVegMenu');
renderMenu(iceCreamMenu,'iceCreamMenu');

// Cart functions
function renderCart(){
    const cartDiv = document.getElementById('cart');
    cartDiv.innerHTML = '';
    let total = 0;
    cart.forEach(it=>{
        total += it.price*it.qty;
        cartDiv.innerHTML += `
        <div class="cart-item flex">
            <div>${it.name} (₹${it.price} x ${it.qty})</div>
            <div>
                <input type="number" value="${it.qty}" min="1" style="width:50px" onchange="updateQty(${it.id},this.value)">
                <button class="btn-remove btn-small" onclick="removeFromCart(${it.id})">X</button>
            </div>
        </div>`;
    });
    document.getElementById('cartTotal').innerHTML = `<b>Total: ₹${total}</b>`;
}

function addToCart(id, containerId){
    let item;
    if(containerId=='vegMenu') item = vegMenu.find(d=>d.id==id);
    else if(containerId=='nonVegMenu') item = nonVegMenu.find(d=>d.id==id);
    else if(containerId=='iceCreamMenu') item = iceCreamMenu.find(d=>d.id==id);
    const existing = cart.find(c=>c.id==id);
    if(existing) existing.qty++;
    else cart.push({...item, qty:1});
    renderCart();
}

function removeFromCart(id){
    cart = cart.filter(c=>c.id!=id);
    renderCart();
}

function updateQty(id, qty){
    cart = cart.map(c=>c.id==id?{...c, qty:parseInt(qty)}:c);
    renderCart();
}

function placeOrder(){
    const name = document.getElementById("custName").value;
    const contact = document.getElementById("custContact").value;
    const notes = document.getElementById("custNotes").value;
    const custom = document.getElementById("foodCustom").value;
    const date = document.getElementById("deliveryDate").value;
    const time = document.getElementById("deliveryTime").value;
    const location = document.getElementById("deliveryLocation").value;

    if(!name || cart.length===0){ alert("Enter name and add items to cart"); return; }

    let orderSummary = `Order Placed!\nCustomer: ${name}\nContact: ${contact}\nItems: ${cart.map(i=>i.name+" x"+i.qty).join(", ")}\nCustomization: ${custom}\nDelivery: ${date} at ${time}, ${location}\nNotes: ${notes}\nTotal: ₹${cart.reduce((s,it)=>s+it.price*it.qty,0)}`;
    alert(orderSummary);

    // Reset
    cart=[]; renderCart();
    document.getElementById("custName").value="";
    document.getElementById("custContact").value="";
    document.getElementById("custNotes").value="";
    document.getElementById("foodCustom").value="";
    document.getElementById("deliveryDate").value="";
    document.getElementById("deliveryTime").value="";
    document.getElementById("deliveryLocation").value="";
}

function logout(){
    window.location.href="logout.php";
}
</script>
</body>
</html>
