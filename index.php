<!--
    Author: Ishaan Srivastava
    CS20 Final Project: Barnum & Noble
    index.php - builds the home page
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="l’éléphante home, bakery hours, Medford donut shop, donut catering, bakery address">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="books.css">
    <script src="script.js" defer></script>
    <!-- internal style sheet -->
        <style>
            .menu-section {
                margin-bottom: 30px;
            }
            .menu-section h2 {
                text-align: center;
                border-bottom: 1px solid #FFC5D3;
                padding-bottom: 8px;
            }
            .order-cta {
                text-align:center;
                background-color: #f7f2ee;
                padding: 25px 20px;
                margin-top: 20px;
            }
            .order-cta h2 {
                margin-top: 0;
            }
            /* menu cards built by card.js */
            .card-grid {
                display: flex; 
                flex-wrap: wrap;
                justify-content: center;
            }
            .menu-card {
                flex: 0 0 325px;
                margin: 12px;
                background-color: #ffffff;
                border: 2px solid #ab9d91;
            }
            /* the mint background shows if a photo is missing */
            .menu-card img {
                display: block;
                width: 100%;
                max-height: 200px;
                background-color: #f7f2ee;
            }
            .menu-card-body {
                padding: 15px 18px 20px;
            }
            /* name on the left, price on the right */
            .menu-card-top {
                display: flex;
                justify-content: space-between;
                align-items: baseline;
            }
            .menu-card h3 {
                font-size: 1.15em;
            }
            .menu-card .price {
                margin-left: 12px;
                font-weight: bold;
                color: #9B6A6C;
            }
            .menu-card p {
                margin: 8px 0 0;
            }
            .seasonal-tag {
                display: inline-block;
                margin-bottom: 8px;
                padding: 2px 10px;
                font-size: 0.8em;
                background-color: #f8e9dc;
            }
            /* seasonal cards will wrap like the menu page */
            #seasonal-list {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                align-items: flex-start;
                width: 100%;
                max-width: 1100px;
                min-height: 0;
                margin: 0 auto;
            }
            .section2 {
                padding-bottom: 80px;
                background-color: #907e6c;
            }
        </style>
</head>
<body>
    <div class="wrapper">
        <!-- header -->
  <header class="site-header">
    <p class="site-title"><a href="index.php">Barnum & Noble</a></p>
    <button class="menu-toggle" type="button">
      <span class="menu-toggle__bar"></span>
      <span class="menu-toggle__bar"></span>
      <span class="menu-toggle__bar"></span>
    </button>
  </header>

  <div class="menu-overlay"></div>

  <!-- hamburger menu -->
  <nav class="menu-panel" id="menu-panel">
    <div class="menu-panel__top">
      <button class="menu-close" type="button">&times;</button>
    </div>
    <ul class="menu-list">
      <li><a href="index.php">Home</a></li>
      <li><a href="browse.php">Browse Books</a></li>
      <li><a href="events.php">Events</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a href="account.html">My Account</a></li>
      <li><a href="signup.html">Register/Login</a></li>
    </ul>
  </nav>
        <div class="hero">
            <h1>Barnum & Noble</h1>
        </div>
        <div class="section">
            <h2> To Read or Not to Read... </h2>
            <p>
                With the invention of modern tablets and smartphones, interest in reading is at an all time low. We believe that literature is an essential and irreplaceable art form and have made it our mission to keep it alive.
            </p>
        </div>
        <div class="section2">
            <h2>Featured Novels</h2>
<<<<<<< HEAD:index.html
            <!-- <div class="Products" id="seasonal-list"> -->
            <div><h2>coming soon!</h2></div>
                
            </div>
        
        <div class="section3">
            <h2>Thirsty for Knowledge?</h2>
            <a href="browse.html" class="More">Click here to browse our collections</a>
=======
            <!-- featured.js fills this with the books marked featured in the database -->
            <div class="books-page featured-books">
                <div id="featured-books" class="book-grid">
                    <p class="empty-state">Loading featured books...</p>
                </div>
            </div>
            <a href="browse.php" class="More">View more books</a>
        </div>
        
        <div class="section3">
            <h2>Thirsty for Knowledge?</h2>
            <a href="browse.php" class="More">Click here to browse our collections</a>
>>>>>>> 20a674490acb9dde7ed193c9dae6e89a52f98e61:index.php
        </div>

    </div>
    <!-- footer (same on every page) -->
    <footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col">
            <a href="index.php" class="logo" style="font-family: 'Poppins', 'Arial Black', sans-serif; font-weight: 900;">Barnum &amp; Noble</a>
            <p>An independent neighborhood bookstore in Medford with hand-picked new and used books, staff recommendations, and quiet corners to read in.</p>
        </div>
        <div class="footer-col">
            <h2>Visit</h2>
            <p>145 Main Street<br>Medford, MA 02155</p>
            <p>Mon - Sat: 10 am - 8 pm<br>Sun: 11 am - 6 pm</p>
        </div>
        <div class="footer-col">
            <h2>Get in touch</h2>
            <p>(123) 456-7890<br><a href="mailto:hello@barnumandnoble.com">hello@barnumandnoble.com</a></p>
        </div>
    </div>
    <p class="copyright">&copy; <span id="year">2026</span> Barnum &amp; Noble</p>
    </footer>
        
    <!-- for featured books, book_card.js must load before featured.js -->
    <script src="book_card.js"></script>
    <script src="featured.js"></script>
    
</body>
</html>