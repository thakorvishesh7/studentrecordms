<?php
require_once __DIR__ . '/includes/root-auth.php';
require_once __DIR__ . '/includes/admin-auth.php';
?>
<?php
include("db.php"); // database connection

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];
    $marks = $_POST['marks'];

    $query = "INSERT INTO students (name, email, mobile, course, marks) 
              VALUES ('$name', '$email', '$mobile', '$course', '$marks')";
    $result = mysqli_query($conn, $query);

    if($result){
        echo "✅ Student Added Successfully!";
    } else {
        echo "❌ Error adding student.";
    }
}
?>
