<?php

include "includes/auth.php";
include "includes/db.php";

$message = "";

$username = $_SESSION['username'];

$stmt = $conn->prepare(
    "SELECT description FROM account WHERE username=?"
);

$stmt->bind_param("s", $username);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$current_description = $user['description'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $description = $_POST['description'];

    $stmt = $conn->prepare(
        "UPDATE account
         SET description=?
         WHERE username=?"
    );

    $stmt->bind_param(
        "ss",
        $description,
        $username
    );

    if ($stmt->execute()) {

        $message = "Profile updated successfully";
        $current_description = $description;

    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Setting</title>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<h2>Setting Page</h2>

<form method="POST">

    <textarea
        name="description"
        rows="10"
        cols="50"
    ><?php echo $current_description; ?></textarea>

    <br><br>

    <button type="submit">
        Save
    </button>

</form>

<p>
    <?php echo $message; ?>
</p>

</body>
</html>
