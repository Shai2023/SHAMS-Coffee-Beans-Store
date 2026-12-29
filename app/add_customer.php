<?php
require 'db.php';
include 'header.php';
$alert = '';
if (isset($_POST['save_btn'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($name === '' || $email === '') {
        $alert = "<div class='alert-error'>Please fill in the required fields.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $alert = "<div class='alert-error'>Please enter a valid email address.</div>";
    } else {
        try {
            $query = $pdo->prepare("INSERT INTO Customers (Name, Email, Phone, Address) VALUES (?, ?, ?, ?)");
            $query->execute([$name, $email, $phone, $address]);
            $alert = "<div class='alert-success'>New customer added successfully! <a href='customers.php'>Back to Customers</a></div>";
        } catch (PDOException $e) {
            $alert = (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062)
                ? "<div class='alert-error'>This email is already registered for another customer.</div>"
                : "<div class='alert-error'>Error adding customer. Please try again.</div>";
        }
    }
}
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
<h2>Add New Customer</h2><a href="customers.php" class="btn">← Back to Customers</a></div>
<?php echo $alert; ?>
<form method="POST">
<div class="form-group"><label>Customer Name *</label><input type="text" name="name" required></div>
<div class="form-group"><label>Email Address *</label><input type="email" name="email" required></div>
<div class="form-group"><label>Phone Number</label><input type="text" name="phone"></div>
<div class="form-group"><label>Address / City</label><input type="text" name="address"></div>
<button type="submit" name="save_btn" class="btn">Save</button>
</form>
<?php include 'footer.php'; ?>
