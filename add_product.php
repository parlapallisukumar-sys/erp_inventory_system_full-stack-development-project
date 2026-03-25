
<?php
include("../config/db.php");
if(isset($_POST['add'])){
$name=$_POST['name'];
$category=$_POST['category'];
$price=$_POST['price'];
$stock=$_POST['stock'];
$sql="INSERT INTO products(name,category,price,stock)
VALUES('$name','$category','$price','$stock')";
mysqli_query($conn,$sql);
echo "Product Added";
}
?>
<form method="post">
Name <input type="text" name="name"><br>
Category <input type="text" name="category"><br>
Price <input type="text" name="price"><br>
Stock <input type="text" name="stock"><br>
<button name="add">Add Product</button>
</form>
