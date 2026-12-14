<?php
    // CS20 Final Project: Barnum & Noble
    // Author: Natalie Arai
    // browse.php: borwse books page with a search box + type and genre filters
    session_start();
    include 'db.php';

    // list of genres for the genre filter from the database
    $genres = array();
    $result = $conn->query("SELECT DISTINCT genre FROM books ORDER BY genre");
    while ($row = $result->fetch_assoc())
        $genres[] = $row["genre"];
    $conn->close();

    // a search or genre can be passed in the URL
    $startSearch = isset($_GET["q"]) ? $_GET["q"] : "";
    $startGenre = isset($_GET["genre"]) ? $_GET["genre"] : "";
?>
<!--
    Author: Natalie Arai
    CS20 Final Project: Barnum & Noble
    browse.php: builds the browse books page
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Browse Books</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="barnum&noble, bookstore, books, textbooks, shopping">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="books.css">
  <script src="script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <p class="site-title"><a href="index.php">Barnum &amp; Noble</a></p>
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
      <li><a href="account.php">My Account</a></li>
      <?php include 'auth_link.php'; ?>
    </ul>
  </nav>

  <main class="books-page">
    <h1>Browse Books</h1>
    <p class="page-intro">Find your next course textbook or something fun to read. Search by title, author, or ISBN.</p>

    <section class="browse-controls">
      <form class="search-form" id="search-form" action="browse.php" method="get">
        <div class="field">
          <label for="search">Search</label>
          <input type="search" id="search" name="q" placeholder="Title, author, or ISBN"
                 value="<?php echo htmlspecialchars($startSearch); ?>">
        </div>
        <button type="submit" class="btn">Search</button>
      </form>

      <fieldset class="filter-group">
        <legend>Show</legend>
        <div class="pills">
          <input type="radio" name="type" id="type-all" value="all" checked>
          <label for="type-all">All books</label>
          <input type="radio" name="type" id="type-textbook" value="textbook">
          <label for="type-textbook">Textbooks</label>
          <input type="radio" name="type" id="type-casual" value="casual">
          <label for="type-casual">Casual reading</label>
        </div>
      </fieldset>

      <div class="genre-filter">
        <label for="genre">Genre</label>
        <select id="genre" name="genre">
          <option value="">All genres</option>
          <?php
              foreach ($genres as $g) {
                  $selected = ($g == $startGenre) ? " selected" : "";
                  echo "<option value='" . htmlspecialchars($g, ENT_QUOTES) . "'$selected>" . htmlspecialchars($g) . "</option>";
              }
          ?>
        </select>
      </div>
    </section>

    <!-- browse.js fills these in -->
    <p class="result-count" id="result-count">Loading books...</p>
    <div id="book-results" class="book-grid"></div>
  </main>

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

  <!-- we want book_card.js must load before browse.js -->
  <script src="book_card.js"></script>
  <script src="browse.js"></script>
</body>
</html>