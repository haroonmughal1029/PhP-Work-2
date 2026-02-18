<?php
    include("../config/db.php");

    $students = mysqli_query($connection, "select * from students");


    if (isset($_GET['id'])) {

        $query = "delete from students where id=". $_GET['id'];

        unlink("../assets/uploads/students-imgs/".$_GET['img']);
        mysqli_query($connection, $query);


        header('Location: ./students-list.php');
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mughal High School | LMS</title>
</head>
<body>

<a href="./students-add.php">Add Students</a>

<table border="1" cellpadding="20" cellspacing="0">
    <thead>
        <tr>
            <th>Id</th>
            <th>Picture</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Contact No.</th>
            <th>Class</th>
            <th>Degree</th>
            <th>Update</th>
        </tr>
    </thead>

    <tbody>
        <?php if(mysqli_num_rows($students) == 0){
        ?>
            <tr>
                <td colspan="9">No record were found</td>
            </tr>
        <?php
        } else {
            foreach($students as $student){
        ?>
        <tr>
            <td><?php echo $student['id']?></td>
            <td>
                <img 
                src="<?php
                        if ($student['image'] == null){
                            echo '../assets/uploads/students-imgs/dummy-img.jpg';
                        } else {
                            echo '../assets/uploads/students-imgs/'. $student["image"]; 
                        } 
                    ?>" width="36" height="36" alt="">
            </td>
            <td><?php echo $student['name']?></td>
            <td><?php echo $student['email']?></td>
            <td><?php echo $student['gender']?></td>
            <td><?php echo $student['phone']?></td>
            <td><?php echo $student['class']?></td>
            <td><?php echo $student['degree']?></td>
            <td>
                <a href="./students-edit.php?id=<?php echo $student['id']?>">
                    Edit
                </a> /
                
                <a href="#" onclick="del(<?php echo $student['id']?>, <?php echo $student['image']?>)">Delete</a>

            </td>
        </tr>
        <?php 

            }
        }
        ?>
    </tbody>

</table>

<!-- js -->
 <script>
    function del(id, img){
        console.log(img);
        if(confirm("Delete this record?")){
            window.location = `./students-list.php?id=${id}&img=${img}`;
        } else {
            return;
        }
    }
 </script>

</body>
</html>