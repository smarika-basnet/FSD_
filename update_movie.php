<?php 
include 'db.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM movies WHERE id=$id");
$row = $res->fetch_assoc();

if(isset($_POST['update'])) {
    $title = $_POST['title']; $rating = $_POST['rating']; $comment = $_POST['comment'];
    $conn->query("UPDATE movies SET movie_title='$title', rating='$rating', comment='$comment' WHERE id=$id");
    header("location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <header><h2>Edit Review</h2></header>
    <main>
        <form method="POST">
            <label>Movie Title</label>
            <input name="title" value="<?php echo $row['movie_title']; ?>">
            <label>Rating</label>
            <input name="rating" type="number" value="<?php echo $row['rating']; ?>">
            <label>Comment</label>
            <textarea name="comment"><?php echo $row['comment']; ?></textarea>
            <button name="update">Update Review</button>
        </form>
    </main>
</body>
</html>