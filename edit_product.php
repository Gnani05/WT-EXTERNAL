
<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid product ID.");
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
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

        $message = "Enter valid product details.";

    } else {

        $update = $conn->prepare(
            "UPDATE products
             SET name=?, category=?, price=?,
                 quantity=?, description=?
             WHERE id=?"
        );

        $update->execute([
            $name, $category, $price,
            $quantity, $description, $id
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="form-box">

    <h2>Edit Product</h2>

    <p class="error">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Product Name</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($product["name"]); ?>"
               required>

        <label>Category</label>
        <select name="category" required>
            <?php
            $categories = [
                "Grains", "Fruits", "Vegetables",
                "Dairy", "Essentials", "Snacks"
            ];

            foreach ($categories as $category):
            ?>
                <option value="<?php echo $category; ?>"
                    <?php echo $product["category"] == $category
                        ? "selected" : ""; ?>>
                    <?php echo $category; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Price</label>
        <input type="number" name="price"
               min="0" step="0.01"
               value="<?php echo $product["price"]; ?>" required>

        <label>Quantity</label>
        <input type="number" name="quantity"
               min="0" step="1"
               value="<?php echo $product["quantity"]; ?>" required>

        <label>Description</label>
        <textarea name="description"><?php
            echo htmlspecialchars($product["description"] ?? "");
        ?></textarea>

        <button type="submit">Update Product</button>

    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
