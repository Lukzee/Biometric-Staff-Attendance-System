<?php
require_once '../db_connect.php';

if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $voice = strtolower(trim($_POST['voice']));

    $stmt = $conn->prepare("SELECT * FROM users WHERE voice_data = ?");
    $stmt->bind_param("s", $voice);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $_SESSION['role'] = $row['Role'];
        $_SESSION['depid'] = $row['depid'];

        $date = date('Y-m-d');
        $time = date('h-ia');
        $regno = $row['Username'];
        $mood = "neutral";

        $stmt = $conn->query("SELECT * FROM records WHERE regno='$regno' AND date='$date'");
        $count = $stmt->num_rows;
        if ($count == 0) {
            $sql = "INSERT INTO records VALUES ('', '$regno', '$date', '$time','$mood');";
            if (mysqli_query($conn, $sql)) {
                echo "Attendance Record Marked Successfully!";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Attendance Already Signed!";
        }
    } else {
        echo "Voice not recognized. Please try again.";
    }
    exit;
}
