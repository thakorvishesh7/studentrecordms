<?php
require_once __DIR__ . '/includes/root-auth.php';
require_once __DIR__ . '/includes/admin-auth.php';
?>
<?php
include("db.php");

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];
    $marks = $_POST['marks'];

    $query = "UPDATE students 
              SET name='$name', email='$email', mobile='$mobile', course='$course', marks='$marks' 
              WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if($result){
        echo "✅ Student Updated Successfully!";
    } else {
        echo "❌ Error updating student.";
    }
}
?>
