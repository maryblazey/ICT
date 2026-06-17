<?php include("config.php"); ?>

<form method="POST" action="">
    <label for="STUDENT ID">STUDENT ID</label><br>
  <input type="text" name="student_id" placeholder="ict/05" required><br>
  <label for="Full name">Full name</label><br>
  <input type="text" name="name" placeholder="Full Name" required><br>
  <label for="Email">Email</label><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <label for="Password">Password</label><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <label for="Department">Department</label><br>
  
  <input type="text" name="Department" placeholder="Department" required><br>
  
  <button type="submit" name="register">Register</button><br>
</form>

<?php
if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $department = $_POST['department'];

    $sql = "INSERT INTO students (student_id, name, email, password, department) 
            VALUES ('$student_id', '$name', '$email', '$password', '$department')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
