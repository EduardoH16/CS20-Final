<?php
    // CS20 Final Project: Barnum & Noble
    // Author: Natalie Arai
    // search_books.php: returns books from the database as JSON
    include 'db.php';

    $where = array(); // each condition added here and then joined with AND
    if (isset($_GET["q"]) && trim($_GET["q"]) != "") {
        $q = $conn->real_escape_string(trim($_GET["q"]));
        $where[] = "(title LIKE '%$q%' OR author LIKE '%$q%' OR isbn = '$q')";
    }
    if (isset($_GET["genre"]) && $_GET["genre"] != "") {
        $genre = $conn->real_escape_string($_GET["genre"]);
        $where[] = "genre = '$genre'";
    }
    if (isset($_GET["author"]) && $_GET["author"] != "") {
        $author = $conn->real_escape_string($_GET["author"]);
        $where[] = "author = '$author'";
    }
    if (isset($_GET["exclude"])) {
        $where[] = "book_id <> " . intval($_GET["exclude"]);
    }
    if (isset($_GET["exclude_author"]) && $_GET["exclude_author"] != "") {
        $otherAuthor = $conn->real_escape_string($_GET["exclude_author"]);
        $where[] = "author <> '$otherAuthor'";
    }
    // only the books marked as featured for the home page
    if (isset($_GET["featured"]) && $_GET["featured"] == "1") {
        $where[] = "featured = 1";
    }

    $sql = "SELECT book_id, isbn, title, author, genre, type, price, stock, featured FROM books";
    if (count($where) > 0)
        $sql .= " WHERE " . implode(" AND ", $where);
    $sql .= " ORDER BY title";
    if (isset($_GET["limit"]))
        $sql .= " LIMIT " . intval($_GET["limit"]);

    $books = array();
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc())
            $books[] = $row;
    }
    $conn->close();

    // send the array of books back as JSON
    header("Content-Type: application/json");
    echo json_encode($books);
?>