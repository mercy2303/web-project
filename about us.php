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

/* PROFILE ICON WITH NAME */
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
            color: black; 
            overflow-y: scroll;
              scrollbar-width: none;
            border: 1px solid gray;
             margin: 10px 0px -9px -8px;
            width: 200px;
            height: 500px;
            padding: 0px;
            }

  
        .cc ul {
            list-style-type: none;
        }

        .cc input[type="checkbox"] {
            display: none;
        }
        .cc lable{
            font-weight: bold;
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 200;
        }

        .cc label:hover,
        .cc a:hover {
            background: goldenrod;
        }

        .cc a.active {
            background-color: white;
            color: #fff;
            font-weight: bold;
            border-left: 5px solid wheat;
        }

        .cc ul ul a.active {
            background-color: white;
            border-left: 5px solid wheat;
        }

        .cc ul ul li a {
            font-size: 0.95em;
            background:white;
        }

        .cc ul ul {
            margin-left: 10x;
            max-height: 0;
            overflow: hidden;
            background: white;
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
        




.bb{
 width: 1050px;
  height: 500px;
    margin: 10px 0px 10px ;
    text-align: center;
    font-size: large;
    font-style: italic;
    background:lightgray;
   
    color:black;

}

 .bb p{
    margin-top: 20px;
 } 
.bb h{
    font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
}



footer{
    width:100%;
    background:black;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:0;
}
  
  

</style>
<body>
    
       <nav>
    <div class="logo">
      <img src="hh.jpg" width="200px " height="60px" alt="fitly collection logo">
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
            <a href="#">Logout</a>
        </div>
    </div>
</nav>
            <section class="content">
              
               
<div class="nav">

  <aside>
    <div class="cc">
        
            <ul>
              <li><a href="index.php"home> Home</a></li>
              <li><a href="about us.php"about us>About us</a></li>
                <li> <a href="contact us.php">Contact us</a></li>
                <li> <a href="dashibord.php">user-dashbord</a></li>
                  <li> <a href="admin-dashibord.php">admin dashbord</a></li>
               <li> 
                <input type="checkbox" id="menu1">
                <label for="menu1">Cloth fashions</label>
            <ul>
                            
              <li><a href="product.php" cloths >women's </a></li>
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
                      <div class="bb">
                
                          <h1> FITLIY BRAND NEW COLLECTION</h1>
                       
<p>wellcome to fitly collection,your trusted online destination for stylish clothes and quality shoes.we're passionate about bring you the latest fashion that fits our lifestyle from comfortable everyday wear to elegant looks for special occastion</p>
  <p>our goal is simple to make online shopping for cloths and shoes easy,secure, reliable delivery, flexible return options,and dedicated customer srvice </p>
  <p>thank you for choosing fitly collection</p>                         
                        </div>
    
                         </section>
                    </section>

          
       
    
    <footer>
        <div><p>@ COPY right reversed,woldia universty 2015</p></div>
    </footer>
</body>
</html>