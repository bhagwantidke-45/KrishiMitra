<?php
$conn = new mysqli("localhost", "root", "", "krishimitra");
$id = $_GET['id'];

$sql = "DELETE FROM irrigation_methods WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    header("Location: addirrigation.php");
} else {
    echo "Error deleting record: " . $conn->error;
}
?>
