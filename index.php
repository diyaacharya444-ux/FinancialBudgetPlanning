<?php
include 'db.php';

// Total Income
$incomeQuery = "SELECT SUM(amount) AS totalIncome FROM transactions WHERE type='Income'";
$incomeResult = mysqli_query($conn, $incomeQuery);
$incomeRow = mysqli_fetch_assoc($incomeResult);
$totalIncome = $incomeRow['totalIncome'] ? $incomeRow['totalIncome'] : 0;

// Total Expense
$expenseQuery = "SELECT SUM(amount) AS totalExpense FROM transactions WHERE type='Expense'";
$expenseResult = mysqli_query($conn, $expenseQuery);
$expenseRow = mysqli_fetch_assoc($expenseResult);
$totalExpense = $expenseRow['totalExpense'] ? $expenseRow['totalExpense'] : 0;

// Remaining Balance
$balance = $totalIncome - $totalExpense;

// Recent Transactions
$recent = mysqli_query($conn, "SELECT * FROM transactions ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Financial Budget System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    Financial Budget System
</div>

<nav>
    <a href="index.php">🏠 Dashboard</a>
    <a href="add_transaction.php">➕ Add Budget</a>
    <a href="view_transactions.php">📋 View Transactions</a>
    <a href="logout.php">🚪 Logout</a>
</nav>

<div class="container">

<h2>Dashboard</h2>

<div class="cards">

    <div class="card">
        <h3>💰 Total Income</h3>
        <p style="font-size:28px;font-weight:bold;color:white;">
            Rs. <?php echo number_format($totalIncome,2); ?>
        </p>
    </div>

    <div class="card">
        <h3>💸 Total Expense</h3>
        <p style="font-size:28px;font-weight:bold;color:white;">
            Rs. <?php echo number_format($totalExpense,2); ?>
        </p>
    </div>

    <div class="card">
        <h3>💵 Remaining Balance</h3>
        <p style="font-size:28px;font-weight:bold;color:white;">
            Rs. <?php echo number_format($balance,2); ?>
        </p>
    </div>

</div>

<h2>Recent Transactions</h2>

<table>

<tr>
    <th>ID</th>
    <th>Type</th>
    <th>Category</th>
    <th>Amount</th>
    <th>Date</th>
</tr>

<?php
if(mysqli_num_rows($recent) > 0)
{
    while($row = mysqli_fetch_assoc($recent))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['type']; ?></td>
<td><?php echo $row['category']; ?></td>
<td>Rs. <?php echo number_format($row['amount'],2); ?></td>
<td><?php echo $row['transaction_date']; ?></td>

</tr>

<?php
    }
}
else
{
?>

<tr>
    <td colspan="5">No Transactions Available.</td>
</tr>

<?php
}
?>

</table>

</div>

<div class="footer">

</div>

</body>
</html>