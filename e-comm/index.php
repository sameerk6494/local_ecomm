<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="/my-project/src/style.css" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>


</head>
<body style="background-color: aliceblue;">
    <form action="" method="post" class=" bg-white lg:w-1/2 rounded-2xl shadow-2x1 p-5 m-auto mt-20 grid gap-3">
       <div class="grid grid-cols-2">
        <div class="flex justify-start">
            <h2 class="font-bold">User Login</h2>
       
        </div>
       <div class="flex justify-end">
    
       <button class="active:scale-95" id="close" name="close" type="button" >x</button>
       
       </div>
    </div>
        <div>
            <label for="">User Type</label>
            
        <select id="usertype" name="usertype" class="w-full rounded-sm h-7 pl-2 outline-0 border-gray-500 border ">
            <option value="Seller">Seller</option>
            <option value="Costumer">Costumer</option>
        </select>
        </div>
        <div>
            <label for="">Full Name</label>
            <input type="text" id="fullname" name="fullname" class="w-full rounded-sm h-7 pl-2 outline-0 border-gray-500 border">
        </div>
        <div>
            <label for="">
            Phone No</label>
            <input type="text" id="phone" name="phone" class="w-full rounded-sm h-7 pl-2 outline-0 border-gray-500 border">
        </div>
        <div>
            <label for="">
            Gmail Id</label>
            <input type="gmail" id="gmail" name="gmail" class="w-full rounded-sm h-7 pl-2 outline-0 border-gray-500 border">
        </div>
        <div>
            <input type="submit" value="Registion Now" name="submit" id="submit" class="bg-sky-400 p-2 rounded-sm  active:scale-95 h-auto">
        </div>
    </form>
</body>
</html>

<?php
    if(isset($_POST['submit'])){
    $user_name = $_POST['fullname'];
    $user_type = htmlspecialchars($_POST['usertype']);
    $user_phone = $_POST['phone'];
    $user_gmail = $_POST['gmail'];

    $db =mysqli_connect('localhost','root','1234','e_comm');
    $sql = "insert into user (user_type,user_fullname,user_phone,gmail) value('$user_type','$user_name','$user_phone','$user_gmail')";
    if(!$db){
    echo "error";
    }

    if(mysqli_query($db,$sql)){
        if($user_type=="Seller"){

        header("Location:sellerpanel.php");
        }else{
            $_SESSION['gmail'] = $user_gmail;
            $_SESSION['phone'] = $user_phone;           
        header("Location:./pages/index.php");

        }    }

    mysqli_close($db);

    }



?>
