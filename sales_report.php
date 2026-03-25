
<?php
include("../config/db.php");
$result=mysqli_query($conn,"SELECT * FROM orders");
echo "<h2>Sales Report</h2>";
echo "<table border=1>";
echo "<tr><th>ID</th><th>Product ID</th><th>Quantity</th><th>Total</th><th>Date</th></tr>";
while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['id']."</td>
<td>".$row['product_id']."</td>
<td>".$row['quantity']."</td>
<td>".$row['total']."</td>
<td>".$row['order_date']."</td>
</tr>";
}
echo "</table>";
?>
