
<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $category = trim($_POST["category"]);
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $description = trim($_POST["description"]);

    if ($name === "" || $category === "" ||
        !is_numeric($price) || $price < 0 ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        $quantity < 0) {

        $message = "Please enter valid product details.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO products
            (name, category, price, quantity, description)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $name, $category, $price, $quantity, $description
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="form-box">

    <h2>Add Grocery Product</h2>

    <p class="error">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option>Grains</option>
            <option>Fruits</option>
            <option>Vegetables</option>
            <option>Dairy</option>
            <option>Essentials</option>
            <option>Snacks</option>
        </select>

        <label>Price</label>
        <input type="number" name="price"
               min="0" step="0.01" required>

        <label>Stock Quantity</label>
        <input type="number" name="quantity"
               min="0" step="1" required>

        <label>Description</label>
        <textarea name="description"></textarea>

        <button type="submit">Add Product</button>

    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
