<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = htmlspecialchars(trim($_POST['password']));
    $gender = htmlspecialchars(trim($_POST['gender']));
    $course = htmlspecialchars(trim($_POST['course']));

    echo '<link rel="stylesheet" type="text/css" href="style.css">';
    echo '<div class="form-container">';

    if (!empty($name) && !empty($email) && !empty($password) && !empty($gender) && !empty($course)) {
        $data = "Name: $name | Email: $email | Gender: $gender | Course: $course\n";
        file_put_contents("registrations.txt", $data, FILE_APPEND);

        echo "<h2>✅ Registration Successful!</h2>";
        echo "<p><b>Name:</b> $name</p>";
        echo "<p><b>Email:</b> $email</p>";
        echo "<p><b>Gender:</b> $gender</p>";
        echo "<p><b>Course:</b> $course</p>";
        echo "<a href='registration.html'>🔙 Go Back</a>";
    } else {
        echo "<h2>❌ Error: Please fill all fields correctly!</h2>";
        echo "<a href='registration.html'>🔙 Try Again</a>";
    }

    echo '</div>';
} else {
    echo "Invalid Request!";
}
?>
