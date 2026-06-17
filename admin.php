<?php include("config.php"); ?>

<h2>Sign-In Logs</h2>
<table border="1">
  <tr>
    <th>Student ID</th>
    <th>Sign-In Time</th>
  </tr>

<?php
$sql = "SELECT * FROM sign_in_logs ORDER BY sign_in_time DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr><td>".$row['student_id']."</td><td>".$row['sign_in_time']."</td></tr>";
}
?>
</table>
