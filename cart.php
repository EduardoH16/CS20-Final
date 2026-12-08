<?php
    // CS20 Final Project: Barnum & Noble
    // cart.php: the Cart page. The cart is kept in a PHP session: $_SESSION["cart"] is book_id => quantity.

    session_start();
    include 'db.php';

    if (!isset($_SESSION["cart"]))
        $_SESSION["cart"] = array();

    // getBook: one book's title, price and stock from the database, null if nonexistent
    function getBook($conn, $bookId) {
        $result = $conn->query("SELECT book_id, title, price, stock FROM books WHERE book_id = " . intval($bookId));
        return $result ? $result->fetch_assoc() : null;
    }

    // setMessage: a message to show once, after the redirect
    function setMessage($type, $text) {
        $_SESSION["message"] = array("type" => $type, "text" => $text);
    }

    // handle a submitted form
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $action = isset($_POST["action"]) ? $_POST["action"] : "";

        if ($action == "add") {
            $book = getBook($conn, $_POST["book_id"]);
            $qty = max(1, intval($_POST["quantity"]));
            if (!$book || $book["stock"] <= 0) {
                setMessage("error", "Sorry, that book is out of stock.");
            }
            else {
                $id = intval($book["book_id"]);
                $inCart = isset($_SESSION["cart"][$id]) ? $_SESSION["cart"][$id] : 0;
                // never put more copies in the cart than the store has
                $newQty = min($inCart + $qty, intval($book["stock"]));
                $_SESSION["cart"][$id] = $newQty;
                if ($newQty < $inCart + $qty)
                    setMessage("error", "We only have " . $book["stock"] . " copies of " . $book["title"] . ", so your cart has " . $newQty . ".");
                else
                    setMessage("success", $book["title"] . " was added to your cart.");
            }
        }
        else if ($action == "update") {
            if (isset($_POST["remove"])) {
                // when a remove button was clicked
                unset($_SESSION["cart"][intval($_POST["remove"])]);
                setMessage("success", "The book was removed from your cart.");
            }
            else if (isset($_POST["qty"])) {
                // new quantity for each book
                foreach ($_POST["qty"] as $bookId => $qty) {
                    $book = getBook($conn, $bookId);
                    $qty = intval($qty);
                    if (!$book || $qty <= 0)
                        unset($_SESSION["cart"][intval($bookId)]);
                    else
                        $_SESSION["cart"][intval($bookId)] = min($qty, intval($book["stock"]));
                }
                setMessage("success", "Your cart was updated.");
            }
        }
        else if ($action == "checkout" && count($_SESSION["cart"]) > 0) {
            // save a copy of the order for the summary, then empty the cart
            $order = array();
            foreach ($_SESSION["cart"] as $bookId => $qty) {
                $result = $conn->query("SELECT title, author, price FROM books WHERE book_id = " . intval($bookId));
                $book = $result ? $result->fetch_assoc() : null;
                if ($book) {
                    $book["quantity"] = intval($qty);
                    $order[] = $book;
                }
            }
            $_SESSION["last_order"] = $order;
            $_SESSION["cart"] = array();
        }

        $conn->close();
        header("Location: order_summary.php");   // order summary page
        exit;
    }

    // the order summary after checkout, shown once
    $order = null;
    if (isset($_SESSION["last_order"])) {
        $order = $_SESSION["last_order"];
        unset($_SESSION["last_order"]);
    }

    // the message from the last action, shown once
    $message = null;
    if (isset($_SESSION["message"])) {
        $message = $_SESSION["message"];
        unset($_SESSION["message"]);
    }

    // get the details of every book in the cart
    $items = array();
    $subtotal = 0;
    if (count($_SESSION["cart"]) > 0) {
        $ids = implode(",", array_map("intval", array_keys($_SESSION["cart"])));
        $result = $conn->query("SELECT book_id, isbn, title, author, price, stock FROM books WHERE book_id IN ($ids) ORDER BY title");
        while ($row = $result->fetch_assoc()) {
            $row["quantity"] = $_SESSION["cart"][$row["book_id"]];
            $row["line_total"] = $row["price"] * $row["quantity"];
            $subtotal += $row["line_total"];
            $items[] = $row;
        }
    }
    $tax = $subtotal * 0.0625;   // sales tax in massachusetts
    $total = $subtotal + $tax;
    $conn->close();
?>
<!--
    Author: Natalie Arai
    CS20 Final Project: Barnum & Noble
    cart.php: builds the cart page
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Cart</title>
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
    <p class="site-title"><a href="index.html">Barnum &amp; Noble</a></p>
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
      <li><a href="index.html">Home</a></li>
      <li><a href="browse.php">Browse Books</a></li>
      <li><a href="events.html">Events</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a href="account.html">My Account</a></li>
      <li><a href="signup.html">Register/Login</a></li>
    </ul>
  </nav>

  <main class="books-page">
    <h1>Cart</h1>
    <p class="page-intro">Reserve books online and pick them up at our store. You pay when you pick them up.</p>

    <?php
        if ($message)
            echo "<p class='notice" . ($message["type"] == "error" ? " error" : "") . "'>" . htmlspecialchars($message["text"]) . "</p>";
    ?>

<?php if ($order) { ?>
    <!-- order summary after checkout -->
    <section class="order-summary">
      <h2>Thanks for your order!</h2>
      <p>Here is a summary of your order:</p>
      <ul class="order-items">
      <?php
          $orderSubtotal = 0;
          foreach ($order as $item) {
              $lineTotal = $item["price"] * $item["quantity"];
              $orderSubtotal += $lineTotal;
              echo "<li><span class='item-name'><strong>" . htmlspecialchars($item["title"]) . "</strong> by " .
                   htmlspecialchars($item["author"]);
              if ($item["quantity"] > 1)
                  echo " &times; " . $item["quantity"];
              echo "</span><span>$" . number_format($lineTotal, 2) . "</span></li>";
          }
          $orderTax = $orderSubtotal * 0.0625;
      ?>
      </ul>
      <div class="totals">
        <p><span>Subtotal</span><span>$<?php echo number_format($orderSubtotal, 2); ?></span></p>
        <p><span>Tax (6.25%)</span><span>$<?php echo number_format($orderTax, 2); ?></span></p>
        <p class="grand"><span>Total</span><span>$<?php echo number_format($orderSubtotal + $orderTax, 2); ?></span></p>
      </div>
      <p class="pickup-note"><strong>Pickup:</strong> your books will be at the front desk at 145 Main Street, Medford.
        You pay when you pick them up.</p>
      <p class="happy-reading">Happy reading!</p>
      <div class="order-buttons">
        <a href="browse.php" class="btn">Keep browsing</a>
      </div>
    </section>
<?php if (count($items) == 0) { ?>
    <div class="empty-state">
      <p>Your cart is empty.</p>
      <a href="browse.php" class="btn">Browse books</a>
    </div>
<?php } else { ?>
    <div class="cart-box">
      <form method="post" action="cart.php">
        <input type="hidden" name="action" value="update">
        <table class="cart-table">
          <thead>
            <tr><th>Book</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr>
          </thead>
          <tbody>
          <?php
              foreach ($items as $item) {
                  $id = $item["book_id"];
                  $title = htmlspecialchars($item["title"], ENT_QUOTES);
                  echo "<tr>";
                  // cover, title and author
                  echo "<td class='book-cell'><div class='cart-book'>";
                  echo "<div class='book-cover'><span class='cover-fallback'>$title</span>";
                  echo "<img src='https://covers.openlibrary.org/b/isbn/" . htmlspecialchars($item["isbn"], ENT_QUOTES) . "-S.jpg?default=false' alt='Cover of $title' onerror='this.remove()'></div>";
                  echo "<div><a href='book.php?id=$id'>$title</a><p class='author'>" . htmlspecialchars($item["author"]) . "</p></div>";
                  echo "</div></td>";
                  echo "<td data-label='Price'>$" . number_format($item["price"], 2) . "</td>";
                  // quantity: 1 up to the copies in stock (at most 10); changing it submits the form
                  echo "<td data-label='Quantity'><select name='qty[$id]' aria-label='Quantity of $title' onchange='this.form.submit()'>";
                  for ($q = 1; $q <= max($item["quantity"], min($item["stock"], 10)); $q++)
                      echo "<option value='$q'" . ($q == $item["quantity"] ? " selected" : "") . ">$q</option>";
                  echo "</select></td>";
                  echo "<td data-label='Total'>$" . number_format($item["line_total"], 2) . "</td>";
                  echo "<td><button type='submit' name='remove' value='$id' class='btn btn-light'>Remove</button></td>";
                  echo "</tr>";
              }
          ?>
          </tbody>
        </table>
        <div class="cart-actions">
          <a href="browse.php" class="back-link">&larr; Keep browsing</a>
          <button type="submit" class="btn btn-light">Update cart</button>
        </div>
      </form>

      <div class="cart-summary">
        <p class="pickup-note"><strong>In-store pickup:</strong> after you check out, pick up your books at the front desk
          at 145 Main Street, Medford. You pay when you pick them up.</p>
        <div class="totals">
          <p><span>Subtotal</span><span>$<?php echo number_format($subtotal, 2); ?></span></p>
          <p><span>Tax (6.25%)</span><span>$<?php echo number_format($tax, 2); ?></span></p>
          <p class="grand"><span>Total at pickup</span><span>$<?php echo number_format($total, 2); ?></span></p>
          <form method="post" action="cart.php">
            <input type="hidden" name="action" value="checkout">
            <button type="submit" class="btn">Checkout</button>
          </form>
        </div>
      </div>
    </div>
<?php } ?>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-col">
        <a href="index.html" class="logo" style="font-family: 'Poppins', 'Arial Black', sans-serif; font-weight: 900;">Barnum &amp; Noble</a>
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