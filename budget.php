<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

/* Save Budget */
if(isset($_POST['save_budget']))
{
    $month = mysqli_real_escape_string($conn,$_POST['month']);
    $year = mysqli_real_escape_string($conn,$_POST['year']);
    $budget_amount = mysqli_real_escape_string($conn,$_POST['budget_amount']);

    if($budget_amount < 0)
    {
        $budget_amount = 0;
    }

    $check = mysqli_query($conn,"
        SELECT *
        FROM budgets
        WHERE user_id='$user_id'
        AND month='$month'
        AND year='$year'
    ");

    if(mysqli_num_rows($check)>0)
    {
        mysqli_query($conn,"
        UPDATE budgets
        SET budget_amount='$budget_amount'
        WHERE user_id='$user_id'
        AND month='$month'
        AND year='$year'
        ");

        echo "<script>
        alert('Budget Updated Successfully');
        window.location='budget.php';
        </script>";
        exit();
    }
    else
    {
        mysqli_query($conn,"
        INSERT INTO budgets(user_id,month,year,budget_amount)
        VALUES('$user_id','$month','$year','$budget_amount')
        ");

        echo "<script>
        alert('Budget Saved Successfully');
        window.location='budget.php';
        </script>";
        exit();
    }
}

/* Current Month */
$currentMonth = date("F");
$currentYear  = date("Y");

/* Get Budget */
$budgetQuery = mysqli_query($conn,"
SELECT *
FROM budgets
WHERE user_id='$user_id'
AND month='$currentMonth'
AND year='$currentYear'
LIMIT 1
");

$budgetRow = mysqli_fetch_assoc($budgetQuery);

$budget = $budgetRow['budget_amount'] ?? 0;

/* Current Month Expense */
$expenseQuery = mysqli_query($conn,"
SELECT SUM(amount) AS totalExpense
FROM transactions
WHERE user_id='$user_id'
AND type='Expense'
AND MONTH(transaction_date)=MONTH(CURDATE())
AND YEAR(transaction_date)=YEAR(CURDATE())
");

$expenseRow = mysqli_fetch_assoc($expenseQuery);

$totalExpense = $expenseRow['totalExpense'] ?? 0;

/* Remaining */
$remaining = $budget - $totalExpense;

/* Percentage */
if($budget > 0)
{
    $percentage = ($totalExpense/$budget)*100;

    if($percentage > 100)
    {
        $percentage = 100;
    }
}
else
{
    $percentage = 0;
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Monthly Budget | Financial Budget System</title>

<link rel="stylesheet" href="style.css">

<style>

.progress{
    width:100%;
    height:30px;
    background:#ddd;
    border-radius:30px;
    overflow:hidden;
    margin-top:20px;
}

.progress-bar{
    height:100%;
    background:linear-gradient(90deg,#2563eb,#20c997);
    color:#fff;
    text-align:center;
    line-height:30px;
    font-weight:bold;
}

.status{
    margin-top:25px;
    padding:15px;
    border-radius:10px;
    text-align:center;
    font-size:18px;
    font-weight:bold;
}

.good{
    background:#d1fae5;
    color:#166534;
}

.bad{
    background:#fee2e2;
    color:#991b1b;
}

</style>

</head>

<body>

<div class="header">
Financial Budget System
</div>

<nav>

<a href="index.php">🏠 Dashboard</a>

<a href="add_transaction.php">➕ Add Budget</a>

<a href="budget.php">🎯 Monthly Budget</a>

<a href="view_transactions.php">📋 View Transactions</a>

<a href="logout.php">🚪 Logout</a>

</nav>

<div class="container">

<h2>Monthly Budget</h2>

<form method="POST">

<label>Month</label>

<select name="month" required>

<?php

$months=array(
"January","February","March","April",
"May","June","July","August",
"September","October","November","December"
);

foreach($months as $m)
{
?>

<option value="<?php echo $m; ?>"
<?php if($m==$currentMonth) echo "selected"; ?>>

<?php echo $m; ?>

</option>

<?php
}
?>

</select>

<label>Year</label>

<input
type="number"
name="year"
value="<?php echo $currentYear; ?>"
required>

<label>Budget Amount (Rs.)</label>

<input
type="number"
step="0.01"
min="0"
name="budget_amount"
value="<?php echo htmlspecialchars($budget); ?>"
required>

<br>

<button type="submit" name="save_budget">

💾 Save Budget

</button>

</form>

<br>

<div class="cards">

<div class="card">

<h3>🎯 Monthly Budget</h3>

<p style="font-size:28px;font-weight:bold;color:white;">

Rs. <?php echo number_format($budget,2); ?>

</p>

</div>

<div class="card">

<h3>💸 Monthly Expense</h3>

<p style="font-size:28px;font-weight:bold;color:white;">

Rs. <?php echo number_format($totalExpense,2); ?>

</p>

</div>

<div class="card">

<h3>💰 Remaining Budget</h3>

<p style="font-size:28px;font-weight:bold;color:white;">

Rs. <?php echo number_format($remaining,2); ?>

</p>

</div>

</div>

<h2>Budget Usage</h2>

<div class="progress">

<div
class="progress-bar"
style="width:<?php echo $percentage; ?>%;">

<?php echo round($percentage); ?>%

</div>

</div>

<?php

if($remaining >= 0)
{
?>

<div class="status good">

✅ You are within your monthly budget.

</div>

<?php
}
else
{
?>

<div class="status bad">

❌ You have exceeded your monthly budget.

</div>

<?php
}
?>

</div>

<div class="footer">



</div>

</body>

</html>
