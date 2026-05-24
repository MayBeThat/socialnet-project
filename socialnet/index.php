<?php

include "includes/auth.php";
include "includes/db.php";

$username = $_SESSION['username'];
$fullname = $_SESSION['fullname'];

$result = $conn->query(
    "SELECT username, fullname
     FROM account
     WHERE username != '$username'"
);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<h2>Home Page</h2>

<p>
    <strong>Username:</strong>
    <?php echo $username; ?>
</p>

<p>
    <strong>Fullname:</strong>
    <?php echo $fullname; ?>
</p>

<h3>Other Users</h3>

<ul>

<?php while($row = $result->fetch_assoc()) { ?>

    <li>

        <a href="profile.php?owner=<?php echo $row['username']; ?>">

            <?php echo $row['fullname']; ?>

        </a>

    </li>

<?php } ?>

</ul>

</body>
</html>
