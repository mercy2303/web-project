<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
 *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}


nav{
    width:100%;
    height:70px;
    background:goldenrod;
    color:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
}

.logo{
  height: 50px;

}
.search-box{
    display:flex;
    width:45%;
}

.search-box input{
    width:100%;
    padding:10px;
    border:none;
    border-radius:5px 0 0 5px;
}

.search-box button{
    padding:10px 18px;
    background:#ff4500;
    border:none;
    color:white;
    cursor:pointer;
    border-radius:0 5px 5px 0;
}


.profile-container{
    position:relative;
    display:flex;
    align-items:center;
    cursor:pointer;
}

.profile{
    width:45px;
    height:45px;
    border-radius:50%;
    border:2px solid white;
    margin-right:10px;
}

.profile-name{
    font-weight:bold;
}

.dropdown{
    position:absolute;
    right:0;
    top:60px;
    background:white;
    color:black;
    width:150px;
    display:none;
    box-shadow:0 0 5px gray;
    border-radius:5px;
}

.dropdown a{
    display:block;
    padding:10px;
    text-decoration:none;
    color:black;
}

.dropdown a:hover{
    background:#f0f0f0;
}

.profile-container:hover .dropdown{
    display:block;
}

.content{
 width: 100%;
height: 100%;
background-color: white;
margin: 0%; 
display: flex;
}

 .nav{

            display: flex;
            flex-direction: column;
            width:20%;
            height: 500px;
             margin-left: 10px;
            border-radius: 10px;
           
          
           
         }
         
         a{
            text-decoration: none;
         }

aside{ 
            background-color: rgb(222, 214, 214);
           color: white;
            overflow-y: scroll;
            border: 1px solid gray;
            margin: 10px 0px -9px -8px;
            width: 80%;
            height: 96%;
            padding: 0px;
            scrollbar-width: none;
            
          

            }

  
        .cc ul {
            list-style-type: none;
        }

        .cc input[type="checkbox"] {
            display: none;
        }

        .cc label,
        .cc a {
            display: block;
            padding: 10px;
            color: black;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.3s;
            position: relative;
            font-weight: 200;
            font-size: 20px;
            font-style: normal;
            font-family: sans-serif;
        }

        .cc label:hover,
        .cc a:hover {
            background: goldenrod;
        }

        .cc a.active {
            background-color: rgb(176, 166, 166);
            color: white;
            font-weight: bold;
            border-left: 5px solid white;
            margin-left: 5px;
        }

        .cc ul ul a.active {
            background-color: rgb(176, 166, 166);
            border-left: 5px solid white;
        }

        .cc ul ul li a {
            font-size: 0.95em;
            background:rgb(176, 166, 166);
           margin-left: 20px;
        }

        .cc ul ul {
            margin-left: 10x;
          
            max-height: 0;
            overflow: hidden;
            background: rgb(176, 166, 166);
            transition: max-height 0.3s ease;
            margin-left: 20px;
        }

        .cc input[type="checkbox"]:checked+label+ul {
            max-height: 500px;
        }

        .cc label::after {
            content: "▸";
            position: absolute;
          
            right: 20px;
            transition: transform 0.3s;
        }

        .cc input[type="checkbox"]:checked+label::after {
            transform: rotate(90deg);
        }
        
 .main {
            margin-left: 90px;
            padding: 60px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 8px #ccc;
        }

        .card h3 {
            margin-bottom: 10px;
        }
        .card:hover{
            background-color: goldenrod;
        }










footer{
    width:100%;
    background:rgb(94, 85, 85);
    color:white;
    text-align:center;
    padding:20px;
    margin-top:0;
}

  
  

</style>
<body>
    
       <nav>
    <div class="logo">
      <img src="hh.png" width="200px " height="60px" alt="fitly collection logo">
    </div>

    <div class="search-box">
        <input type="text" placeholder="Search products…">
        <button>Search</button>
    </div>

    <div class="profile-container">
        <img src="prof.jpg" class="profile">
        <div class="profile-name">Woyni</div>

        <div class="dropdown">
            <a href="#">Orders</a>
            <a href="#">Settings</a>
            <a href="register.html">Logout</a>
             <a href="#">change passward</a>
        </div>
      
    </div>
</nav>
            <section class="content">
              
                 
<div class="nav">

  <aside>
    <div class="cc">
        
            <ul>
              <li><a href="index.php"home> Home</a></li>
              <li> <a href="dashbord.php">dashbord</a></li>
              <li><a href="about us.php"about us>About us</a></li>
                <li> <a href="contact us.php">Contact us</a></li>
                   <li> <a href="admin-dashibord.php">admin dashbord</a></li>
               <li> 
                <input type="checkbox" id="menu1">
                <label for="menu1">Cloth fashions</label>
            <ul>
                            
              <li><a href="probuct.php" cloths >women's </a></li>
           <li><a href="#" cloths >men's </a></li>
           
            
                            
         </ul>
          </li>
          <li><a href="about us.html"about us> Order</a></li>
           <li>
          <input type="checkbox" id="menu2" >
           <label for="menu2">Shoes fashions</label>
         <ul>
                           
                                
           <li><a href="#" shoes>women's </a></li>
            <li><a href="#" shoes>men's </a></li>
            <li><a href="#" shoes>kid's</a></li>
           <li><a href="#" shoes>sports </a></li>
          </ul>
           </li>
                            
                             
                            
      <li>
           <input type="checkbox" id="menu3" >
             <label for="menu3">Payment</label>
              <ul>
                  <li><a href="#" payment> mobile banking</a></li>
                  <li><a href="#" payment>tele birr</a></li>
                    <li><a href="#" payment>credit card</a></li>
                     <li><a href="#" payment>cash on delivery</a></li>
              </ul>
               </li>
              </div>
                    
             </aside>
               </div>
                    <section >
        <div class="main">
        <h1>Dashboard Overview</h1>
        <br>

        <div class="cards">
            <div class="card">
                <h3>Total Products</h3>
                <p></p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p></p>
            </div>

            <div class="card">
                <h3>Revenue</h3>
                <p></p>
            </div>

            <div class="card">
                <h3>Customers</h3>
                <p></p>
            </div>
        </div>
    </div>
                         </section>
                    </section>

          
       
    
    <footer>
        <div><p>@ COPY right reversed,woldia universty 2015</p></div>
       
    </footer>
    <script>
function logout() {
    window.location.href = "register.php"; // back to registration page
}
</script>
s
</body>
</html>