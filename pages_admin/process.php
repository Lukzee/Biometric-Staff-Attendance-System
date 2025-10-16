<?php
require_once '../db_connect.php';


if (isset($_POST['depid'])) {
    $depid = $_POST['depid']; ?>
    <label>Course</label>
    <select class="form-control" name="course">
        <option value="">-- select staff course --</option>
        <?php
        $req = mysqli_query($conn, "SELECT * FROM subject WHERE subDepId='$depid'");
        while ($row = mysqli_fetch_array($req)) {
            echo '<option value="'.$row['id'].'">'.$row["subjectName"].'</option>';
        }
        ?>
    </select><?php
}

if (isset($_POST['action']) && $_POST['action'] === 'enroll') {
    $voice = strtolower(trim($_POST['voice_data']));
    $username = $_POST['username'];

    $stmt = $conn->prepare("UPDATE users SET voice_data = ? WHERE Username = ?");
    $stmt->bind_param("ss", $voice, $username);
    $stmt->execute();
    echo "saved";
    exit;
}
?>