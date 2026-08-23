<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->

</head>
<body>
<div class="">

</div>    


<form action="" method="post" enctype="multipart/form-data" id="fdata">
        <div>
            <label for="">prodcut Name</label>
            <input type="text" name="product_name" id="product_name">
        </div>
        <div>
            <label for="">Price</label>
            <input type="text" name="product_price" id="product_price">
        </div>
        <div>
            <label for="">Prdocut Image</label>
            <input type="file" name="product_image" id="product_image">
        </div>
        <div>
            <label for="">Category</label>
            <select name="product_categroy" id="product_categroy">
                <option value="mens">Mens</option>
                <option value="women">Women</option>
                <option value="food">Food</option>
            </select>
        </div>
        <img src="" alt="" id="showimage">
        <div><input type="submit" value="submit" name="submit" id="add_seller_data"></div>
    </form>
</body>
</html>
<!-- <script src="../js/jqury.js"></script>
<script>
$('#fdata').on("submit",function(e){
    // e.preventDefault();
    e.preventDefault();
    // let product_name  = $('product_name').val();
    // let product_price  = $('product_price').val();
    // let product_image  = $('product_image').val();
    // let product_category  = $('product_category').val();
    $.ajax({
        url:'add_Data.php',
        type : 'POST',
        data:$(this).serialize(),
        // data : {name : product_name,price :product_price,image:product_image,category:product_image},
        success : function(data){
            if(jQuery.trim(data) == 'ok'){
                toastr.success("succcess fully added");
                $(this).trigger('rest');
            }
        },
        error:function(data){
            toastr.error("erorr found");
        }
    });
  })

</script> -->
<script>
    document.querySelector('#product_image').addEventListener("change",(e) =>{
        console.log('hi');
        document.querySelector('#showimage').src=URL.createObjectURL(e.target.files[0]);
    });


</script>
<?php
    if(isset($_POST['submit'])){

$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$product_image = addslashes(file_get_contents($_FILES['product_image']['tmp_name']));
$product_category = $_POST['product_categroy'];
    $conn = mysqli_connect('localhost','root','1234','e_comm');

    $sql = "insert into products(name,price,image,category) value('$product_name',$product_price,'$product_image','$product_category')";
    mysqli_query($conn,$sql);
    

    }

?>