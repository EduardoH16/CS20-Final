/*
    CS20 Final Project: Barnum & Noble
    Author: Natalie Arai
    book.js: on the book details page, gets edition details from the open library api and loads "More by this author" / "More in this genre" from the database
*/

// loadEditionInfo: asks the api about this isbn and shows what it finds
function loadEditionInfo() {
    var box = document.getElementById("edition-info");
    if (!box)
        return;
    var isbn = box.dataset.isbn;
    var heading = "<h2>About this edition</h2>";

    fetch("https://openlibrary.org/api/books?bibkeys=ISBN:" + isbn + "&format=json&jscmd=data")
        .then(res => res.json())
        .then(data => {
            var info = data["ISBN:" + isbn];   // the API returns {} if it doesn't know the ISBN
            if (!info) {
                box.innerHTML = heading + "<p>No extra details are available for this edition.</p>";
                return;
            }
            var rows = "";
            if (info.publish_date)
                rows += "<dt>Published</dt><dd>" + escapeText(info.publish_date) + "</dd>";
            if (info.publishers)
                rows += "<dt>Publisher</dt><dd>" + escapeText(info.publishers.map(p => p.name).join(", ")) + "</dd>";
            if (info.number_of_pages)
                rows += "<dt>Pages</dt><dd>" + info.number_of_pages + "</dd>";
            if (info.subjects)
                rows += "<dt>Subjects</dt><dd>" + escapeText(info.subjects.slice(0, 5).map(s => s.name).join(", ")) + "</dd>";
            rows += "<dt>ISBN</dt><dd>" + escapeText(isbn) + "</dd>";

            box.innerHTML = heading + "<dl>" + rows + "</dl>" +
                            "<p class='source-note'>Edition details and cover from the Open Library API.</p>";
        })
        .catch(error => {
            console.log(error);
            box.innerHTML = heading + "<p>Edition details couldn't be loaded right now.</p>";
        });
}

// loadRecommendations: fills a recommendations section with books from search_books.php
function loadRecommendations(sectionId, url) {
    var section = document.getElementById(sectionId);
    if (!section)
        return;
    fetch(url)
        .then(res => res.json())
        .then(books => {
            if (books.length == 0) {
                section.remove();
                return;
            }
            section.querySelector(".book-grid").innerHTML = books.map(createBookCard).join("");
        })
        .catch(error => {
            console.log(error);
            section.remove();
        });
}

// setUpBookPage: runs everything once the page has loaded
function setUpBookPage() {
    loadEditionInfo();

    var byAuthor = document.getElementById("more-by-author");
    if (byAuthor)
        loadRecommendations("more-by-author", "search_books.php?limit=4" +
            "&author=" + encodeURIComponent(byAuthor.dataset.author) +
            "&exclude=" + byAuthor.dataset.exclude);

    // other authors in the same genre, so the two sections don't repeat books
    var inGenre = document.getElementById("more-in-genre");
    if (inGenre)
        loadRecommendations("more-in-genre", "search_books.php?limit=4" +
            "&genre=" + encodeURIComponent(inGenre.dataset.genre) +
            "&exclude_author=" + encodeURIComponent(inGenre.dataset.author) +
            "&exclude=" + inGenre.dataset.exclude);
}

window.addEventListener("load", setUpBookPage);