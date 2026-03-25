
<?php
include("../config/db.php");
$product=$_POST['product'];
$qty=$_POST['qty'];
$p=mysqli_query($conn,"SELECT * FROM products WHERE id=$product");
$row=mysqli_fetch_assoc($p);
$total=$row['price']*$qty;
mysqli_query($conn,"INSERT INTO orders(product_id,quantity,total) VALUES($product,$qty,$total)");
mysqli_query($conn,"UPDATE products SET stock=stock-$qty WHERE id=$product");
echo "Order Created | Total: ".$total;
?>
