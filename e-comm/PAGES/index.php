
<?php
session_start();
    // $gmail = ['gmail'];

    $conn = mysqli_connect('localhost','root','1234','e_comm');

    $sql = "select * from user where  gmail ='{$_SESSION['gmail']}'";

    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    print_r($row);
    $_SESSION['name'] = $row['user_fullname'];
    echo $_SESSION['gmail'];

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>my-project</title>
    <!--app-head-->
</head>

<body>
    <div class="grid grid-cols-1 lg:grid-cols-12 bg-sky-950 md:h-auto lg:h-14 items-center text-white">
        <div class="h-10 col-span-1 flex md:content-around lg:justify-center bor">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRfKeMBuI1ak1Tn0uti_1IDatuP6mSoPKZoAts4FR6xv_pQJvBfoeffc-0&s=10" alt="" class="h-10 flex justify-center">
        </div>
        <div class=" col-span-1 lg:col-span-11 h-10 flex justify-around font-semibold items-center" style="font-size: small;">
            <button class="cursor-pointer" id="home_page">Home</button>
            <button class="cursor-pointer" id="men_page">Men</button>
            <button class="cursor-pointer" id="women_page">Women</button>
            <button class="cursor-pointer" id="food_page">Food</button>
            <button class="cursor-pointer" id="help_page">Help</button>
            <button class="cursor-pointer" id="account_page">Account</button>
            
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
    </div>
    <div id="content" class="bg-sky-50 w-[95%] m-auto rounded-lg">

    </div>
</body>
    <script src="../js/jqury.js" type="text/javascript"></script>
    <script type="text/javascript" src="../js/main.js">
       
    </script>


</html>
