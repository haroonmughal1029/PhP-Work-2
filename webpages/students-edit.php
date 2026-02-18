<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "select * from students where id=".$id;

$query_conn = mysqli_query($connection, $query);

$student = mysqli_fetch_assoc($query_conn);

if (!$student){
    echo "Student data not found";
    return;
}

if (isset($_POST['update_student'])) {

    $img       = $_FILES["student_img"]["image"];

    $name      = $_POST["student_name"];
    $email     = $_POST["student_email"];
    $address   = $_POST["student_address"];
    $gender    = $_POST["student_gender"];
    $class     = $_POST["student_class"]; 
    $degree    = $_POST["student_degree"];
    $phone     = $_POST["student_phone"];
    $fee       = $_POST["student_fee"];

    if ($img) {
        $query  = "update students set name='$name', image='$img', email='$email', address='$address', gender='$gender'  
        phone='$phone', class='$class', degree='$degree' , fee='$fee' where id=$id";

        move_uploaded_file($_FILES["student_img"]["tmp_name"], "../assets/uploads/students-imgs/".$img);
        
    } else {
        $query  = "update students set name='$name', email='$email', address='$address', gender='$gender'  
        phone='$phone', class='$class', degree='$degree' , fee='$fee' where id=$id";
    }

    $result = mysqli_query($connection, $query);

    if ($result) {
        $_SESSION["student_info"] = [
            "status" => true,
            "message"=> "Data Updated"
        ];
        header("Location: ./students-list.php");
    } else {
        $_SESSION["student_info"] = [
            "status" => true,
            "message"=> "ERROR: Failed to update data"
        ];
        return;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT</title>

    <style>
        .form-top{
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        small{
            color: green;
        }
    </style>

</head>
<body>

<form action="" method="post" enctype='multipart/form-data'>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <td colspan="2">
            <div class="form-top">
                <div>
                    Update student data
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
            <label>Name:</label>
        </td>
        <td>
            <input type="text" name="student_name" value="<?php echo $student['name']?>" placeholder="Enter your name">
        </td>
    </tr>
    <tr>
        <td>
            Picture:
        </td>
        <td>
            <input type="file" name="student_img" accept=".jpg, .png"> <br>
            <small>
                <?php 
                    if(isset($student['image'])){
                        echo "Image already exist";
                    }
                ?>
            </small>
        </td>
    </tr>
    <tr>
        <td>
            Email:
        </td>
        <td>
            <input type="email" value="<?php echo $student['email']?>" name="student_email" placeholder="Enter your email">
        </td>
    </tr>
        <td>
            Phone Number:
        </td>
        <td>
            <input type="tel" value="<?php echo $student['phone']?>" name="student_phone" placeholder="Enter your contact">
        </td>
    <tr>
        <td>
            <label class="label-1">Address:</label>
        </td>
        <td>
            <input type="text" value="<?php echo $student['address']?>" name="student_address" placeholder="Enter your address">
        </td>
    </tr>    
    <tr>
        <td>
            <label class="label-1" value="<?php echo $student['gender']?>">Gender:</label>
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
            <input type="text" class="input-add" value="<?php echo $student['class']?>" name="student_class" placeholder="Enter your Class / Section No">
        </td>
    </tr>
    <tr>
        <td>
            <label class="label-add">Fields:</label>
        </td>
        <td>
            <select class="select-add" name="student_degree" value="<?php echo $student['degree']?>" id="">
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
            <input type="number" class="input-add" value="<?php echo $student['fee']?>" name="student_fee" placeholder="Enter your Fee Structure">
        </td>
    </tr>
    <tr>
        <td></td>
        <td>
            <button type="submit" name="update_student">Update Staff</button>
        </td>
    </tr>
</table>

</form>


</body>
</html>