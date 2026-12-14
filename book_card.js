/*
    CS20 Final Project: Barnum & Noble
    Author: Natalie Arai
    book_card.js: builds the card for one book 
*/

// escapeText: makes text safe to put inside HTML to handle apostrophes, punctuation, etc.
function escapeText(text) {
    return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
                       .replace(/"/g, "&quot;").replace(/'/g, "&#39;");
}

// coverUrl: the api cover image for an isbn (defaults to blank)
function coverUrl(isbn, size) {
    return "https://covers.openlibrary.org/b/isbn/" + isbn + "-" + size + ".jpg?default=false";
}

// coverHtml: the cover image (title behind it in case the cover doesn't load
function coverHtml(book, size) {
    var title = escapeText(book.title);
    return "<div class='book-cover'>" +
           "<span class='cover-fallback'>" + title + "</span>" +
           "<img src='" + coverUrl(book.isbn, size) + "' alt='Cover of " + title + "' loading='lazy' onerror='this.remove()'>" +
           "</div>";
}

// createBookCard: returns the HTML for one book card; clicking the cover or title opens the book's details page; add to cart button posts to cart.php 
function createBookCard(book) {
    var card = "<div class='book-card'>";
    card += "<a class='book-card-link' href='book.php?id=" + book.book_id + "'>";
    card += coverHtml(book, "M");
    card += "<div class='book-card-body'>";
    card += "<div class='card-tags'>";
    card += "<span class='tag'>" + (book.type == "textbook" ? "Textbook" : "Casual reading") + "</span>";
    if (book.featured == 1)
        card += "<span class='tag featured'>Featured</span>";
    card += "</div>";
    card += "<h3>" + escapeText(book.title) + "</h3>";
    card += "<p class='author'>" + escapeText(book.author) + "</p>";
    card += "<span class='price'>$" + Number(book.price).toFixed(2) + "</span>";
    card += "</div></a>";
    card += "<form class='card-cart-form' method='post' action='cart.php'>";
    card += "<input type='hidden' name='action' value='add'>";
    card += "<input type='hidden' name='book_id' value='" + book.book_id + "'>";
    card += "<input type='hidden' name='quantity' value='1'>";
    if (Number(book.stock) > 0)
        card += "<button type='submit' class='btn'>Add to cart</button>";
    else
        card += "<button type='submit' class='btn' disabled>Out of stock</button>";
    card += "</form></div>";
    return card;
}