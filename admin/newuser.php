<?php

include "../socialnet/includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = $_POST['password'];

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO account(username, fullname, password)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "sss",
        $username,
        $fullname,
        $hashed_password
    );

    if ($stmt->execute()) {
        $message = "User created successfully";
    } else {
        $message = "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Create User</title>
</head>

<body>

<h2>Create New User</h2>

<form method="POST">

    <label>Username:</label>
    <br>
    <input type="text" name="username" required>
    <br><br>

    <label>Fullname:</label>
    <br>
    <input type="text" name="fullname" required>
    <br><br>

    <label>Password:</label>
    <br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">
        Create User
    </button>

</form>

<p>
    <?php echo $message; ?>
</p>

</body>
</html>
