<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
    <style>
          
        

        body{
            background-color:beige ;
        }
        main{
            display: flexbox;
        }
          .containerr {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-bottom: 20px;        
        }
        
        .image {

            height: 200px;
            object-fit: cover;
              display: block;
          border-radius: 15px;
          width: 400px;
        }
        h2{
           text-align:center;
           font-family:Georgia;
           margin: 30px;
        }
        .pic {
            padding: 60px;
        }
        </style>
</head>
<body>
    <div class="topbar">
        <header>
            <div class="logo">
                <img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"><br/>

                <h4 class="text-shadow">TransGO Express</h4>
            </div>

        </header>
            <nav>
                <div class="logo"><img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"></div>
                <input type="checkbox" id="check">
                <label for="check" class="checkbtn">
                  <i class="fas fa-bars"></i>
                </label>


                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#about-us">About us</a></li>
                    <li><a href="contactus.php">Contact</a></li>
                    <li><a href="blogs.php">Blogs</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                </ul>
            </nav>
        </div>

        <main>

            
        <div class="pic">
            <h2>1.OUTSIDE VIEW</h2>
            <div class="containerr">
                <figure>
                    <img class="image" src="1_49v9TQ_uIskeeLBdLuid-A.jpg" alt="bus 1" >


                </figure>
                <figure>
                    <img class="image" src="84760140_188835372472855_3656595496362835968_n.jpg" alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="DSCF1438-scaled-e1590527631505.jpg" alt="bus 3">

                </figure></div>

            <div class="containerr">
                <figure>
                    <img class="image" src="images.jpeg" alt="bus 1" >


                </figure>
                <figure>
                    <img class="image" src="national-trails-bus-hero-charter-buses-1920w.webp" alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="WhatsApp Image 2024-08-22 at 11.00.56 AM.jpeg" alt="bus 3">

                </figure>

            </div>

            <div class="containerr">
                <figure>
                    <img class="image" src="WhatsApp Image 2024-08-22 at 10.56.06 AM.jpeg" alt="bus 1" >


                </figure>
                <figure>
                    <img class="image" src="WhatsApp Image 2024-08-22 at 11.00.57 AM (1).jpeg" alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="WhatsApp Image 2024-08-22 at 11.00.57 AM.jpeg" alt="bus 3">

                </figure>

            </div>
        </div>
        <div class="pic">
        <h2>2.INSIDE VIEW</h2>
            <div class="containerr">
                <figure>
                    <img class="image" src="360_F_87743794_etIMx0lElFsxnZullUdA1nF5SeNPhF3C.webp" alt="bus 1">


                </figure>
                <figure>
                    <img class="image" src="360_F_218585163_hKijGOfFIkC3Fuo9JgX2sVGv69UKoXmM.webp" alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="IMG-20240828-WA0022.jpg" alt="bus 3">

                </figure>

            </div>

            <div class="containerr">
                <figure>
                    <img class="image" src="IMG-20240828-WA0018.jpg" alt="bus 1">


                </figure>
                <figure>
                    <img class="image" src="IMG-20240828-WA0020.jpg"alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="IMG-20240828-WA0017.jpg" alt="bus 3">

                </figure>

            </div>


            <div class="containerr">
                <figure>
                    <img class="image" src="IMG-20240828-WA0025.jpg" alt="bus 1" >

                </figure>
                <figure>
                    <img class="image" src="IMG-20240828-WA0028.jpg" alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="IMG-20240828-WA0027.jpg" alt="bus 3">

                </figure>

            </div>


            <div class="containerr">
                <figure>
                    <img class="image" src="IMG-20240828-WA0026.jpg" alt="bus 1" >

                </figure>
                <figure>
                    <img class="image" src="IMG-20240828-WA0029.jpg" alt="bus 2">

                </figure>
                <figure>
                    <img class="image" src="WhatsApp Image 2024-08-28 at 10.59.37_93650dc1.jpg"alt="bus 3">

                </figure>

            </div>
        </div>

            </main>

    <footer>
        <div class="footertop">
            <div class="contact-us">
                <h3>Contact Us</h3>
                <!-- Contact details -->
                <div class="phone">
                    <a href="tel:+255689000761"><i class="fas fa-phone-volume"></i>+255689000761</a>
                </div>
                <div class="email">
                    <a href="mailto:isaacshaban54@gmail.com"><i class="fas fa-envelope"></i>isaacshaban54@gmail.com</a>
                </div>
            </div>
            <div class="follow-us">
                <h3>Follow Us</h3>
                <!-- Social media links -->
                <div class="media-icons" style="align-items: center;">
                    <a href="#" class="icon facebook" style="--color: #4267B2" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="icon instagram" style="--color: #E1306C" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="icon tiktok" style="--color: #ff0050" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="icon youtube" style="--color: #b24242" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

             <div class="footerbottom"><p>Copyright &copy; 2025 <br><a href="#">safirinasiweb</a><br>All rights reserved</p></div>

        </footer>


</body>
</html>