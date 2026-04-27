<?php  
include 'config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect and sanitize input
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);

    // Validate required fields
    if (empty($full_name) || empty($email)) {
        echo "Name and Email are required.";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit();
    }

    // Prepare SQL (prevents SQL injection)
    $stmt = $conn->prepare("INSERT INTO appointments (full_name, email, phone, department) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $email, $phone, $department);

    // if ($stmt->execute()) {
    //     // Redirect after success
    //     header("Location: success.html");
    //     exit();
    // } else {
    //     echo "Error: " . $stmt->error;
    // }
    if ($stmt->execute()) {
    echo "Data inserted successfully!";
    } else {
    echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>