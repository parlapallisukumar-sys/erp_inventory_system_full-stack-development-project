
<?php
include("../config/db.php");
$products=mysqli_query($conn,"SELECT * FROM products");
?>
<form action="process_order.php" method="post">
Product
<select name="product">
<?php while($p=mysqli_fetch_assoc($products)){ ?>
<option value="<?php echo $p['id']; ?>"><?php echo $p['name']; ?></option>
<?php } ?>
</select>
Quantity
<input type="number" name="qty">
<button>Create Order</button>
</form>
