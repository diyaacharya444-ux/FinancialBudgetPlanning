<?php
include 'db.php';

$type = $_GET['type'];

$sql = "SELECT * FROM categories
        WHERE type='$type'
        ORDER BY category_name ASC";

$result = mysqli_query($conn,$sql);

echo "<option value=''>Select Category</option>";

while($row=mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['category_id']; ?>">
<?php echo $row['category_name']; ?>
</option>

<?php
}
?>