<?php
include("../config/db.php");

if(isset($_POST["add-students"])) {

    $img       = $_FILES["student_img"]["image"];
    
    $name      = $_POST["student_name"];
    $email     = $_POST["student_email"];
    $address   = $_POST["student_address"];
    $gender    = $_POST["student_gender"];
    $class     = $_POST["student_class"]; 
    $degree    = $_POST["student_degree"];
    $phone     = $_POST["student_phone"];
    $fee       = $_POST["student_fee"];

    $query = "insert into students (name, image, email, address, gender, class, degree, phone, fee) values ('$name', '$img', '$email', '$address', '$gender', '$class' , '$degree', '$phone', '$fee')";

    $response = mysqli_query($connection, $query);

    if ($response) {

        move_uploaded_file($_FILES["student_img"]["tmp_name"], "../assets/uploads/students-imgs/".$img);

        $_SESSION["student_info"] = [
            "status" => true,
            "message"=> "Student Data Added ✔"
        ];
        header("Location: ./students-add.php");
    } else {
        $_SESSION["student_info"] = [
            "status" => false,
            "message"=> "ERROR: Failed to add student data"
        ];
        header("Location: ./students-add.php");
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mughal High School | LMS</title>

    <style>
        .form-top{
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>

</head>
<body>

<span>
    <?php
        if(isset($_SESSION["student_info"]) && 
            $_SESSION["student_info"]["status"] == true
        ) {
            echo $_SESSION["student_info"]["message"];
        } else {
            echo $_SESSION["student_info"]["message"];
        }
    ?>
</span>
<form class="form-add" action="" method="post" enctype='multipart/form-data'>

<table class="table-add" border="1" cellpadding="10" cellspacing="0">
    <tr>
        <td colspan="2">
            <div class="form-top">
                <div>
                    Add new student:
                </div>
                <div>
                    <a href="./students-list.php" target="_blank">
                        View List
                    </a>
                </div>
            </div>
        </td>
    </tr>
    <tr>
        <td>
            <label class="label-1">Name:</label>
        </td>
        <td>
            <input type="text" name="student_name" placeholder="Enter your name">
        </td>
    </tr>
    <tr>
        <td>
           <label class="label-1">Picture:</label>
        </td>
        <td>
            <input type="file" name="student_img" accept=".jpg, .jpeg, .png">
        </td>
    </tr>
    <tr>
        <td>
           <label class="label-1">Email:</label>
        </td>
        <td>
            <input type="email" name="student_email" placeholder="Enter your email">
        </td>
    </tr>
     <tr>
        <td>
           <label class="label-1">Phone Number:</label>
        </td>
        <td>
            <input type="number" name="student_phone" placeholder="Enter your Phone Number">
        </td>
    </tr>  
    <tr>
        <td>
            <label class="label-1">Address:</label>
        </td>
        <td>
            <input type="text" name="student_address" placeholder="Enter your address">
        </td>
    </tr>    
    <tr>
        <td>
            <label class="label-1">Gender:</label>
        </td>
        <td>
            <input type="radio" name="student_gender" value="Male">
            <label for="Male">Male</label>
            <input type="radio" name="student_gender" value="Female">
            <label for="Female">Female</label>
        </td>
    </tr>
    <tr>
        <td>
            <label class="label-add">Class:</label>
        </td>
        <td>
            <input type="text" class="input-add" name="student_class" placeholder="Enter your Class / Section No">
        </td>
    </tr>
    <tr>
        <td>
            <label class="label-add">Fields:</label>
        </td>
        <td>
            <select class="select-add" name="student_degree" id="">
                <option value="disabled" selected disabled>Select Your Field:</option>
                <option value="computer">Computer</option>
                <option value="biology">Biology</option>
                <option value="arts">Arts</option>
                <option value="other">Other</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>
            <label class="label-add">Fee Structure:</label>
        </td>
        <td>
            <input type="number" class="input-add" name="student_fee" placeholder="Enter your Fee Structure">
        </td>
    </tr>
    <tr>
        <td>Add Student ➡ </td>
        <td>
            <button type="submit" class="button-add" name="add-students">Add Student Data</button>
        </td>
    </tr>
</table>

</form>


</body>
</html>