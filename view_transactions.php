<?php
include 'db.php';

$sql = "SELECT * FROM transactions ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$totalTransactions = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Transactions | Financial Budget System</title>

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
</nav>

<div class="container">

    <h2>All Transactions</h2>

    <p style="text-align:center; margin-bottom:20px;">
        <strong>Total Transactions :</strong> <?php echo $totalTransactions; ?>
    </p>

    <div style="text-align:right; margin-bottom:15px;">
        <a href="add_transaction.php">
            <button>➕ Add New Transaction</button>
        </a>
    </div>

    <table>

        <thead>
            <tr>
                <th>S.N.</th>
                <th>Type</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php

        if(mysqli_num_rows($result) > 0)
        {
            $sn = 1;

            while($row = mysqli_fetch_assoc($result))
            {
        ?>

        <tr>

            <td><?php echo $sn++; ?></td>

            <td>

                <?php
                if($row['type']=="Income")
                {
                    echo "<span style='background:#198754;color:white;padding:5px 10px;border-radius:5px;'>Income</span>";
                }
                else
                {
                    echo "<span style='background:#dc3545;color:white;padding:5px 10px;border-radius:5px;'>Expense</span>";
                }
                ?>

            </td>

            <td><?php echo htmlspecialchars($row['category']); ?></td>

            <td><strong>Rs. <?php echo number_format($row['amount'],2); ?></strong></td>

            <td><?php echo htmlspecialchars($row['description']); ?></td>

            <td><?php echo $row['transaction_date']; ?></td>

            <td>

                <a class="action-btn"
                href="edit_transaction.php?id=<?php echo $row['id']; ?>">
                ✏️ Edit
                </a>

                |

                <a class="action-btn delete"
                href="delete_transaction.php?id=<?php echo $row['id']; ?>"
                onclick="return confirmDelete();">
                🗑 Delete
                </a>

            </td>

        </tr>

        <?php
            }
        }
        else
        {
        ?>

        <tr>

            <td colspan="7">

                <br>
                No Transactions Found.
                <br><br>

            </td>

        </tr>

        <?php
        }
        ?>

        </tbody>

    </table>

</div>

<div class="footer">

    

</div>

<script src="script.js"></script>

</body>
</html>