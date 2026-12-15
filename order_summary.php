<?php
    session_start();

    // Get the order saved from cart.php
    $orderedItems = isset($_SESSION["last_order"]) ? $_SESSION["last_order"] : array();

    // Calculate subtotal
    $subtotal = 0;

    foreach ($orderedItems as $book) {
        $subtotal += floatval($book["price"]) * intval($book["quantity"]);
    }

    // Calculate tax and total
    $tax = $subtotal * 0.0625;
    $orderTotal = $subtotal + $tax;
?>

<!--
    Author: Ishaan Srivastava
    CS20 Final Project: Barnum & Noble
    order_summary.php - displays the completed order
-->

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Order Summary</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="barnum&noble, bookstore, books, shopping">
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
    <h1>Order Summary</h1>

    <p class="page-intro">
      Thanks for shopping with Barnum &amp; Noble!
      Your order is now ready for in store pickup.
    </p>

    <?php if (count($orderedItems) == 0) { ?>

      <div class="empty-state">
        <p>No order found.</p>
        <a href="browse.php" class="btn">Browse books</a>
      </div>

    <?php } else { ?>

      <div class="cart-box">

        <h2>Reserved Books</h2>

        <table class="cart-table">
          <thead>
            <tr>
              <th>Book</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
            </tr>
          </thead>

          <tbody>
            <?php
                foreach ($orderedItems as $book) {
                    $title = htmlspecialchars($book["title"], ENT_QUOTES, 'UTF-8');
                    $author = htmlspecialchars($book["author"], ENT_QUOTES, 'UTF-8');
                    $price = floatval($book["price"]);
                    $qty = intval($book["quantity"]);
                    $itemTotal = $price * $qty;

                    echo "<tr>";

                    // Book title and author
                    echo "<td class='book-cell'>";
                    echo "<div class='cart-book'>";
                    echo "<div>";
                    echo "<strong>$title</strong>";
                    echo "<p class='author'>$author</p>";
                    echo "</div>";
                    echo "</div>";
                    echo "</td>";

                    // Price
                    echo "<td data-label='Price'>$" . number_format($price, 2) . "</td>";

                    // Quantity
                    echo "<td data-label='Quantity'>$qty</td>";

                    // Total
                    echo "<td data-label='Total'>$" . number_format($itemTotal, 2) . "</td>";

                    echo "</tr>";
                }
            ?>
          </tbody>
        </table>

        <div class="cart-summary">

          <p class="pickup-note">
            <strong>In-store pickup:</strong>
            Your books will be available for pickup at the front desk
            at 145 Main Street, Medford. You pay when you pick them up.
          </p>

          <div class="totals">
            <p>
              <span>Subtotal</span>
              <span>$<?php echo number_format($subtotal, 2); ?></span>
            </p>

            <p>
              <span>Tax (6.25%)</span>
              <span>$<?php echo number_format($tax, 2); ?></span>
            </p>

            <p class="grand">
              <span>Total at pickup</span>
              <span>$<?php echo number_format($orderTotal, 2); ?></span>
            </p>

            <a href="browse.php" class="btn">Continue Browsing</a>
          </div>

        </div>
      </div>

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

</body>
</html>
