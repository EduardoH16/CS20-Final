/*  CS20 Final Project: Barnum & Noble
 *  Author: Natalie Arai
 *  featured.js: fills the Featured Books section on the home page with the books that are marked featured in the database
 */

// loadFeatured: asks search_books.php for the featured books and builds a card for each one
function loadFeatured() {
    var grid = document.getElementById("featured-books");
    if (!grid) 
        return;

    fetch("search_books.php?featured=1&limit=6")
        .then(res => res.json())
        .then(books => {
            if (books.length == 0) {
                grid.innerHTML = "<p class='empty-state'>Check back soon for our featured picks!</p>";
                return;
            }
            grid.innerHTML = books.map(createBookCard).join("");
        })
        .catch(error => {
            console.log(error);
            grid.innerHTML = "<p class='empty-state'>Our featured books didn't load. Please refresh the page.</p>";
        });
}

window.addEventListener("load", loadFeatured);