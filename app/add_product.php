<?php
require 'db.php';
include 'header.php';
$alert = '';
if (isset($_POST['save_btn'])) {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = (int)($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    if ($name !== '' && $price !== '' && is_numeric($price) && (float)$price >= 0 && $stock >= 0) {
        $query = $pdo->prepare("INSERT INTO Products (Name, Category, Price, StockQuantity, Description) VALUES (?, ?, ?, ?, ?)");
        $query->execute([$name, $category, $price, $stock, $description]);
        $alert = "<div class='alert-success'>New coffee product added! <a href='products.php'>Back to Products</a></div>";
    } else {
        $alert = "<div class='alert-error'>Enter a product name, a valid price, and a non-negative stock quantity.</div>";
    }
}
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
<h2>Add New Coffee Product</h2><a href="products.php" class="btn">← Back</a></div>
<?php echo $alert; ?>
<form method="POST">
<div class="form-group"><label>Coffee Name *</label><input type="text" name="name" required></div>
<div class="form-group"><label>Category</label><input type="text" name="category"></div>
<div class="form-group"><label>Price (SAR) *</label><input type="number" step="0.01" min="0" name="price" required></div>
<div class="form-group"><label>Stock Quantity (Bags)</label><input type="number" min="0" name="stock" value="20" required></div>
<div class="form-group"><label>Description / Roast Notes</label><textarea name="description" rows="3"></textarea></div>
<button type="submit" name="save_btn" class="btn">Save</button>
</form>
<?php include 'footer.php'; ?>
