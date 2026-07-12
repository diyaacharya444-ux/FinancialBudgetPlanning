<?php
include 'db.php';

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM transactions WHERE id=$id";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
                alert('Transaction Deleted Successfully!');
                window.location='view_transactions.php';
              </script>";
    }
    else
    {
        echo "Error deleting record.";
    }
}
?>