<?php
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

/* Search */
$search = "";

if(isset($_GET['search'])) {
    $search = $_GET['search'];
}

/* Pagination */
$limit = 5;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

$start = ($page - 1) * $limit;

/* Count Total Posts */
$countQuery = "
    SELECT COUNT(*) AS total
    FROM posts
    WHERE title LIKE '%$search%'
    OR content LIKE '%$search%'
";

$countResult = $conn->query($countQuery);
$countRow = $countResult->fetch_assoc();

$totalPosts = $countRow['total'];
$totalPages = ceil($totalPosts / $limit);

/* Get Posts */
$sql = "
    SELECT *
    FROM posts
    WHERE title LIKE '%$search%'
    OR content LIKE '%$search%'
    ORDER BY created_at DESC
    LIMIT $start, $limit
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>

<html>
<head>
    <title>My Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>My Blog</h1>

<p>
    Welcome,
    <?php echo $_SESSION['user']; ?>
</p>

<a href="logout.php">Logout</a>
| <a href="create.php">Create New Post</a>

<hr>

<form method="GET">

```
<input
    type="text"
    name="search"
    placeholder="Search posts..."
    value="<?php echo $search; ?>"
>

<button type="submit">
    Search
</button>
```

</form>

<hr>

<?php if($result->num_rows > 0) { ?>

```
<?php while($row = $result->fetch_assoc()) { ?>

    <div class="post">

        <h2>
            <?php echo $row['title']; ?>
        </h2>

        <p>
            <?php echo $row['content']; ?>
        </p>

        <small>
            <?php echo $row['created_at']; ?>
        </small>

        <br><br>

        <a href="edit.php?id=<?php echo $row['id']; ?>">
            Edit
        </a>

        &nbsp;

        <a href="delete.php?id=<?php echo $row['id']; ?>">
            Delete
        </a>

    </div>

<?php } ?>
```

<?php } else { ?>

```
<p>No posts found.</p>
```

<?php } ?>

<hr>

<h3>Pages</h3>

<?php
for($i = 1; $i <= $totalPages; $i++) {
?>

```
<a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
    <?php echo $i; ?>
</a>
```

<?php
}
?>

</body>
</html>
