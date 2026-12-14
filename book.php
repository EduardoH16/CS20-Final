<?php
    // CS20 Final Project: Barnum & Noble
    // Author: Natalie Arai
    // book.php: book details page for one book, chosen with a query string (book.php?id=4)
    session_start();
    include 'db.php';

    $id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
    $result = $conn->query("SELECT * FROM books WHERE book_id = $id");
    $book = $result ? $result->fetch_assoc() : null;   // null when there is no book with that id
    $conn->close();

    if ($book) {
        // make every value safe to put in the html
        $title = htmlspecialchars($book["title"], ENT_QUOTES);
        $author = htmlspecialchars($book["author"], ENT_QUOTES);
        $genre = htmlspecialchars($book["genre"], ENT_QUOTES);
        $isbn = htmlspecialchars($book["isbn"], ENT_QUOTES);
        $description = htmlspecialchars($book["description"]);
        $stock = intval($book["stock"]);
        $typeLabel = ($book["type"] == "textbook") ? "Textbook" : "Casual reading";
    }
?>
<!--
    Author: Natalie Arai
    CS20 Final Project: Barnum & Noble
    book.php: builds the book details page
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?php echo $book ? $title : "Book not found"; ?> | Barnum &amp; Noble</title>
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
    <a href="browse.php" class="btn btn-light back-button">&larr; Back to Browse Books</a>

<?php if (!$book) { ?>
    <h1>Book not found</h1>
    <p class="empty-state">We couldn't find that book. <a href="browse.php">Browse all of our books</a>.</p>
<?php } else { ?>
    <section class="book-detail">
      <!-- cover from the open library (the title shows if there is no cover) -->
      <div class="book-cover">
        <span class="cover-fallback"><?php echo $title; ?></span>
        <img src="https://covers.openlibrary.org/b/isbn/<?php echo $isbn; ?>-L.jpg?default=false"
             alt="Cover of <?php echo $title; ?>" onerror="this.remove()">
      </div>

      <div class="book-info">
        <h1><?php echo $title; ?></h1>
        <p class="author">by <a href="browse.php?q=<?php echo urlencode($book["author"]); ?>"><?php echo $author; ?></a></p>
        <div class="tags">
          <span class="tag"><?php echo $typeLabel; ?></span>
          <span class="tag genre"><?php echo $genre; ?></span>
          <?php if (!empty($book["featured"])) echo "<span class='tag featured'>Featured</span>"; ?>
        </div>

        <p class="big-price">$<?php echo number_format($book["price"], 2); ?></p>
        <?php
            if ($stock == 0)
                echo "<p class='stock low'>Out of stock</p>";
            else if ($stock <= 3)
                echo "<p class='stock low'>Only $stock left in the store</p>";
            else
                echo "<p class='stock'>In stock at our Medford store</p>";
        ?>

        <!-- adds the book to the cart -->
        <form class="add-form" method="post" action="cart.php">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="book_id" value="<?php echo $book["book_id"]; ?>">
          <div>
            <label for="quantity">Quantity</label>
            <select id="quantity" name="quantity" <?php if ($stock == 0) echo "disabled"; ?>>
              <?php
                  // can't add more copies than the store has
                  for ($q = 1; $q <= max(1, min($stock, 10)); $q++)
                      echo "<option value='$q'>$q</option>";
              ?>
            </select>
          </div>
          <button type="submit" class="btn" <?php if ($stock == 0) echo "disabled"; ?>>Add to cart</button>
        </form>

        <p class="description"><?php echo $description; ?></p>

        <!-- book.js fills this in with details from the open library api -->
        <section class="edition-info" id="edition-info" data-isbn="<?php echo $isbn; ?>">
          <h2>About this edition</h2>
          <p>Loading details from Open Library...</p>
        </section>
      </div>
    </section>

    <!-- recommendations from store inventory (book.js loads them from search_books.php) -->
    <section class="recommendations" id="more-by-author"
             data-author="<?php echo $author; ?>" data-exclude="<?php echo $book["book_id"]; ?>">
      <h2>More by <?php echo $author; ?></h2>
      <div class="book-grid"></div>
    </section>

    <section class="recommendations" id="more-in-genre"
             data-genre="<?php echo $genre; ?>" data-author="<?php echo $author; ?>" data-exclude="<?php echo $book["book_id"]; ?>">
      <h2>More in <?php echo $genre; ?></h2>
      <div class="book-grid"></div>
      <a class="see-all" href="browse.php?genre=<?php echo urlencode($book["genre"]); ?>">See all <?php echo $genre; ?> books &rarr;</a>
    </section>
<?php } ?>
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

  <!-- since book_card.js must load before book.js -->
  <script src="book_card.js"></script>
  <script src="book.js"></script>
</body>
</html>