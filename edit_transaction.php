<?php
include 'db.php';

// Get transaction ID
$id = $_GET['id'];

// Fetch existing data
$sql = "SELECT * FROM transactions WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Update transaction
if(isset($_POST['update']))
{
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $transaction_date = $_POST['transaction_date'];

    $update = "UPDATE transactions SET
                type='$type',
                category='$category',
                amount='$amount',
                description='$description',
                transaction_date='$transaction_date'
                WHERE id=$id";

    if(mysqli_query($conn, $update))
    {
        echo "<script>
                alert('Transaction Updated Successfully!');
                window.location='view_transactions.php';
              </script>";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    Financial Budget System
</div>

<nav>
    <a href="index.php">🏠 Dashboard</a>
    <a href="add_transaction.php">➕ Add Transaction</a>
    <a href="view_transactions.php">📋 View Transactions</a>
</nav>

<div class="container">

<h2>Edit Transaction</h2>

<form method="POST">

<label>Transaction Type</label>

<select name="type" required>
    <option value="Income" <?php if($row['type']=="Income") echo "selected"; ?>>Income</option>
    <option value="Expense" <?php if($row['type']=="Expense") echo "selected"; ?>>Expense</option>
</select>

<label>Category</label>
<input type="text" name="category" value="<?php echo $row['category']; ?>" required>

<label>Amount (Rs.)</label>
<input type="number" step="0.01" name="amount" value="<?php echo $row['amount']; ?>" required>

<label>Description</label>
<textarea name="description" rows="4"><?php echo $row['description']; ?></textarea>

<label>Date</label>
<input type="date" name="transaction_date" value="<?php echo $row['transaction_date']; ?>" required>

<br>

<button type="submit" name="update">💾 Update Transaction</button>

</form>

</div>

<div class="footer">
   
</div>

</body>
</html>