
<?php
include("../config/db.php");
$result=mysqli_query($conn,"SELECT * FROM products");
echo "<table border=1>";
echo "<tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th></tr>";
while($row=mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['id']."</td>
<td>".$row['name']."</td>
<td>".$row['category']."</td>
<td>".$row['price']."</td>
<td>".$row['stock']."</td>
</tr>";
}
echo "</table>";
?>
