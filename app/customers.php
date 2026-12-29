<?php
require 'db.php';
include 'header.php';
$alert = '';
if (isset($_POST['delete_id'])) {
    $delete_id = (int) $_POST['delete_id'];
    try {
        $query = $pdo->prepare("DELETE FROM Customers WHERE CustomerID = ?");
        $query->execute([$delete_id]);
        $alert = "<div class='alert-success'>The customer record has been removed.</div>";
    } catch (PDOException $e) {
        $alert = "<div class='alert-error'>Cannot delete this customer because they have existing orders.</div>";
    }
}
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM Customers WHERE 1=1";
$params = [];
if (!empty($search)) {
    $sql .= " AND (Name LIKE ? OR Email LIKE ? OR Phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$query = $pdo->prepare($sql);
$query->execute($params);
$customers = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <h2>Store Customers</h2>
    <a href="add_customer.php" class="btn">+ Add New Customer</a>
</div>
<?php echo $alert; ?>
<form method="GET" style="display:flex;gap:10px;margin-bottom:25px;flex-wrap:wrap;">
    <input type="text" name="search" placeholder="Search by name, email, or phone..." value="<?php echo htmlspecialchars($search); ?>" style="padding:10px 18px;flex:1;border:1px solid #d5c7b5;border-radius:25px;background-color:#FFFAF0;">
    <button type="submit" class="btn">Search</button>
    <a href="customers.php" class="btn" style="background-color:#8d6e63;">Reset</a>
</form>
<table>
<thead><tr><th>ID</th><th>Customer Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Actions</th></tr></thead>
<tbody>
<?php if (count($customers) > 0): foreach ($customers as $customer): ?>
<tr>
<td>#<?php echo $customer['CustomerID']; ?></td>
<td><strong><?php echo htmlspecialchars($customer['Name']); ?></strong></td>
<td><?php echo htmlspecialchars($customer['Email']); ?></td>
<td><?php echo htmlspecialchars($customer['Phone'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($customer['Address'] ?? ''); ?></td>
<td style="display:flex;gap:8px;">
<a href="edit_customer.php?id=<?php echo $customer['CustomerID']; ?>" class="btn">Edit</a>
<form method="POST" action="customers.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this customer?');">
<input type="hidden" name="delete_id" value="<?php echo $customer['CustomerID']; ?>">
<button type="submit" class="btn btn-danger">Remove</button>
</form>
</td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="6" style="text-align:center;padding:20px;color:#6d584c;">No customers found.</td></tr>
<?php endif; ?>
</tbody>
</table>
<?php include 'footer.php'; ?>
