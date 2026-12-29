<?php
require 'db.php';
include 'header.php';
$message = '';
if (isset($_POST['delete_id'])) {
    $delete_id = (int) $_POST['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM Products WHERE ProductID = ?");
        $stmt->execute([$delete_id]);
        $message = "<div class='alert-success'>Product deleted successfully!</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert-error'>Cannot delete this product because it is linked to existing orders.</div>";
    }
}
$catStmt = $pdo->query("SELECT DISTINCT Category FROM Products WHERE Category IS NOT NULL AND Category != ''");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$sql = "SELECT * FROM Products WHERE 1=1";
$params = [];
if (!empty($search)) {
    $sql .= " AND (Name LIKE ? OR Description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if (!empty($category)) {
    $sql .= " AND Category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY ProductID DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <h2>Coffee Products Inventory</h2>
    <a href="add_product.php" class="btn">+ Add New Coffee</a>
</div>
<?php echo $message; ?>
<form method="GET" style="display:flex;gap:10px;margin-bottom:25px;flex-wrap:wrap;">
    <input type="text" name="search" placeholder="Search by name or description..." value="<?php echo htmlspecialchars($search); ?>" style="padding:10px 18px;flex:2;border:1px solid #d5c7b5;border-radius:25px;background-color:#FFFAF0;">
    <select name="category" style="padding:10px 15px;flex:1;border:1px solid #d5c7b5;border-radius:25px;background-color:#FFFAF0;">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?php echo htmlspecialchars($cat); ?>" <?php if ($category == $cat) echo 'selected'; ?>><?php echo htmlspecialchars($cat); ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Filter</button>
    <a href="products.php" class="btn" style="background-color:#8d6e63;">Reset</a>
</form>
<div class="product-list">
<?php if (count($products) > 0): ?>
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <div class="product-icon">☕</div>
            <div class="product-info">
                <span class="product-badge"><?php echo htmlspecialchars($product['Category']); ?></span>
                <h3><?php echo htmlspecialchars($product['Name']); ?></h3>
                <p style="color:#6d584c;font-size:0.92rem;"><?php echo htmlspecialchars($product['Description']); ?></p>
            </div>
            <div class="product-meta">
                <div class="product-price"><?php echo number_format($product['Price'], 2); ?> SAR</div>
                <div style="font-size:0.85rem;color:#6d584c;margin-top:4px;">In Stock: <strong><?php echo $product['StockQuantity']; ?></strong> bags</div>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="edit_product.php?id=<?php echo $product['ProductID']; ?>" class="btn">Edit</a>
                <form method="POST" action="products.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this coffee product?');">
                    <input type="hidden" name="delete_id" value="<?php echo $product['ProductID']; ?>">
                    <button type="submit" class="btn btn-danger">Remove</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="text-align:center;padding:20px;color:#6d584c;">No coffee products found.</p>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
