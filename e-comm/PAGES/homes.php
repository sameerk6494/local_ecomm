
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="image">
        <input type="submit" name="submit">
        <input type="submit" name="ch" id="">
    </form>
</body>
</html>

<?php
$conn = mysqli_connect('localhost','root','1234','e_comm');

if(isset($_POST['submit'])){

   $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
   $sql = "insert into checks(image)value('$image')"; 
   mysqli_query($conn,$sql);
}
if(isset($_POST['ch'])){
    $sql ='select * From checks';
    $result = mysqli_query($conn,$sql);
 
    while($row = mysqli_fetch_array($result)){

    echo '<img src ="data:image/jpeg;base64,'.base64_encode($row['image']).'">';

    }}

?>