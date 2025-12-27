 <html>
 
 <head>
    <style>
        
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}
   
    aside{ 
            background-color: rgb(222, 214, 214);
           color: white;
            overflow-y: scroll;
            border: 1px solid gray;
            margin: 10px 0px -9px -8px;
            width: 200px;
            height: 500px;
            padding: 0px;
            scrollbar-width: none;

            }

  
        .cc ul {
            list-style-type: none;
        }

        .cc input[type="checkbox"] {
            display: none;
        }
        .cc label{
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
        

        </style>
 </head>
 <body>
    
 
 <aside>
    <div class="cc">
        
            <ul>
              <li><a href="index.html"home> Home</a></li>
              <li> <a href="dashbord.html">dashbord</a></li>
              <li><a href="about.html"about us>About us</a></li>
                <li> <a href="contact.html">Contact us</a></li>
                   <li> <a href="product.html">product</a></li>
               <li> 
                <input type="checkbox" id="menu1">
                <label for="menu1">Cloth fashions</label>
            <ul>
                            
              <li><a href="#" cloths >women's </a></li>
           <li><a href="#" cloths >men's </a></li>
            <li><a href="#" cloths>kid's </a></li>
            
                            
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

             </body>

             </html>