<?php
include 'db.php';

if(isset($_POST['save']))
{
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $transaction_date = $_POST['transaction_date'];

    $sql = "INSERT INTO transactions(type, category, amount, description, transaction_date)
            VALUES('$type','$category','$amount','$description','$transaction_date')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
                alert('Transaction Added Successfully!');
                window.location='view_transactions.php';
              </script>";
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Budget </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Header -->
<div class="header">
    Financial Budget System
</div>

<!-- Navigation -->
<nav>
    <a href="index.php">🏠 Dashboard</a>
    <a href="add_transaction.php">➕ Add Budget</a>
    <a href="view_transactions.php">📋 View Transactions</a>
</nav>

<!-- Main Container -->
<div class="container">

<h2>Add New Budget</h2>

<form method="POST">

<label>Transaction Type</label>

<select name="type" required>
    <option value="">Select Type</option>
    <option value="Income">Income</option>
    <option value="Expense">Expense</option>
</select>

<label>Category</label>
<input type="text" name="category" placeholder="Enter Category" required>

<label>Amount (Rs.)</label>
<input type="number" step="0.01" name="amount" placeholder="Enter Amount" required>

<label>Description</label>
<textarea name="description" rows="4" placeholder="Enter Description"></textarea>

<label>Date</label>
<input type="date" name="transaction_date" required>

<br>

<button type="submit" name="save">💾 Save Transaction</button>

</form>

</div>

<!-- Footer -->
<div class="footer">
   
</div>

</body>
</html>