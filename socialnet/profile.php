<?php

include "includes/auth.php";
include "includes/db.php";

if (isset($_GET['owner'])) {

    $owner = $_GET['owner'];

} else {

    $owner = $_SESSION['username'];

}

$stmt = $conn->prepare(
    "SELECT username, fullname, description
     FROM account
     WHERE username=?"
);

$stmt->bind_param("s", $owner);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Profile</title>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<h2>Profile Page</h2>

<p>
    <strong>Owner:</strong>
    <?php echo $user['username']; ?>
</p>

<p>
    <strong>Fullname:</strong>
    <?php echo $user['fullname']; ?>
</p>

<h3>Description</h3>

<p>
    <?php echo nl2br($user['description']); ?>
</p>

</body>
</html>
