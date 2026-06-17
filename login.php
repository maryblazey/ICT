<?php include("config.php"); session_start(); ?>

<form method="POST" action="">
  <input type="text" name="student_id" placeholder="Student ID" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password   = $_POST['password'];

    $sql = "SELECT * FROM students WHERE student_id='$student_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['student_id'] = $student_id;

            // Log sign-in
            $conn->query("INSERT INTO sign_in_logs (student_id) VALUES ('$student_id')");

            echo "Login successful!";
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Student not found.";
    }
}
?>
