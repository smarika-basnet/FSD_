<?php 
include 'db.php'; 
if(isset($_POST['submit'])) {
    $name = $_POST['name']; $email = $_POST['email']; 
    $title = $_POST['title']; $rating = $_POST['rating']; $comment = $_POST['comment'];

    $dup = $conn->query("SELECT * FROM movies WHERE reviewer_name='$name' AND movie_title='$title'");
    
    if($rating < 1 || $rating > 5) { $msg = "Rating 1-5 only!"; }
    elseif(strlen($comment) < 15) { $msg = "Comment too short (min 15)!"; }
    elseif($dup->num_rows > 0) { $msg = "Duplicate review!"; }
    else {
        $conn->query("INSERT INTO movies (reviewer_name, email, movie_title, rating, comment) VALUES ('$name', '$email', '$title', '$rating', '$comment')");
        header("location: index.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <header><h2>Add Movie Review</h2></header>
    <main>
        <p style="color:red;"><?php echo @$msg; ?></p>
        <form method="POST">
            <label>Reviewer Name</label>
            <input name="name" required>
            <label>Email</label>
            <input name="email" type="email" required>
            <label>Movie Title</label>
            <input name="title" required>
            <label>Rating (1-5)</label>
            <input name="rating" type="number" required>
            <label>Comment</label>
            <textarea name="comment" rows="4"></textarea>
            <button name="submit">Submit Review</button>
        </form>
        <br><a href="index.php">Back to Home</a>
    </main>
</body>
</html>