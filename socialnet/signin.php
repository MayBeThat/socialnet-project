<?php

session_start();

include "includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM account WHERE username=?"
    );

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['id'] = $user['id'];

            header("Location: index.php");
            exit();

        } else {

            $message = "Invalid password";

        }

    } else {

        $message = "User not found";

    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Sign In</title>
</head>

<body>

<h2>Sign In</h2>

<form method="POST">

    <label>Username:</label>
    <br>
    <input type="text" name="username" required>
    <br><br>

    <label>Password:</label>
    <br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">
        Sign In
    </button>

</form>

<p>
    <?php echo $message; ?>
</p>

</body>
</html>
