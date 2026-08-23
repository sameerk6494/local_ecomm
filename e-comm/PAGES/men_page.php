<img src="/product_images/food_products/" alt="">

<?php

$output = "<div class='h-auto p-9 w-[90%] m-auto grid mt-5 rounded-2xl '>
    <div class='mb-5'>
     <h2>Product Name</h2>   
    </div>
    <div class='grid lg:grid-cols-5 md:grid-cols-2 sm:gird-cols-1 gap-5 '>";
$conn = mysqli_connect('localhost','root','1234','e_comm');

$sql= "select * from products where category='mens'";

$result = '';
$result = mysqli_query($conn,$sql);

// if(mysqli_fetch_row($result)>0){
    while($row = mysqli_fetch_assoc($result)){
        $image  = 'data:image/jpeg;base64,'.base64_encode($row['image']);
        $name = $row['name'];
        $pric = $row['price'];
        
       $output.="<div class='h-80 bg-white w-60 p-2 rounded-md hover:scale-105'>
            <div class=''>
                <img src='$image' alt='' class=' h-53 w-full mb-2'>
            </div>
            <div class='font-medium'>
                $name
            </div>
            <div class=''>MRP ₹ $pric </div>
            <div>
            <button class='font-medium text-white bg-sky-600 active:bg-sky-700 w-full h-10 mb-2 cursor-pointer active:scale-95'>ADD TO CART</button>
        </div>
        </div>";
    }
// }

$output.="
    </div>
    </div>
";
echo $output ;


?>