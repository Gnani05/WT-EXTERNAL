
<?php
require_once "config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter valid name and email.";
    } elseif (strlen($password) < 6) {
        $message = "Password must have at least 6 characters.";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = "Email already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hashedPassword]);

            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>

<div class="form-box">
    <h2>Grocery Store Registration</h2>

    <p class="error">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST" onsubmit="return validateRegister()">

        <label>Full Name</label>
        <input type="text" name="name" id="name" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email" required>

        <label>Password</label>
        <input type="password" name="password" id="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password"
               id="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
