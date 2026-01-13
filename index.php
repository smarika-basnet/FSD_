<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Movie Rating System</h1></header>
    <main>
        <?php 
        $res = $conn->query("SELECT AVG(rating) as avg FROM movies");
        $avg = $res->fetch_assoc()['avg'];
        echo "<h2>Average Rating: " . round($avg, 1) . " / 5</h2>";
        ?>
        <a href="add_movie.php"><button>+ Add New Review</button></a><br><br>

        <table border="1" style="width:100%; text-align:left;">
            <tr>
                <th>Movie</th><th>Rating</th><th>Actions</th>
            </tr>
            <?php
            $reviews = $conn->query("SELECT * FROM movies");
            while($row = $reviews->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['movie_title']}</td>
                    <td>{$row['rating']}</td>
                    <td>
                        <a href='update_movie.php?id={$row['id']}'>Edit</a> | 
                        <a href='delete_movie.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </main>
    <footer>&copy 2026 Movie System</footer>
</body>
</html>