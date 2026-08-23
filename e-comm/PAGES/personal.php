<?php
session_start();


?>




<div class='p-2 grid lg:grid-rows-6 gap-2'>
    <div>
        <h1>User Personal Details</h1>
    </div>
    <div class='grid lg:grid-cols-3 sm:grid-cols-1 w-full gap-2'>
        <div class=''>
            <label for='' class='p-1'>First Name</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full' value="<?php echo $_SESSION['name'] ?>" readonly>
        </div>
        <div>
            <label for='' class='p-1'>Middle Name</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full' readonly>
        </div>
        <div>
            <label for='' class='p-1'>Last Name</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full' readonly>
        </div>
    </div>
    <div class='grid grid-cols-3  sm:grid-cols-1 w-full gap-2'>
        <div class=''>
            <label for='' class='p-1'>Date Of Birth</label>
            <input type='Date' class='border border-gray-400 rounded-sm h-7 w-full'>
        </div>
        <div>
            <label for='' class='p-1'>Country</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full'>
        </div>
        <div>
            <label for='' class='p-1'>State</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full'>
        </div>
    </div>

    <div class='grid grid-cols-3 sm:grid-cols-1 w-full gap-2'>
        <div class=''>
            <label for='' class='p-1'>Phone No</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full' value="<?php echo $_SESSION['phone'] ?>" readonly>
        </div>
        <div>
            <label for='' class='p-1'>Gst No</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full'>
        </div>
        <div>
            <label for='' class='p-1'>Gmail Id</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full' value ="<?php echo $_SESSION['gmail'] ?>">
        </div>
    </div>
    <div class=''>
        <div class=''>
            <label for='' class='p-1'>Addreess 1</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full'>
        </div>
    </div>

    <div class=''>
        <div class=''>
            <label for='' class='p-1'>Addreess 1</label>
            <input type='text' class='border border-gray-400 rounded-sm h-7 w-full'>
        </div>
    </div>

</div>
 <!-- <div class='border-b h-7 pl-2'><button id="personals" onclick="sm()" class='active:scale-95 cursor-pointer w-full text-left'>Personal Details</button></div> -->
           