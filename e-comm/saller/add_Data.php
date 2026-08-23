<?php

$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$product_image = addslashes(file_get_contents($_FILES['product_image']['tmp_name']));
$product_category = $_POST['product_categroy'];
    $conn = mysqli_connect('localhost','root','1234','e_comm');

    $sql = "insert into products(name,price,image,category) value('$product_name',$product_price,'$product_image','$product_category')";
    mysqli_query($conn,$sql);
    


?>