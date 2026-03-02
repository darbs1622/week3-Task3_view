<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hr";   // change if your DB name is different

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query the view
$sql = "SELECT * FROM employee_full_details";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Full Details</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Employee Full Details</h2>

<table>
    <tr>
        <th>Employee ID</th>
        <th>Name</th>
        <th>Job Title</th>
        <th>Employment Date</th>
        <th>Manager Name</th>
        <th>Department</th>
        <th>Location</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["employee_id"]."</td>
                <td>".$row["name"]."</td>
                <td>".$row["job_title"]."</td>
                <td>".$row["employment_date"]."</td>
                <td>".$row["manager_name"]."</td>
                <td>".$row["department_name"]."</td>
                <td>".$row["location"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No records found</td></tr>";
}
?>

</table>

</body>
</html>

<?php
$conn->close();
?>