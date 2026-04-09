<?php
$conn = mysqli_connect("localhost","root","","my_db",3307);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM question_table";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row["Id"] . 
             " des: " . $row["Description"] . 
             " file: " . $row["Filename"] ;
    }
} else {
    echo "No records found";
}
mysqli_close($conn);
?>