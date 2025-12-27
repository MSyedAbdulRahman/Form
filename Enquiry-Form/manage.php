<?php

$conn = new mysqli("localhost","root","","form_db");

if($conn->connect_error){
    die("Connection Failed" .$conn->connect_error);
}

$sql = "SELECT * FROM contact_form ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Data</title>
    <style>
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 10px;
    }

    th {
        background: #f2f2f2;
    }
    </style>
</head>

<body>

    <h2>Form Submissions</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
        </tr>
<?php
if($result->num_rows > 0){
    while($row= $result->fetch_assoc())
        {
            echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>".$row['message']."</td>
              </tr>";
        }    
    }
    else {
        echo "<tr><td colspan='4'>No data found</td></tr>";
    }

    $conn->close();
?>

</table>

</body>
</html>
