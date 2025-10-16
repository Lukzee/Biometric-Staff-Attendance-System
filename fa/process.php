<?php
require_once '../db_connect.php';

// update user profile pic
if (isset($_POST['updUImg'])) {
    $imgFilee = $_POST['updUImg'];
    $filteredData = explode(',', $imgFilee);
    $imgFilee = base64_decode($filteredData[1]);

    if (!is_dir('labels/'. $_POST['usn'])) {
        mkdir('labels/'. $_POST['usn']);
    }
    $targetPath = 'labels/'. $_POST['usn'].'/'. $_POST['imgn'] .'.png';

    if (file_put_contents($targetPath, $imgFilee)) {
        echo 'Success';
    } else {
        echo "Error: unable to upload file";
    }
}

// ver user
if (isset($_POST['usernm'])) {
   $usernm = $_POST['usernm'];

   if (!is_dir('labels/'. $usernm)) {
        echo "Not Enroll Yet";
   } else {
        if (!is_file('labels/'. $usernm.'/1.png')) {
            echo "One";
        } elseif (!is_file('labels/'. $usernm.'/2.png')) {
            echo "Two";
        } else {
            echo "Enrolled";
        }
   }
}

// get enrolled users
if (isset($_POST['gDDirs'])) {
    $dirPath = 'labels';

    $allDir = array();
    if (is_dir($dirPath)) {
        $dirList = scandir($dirPath);
        foreach ($dirList as $item) {
            if ($item != '.' && $item != '..') {
                $allDir[] = $item;
            }
        }
        echo json_encode($allDir);
    }
}

// mark attendance
if (isset($_POST['StaffUnn'])){
    $date = date('Y-m-d');
    $time = date('h-ia');
    $regno = $_POST['StaffUnn'];
    $mood = $_POST['StaffMood'];

    $stmt = $conn->query("SELECT * FROM records WHERE regno='$regno' AND date='$date'");
    $count = $stmt->num_rows;
    if ($count==0) {
        $sql = "INSERT INTO records VALUES ('', '$regno', '$date', '$time','$mood');";
        if (mysqli_query($conn, $sql)) {
            echo "Attendance Record Marked Successfully!";
        } else {
            echo "Error: ". mysqli_error($conn);
        }
    } else {
        echo "Attendance Already Signed!";
    }
}

?>