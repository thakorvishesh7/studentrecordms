<?php
require_once __DIR__ . '/includes/root-auth.php';
require_once __DIR__ . '/includes/admin-auth.php';
?>
<?php
include("db.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM students WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if($result){
        echo "✅ Student Deleted Successfully!";
    } else {
        echo "❌ Error deleting student.";
    }
}
?>
