/*  CS20 Final Project: Barnum & Noble
 *  Author: Natalie Arai
 *  browse.js: loads books from search_books.php and recs book from the same genre when nothing matches
 */

var searchResults = []; // every book returned by the last search (before filtering)

// getSelectedType gives all, textbook, or casual from the radio buttons
function getSelectedType() {
    return document.querySelector("input[name='type']:checked").value;
}

// loadBooks: asks the php file for the books that match the search box
function loadBooks() {
    var search = document.getElementById("search").value.trim();
    var url = "search_books.php";
    if (search != "")
        url += "?q=" + encodeURIComponent(search);
    document.getElementById("result-count").textContent = "Loading books...";
    fetch(url)
        .then(res => res.json())
        .then(data => {
            searchResults = data;
            showBooks();
        })
        .catch(error => {
            console.log(error);
            document.getElementById("result-count").textContent = "";
            document.getElementById("book-results").innerHTML = "<p class='empty-state'>The books didn't load. Please refresh the page.</p>";
        });
}

// showBooks: filters the search results by type and genre (builds a card for each book)
function showBooks() {
    var search = document.getElementById("search").value.trim();
    var type = getSelectedType();
    var genre = document.getElementById("genre").value;

    var books = searchResults.filter(book => (type == "all" || book.type == type) && (genre == "" || book.genre == genre));
    if (books.length == 0) {
        showRecommendations(search, genre);
        return;
    }

    var message = "Showing " + books.length + (books.length == 1 ? " book" : " books");
    if (search != "")
        message += " for \"" + search + "\"";
    document.getElementById("result-count").textContent = message;
    document.getElementById("book-results").innerHTML = books.map(createBookCard).join("");
}

// showRecommendations: when nothing matches, so suggest books from the chosen genre
function showRecommendations(search, genre) {
    var url = "search_books.php?limit=4";
    if (genre != "")
        url += "&genre=" + encodeURIComponent(genre);

    fetch(url)
        .then(res => res.json())
        .then(recs => {
            var notFound = (search != "") ? "We couldn't find \"" + escapeText(search) + "\"" : "No books match these filters";
            var heading = (genre != "") ? "Check out these books in " + escapeText(genre) + "!" : "Check out some of our favorites!";
            document.getElementById("result-count").textContent = "";
            document.getElementById("book-results").innerHTML =
                "<div class='empty-state' style='grid-column: 1 / -1;'>" +
                "<p><strong>" + notFound + ".</strong> Try another search, or ask us at the front desk.</p></div>" +
                "<h2 style='grid-column: 1 / -1; margin: 12px 0 0;'>" + heading + "</h2>" +
                recs.map(createBookCard).join("");
        })
        .catch(error => console.log(error));
}

// setUpBrowse: connects the search box and filters and then loads books
function setUpBrowse() {
    document.getElementById("search-form").addEventListener("submit", function (e) {
        e.preventDefault();   // search with fetch instead of reloading the page
        loadBooks();
    });
    // the filters only refilter the books we already have (no new refresh needed)
    document.querySelectorAll("input[name='type']").forEach(radio => radio.addEventListener("change", showBooks));
    document.getElementById("genre").addEventListener("change", showBooks);
    loadBooks();
}

window.addEventListener("load", setUpBrowse);