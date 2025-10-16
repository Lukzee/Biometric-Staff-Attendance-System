<!DOCTYPE html>
<?php 
include("header.php");
require_once '../db_connect.php';
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Add Attendance Record</title>
        <link rel="stylesheet" href="../vendors/iconfonts/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="/record/css/font_awesome/fontawesome-4.3.0.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
        <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="../vendors/css/vendor.bundle.addons.css">
        <link rel="stylesheet" href="../vendors/icheck/skins/all.css">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="shortcut icon" href="../images/favicon.png" />
        <?php
        if(isset($_POST['insert'])){
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            } else {
                $date = date('Y-m-d');
                $time = date('h-ia');
                $regno = $_POST['regno'];

                $stmt = $conn->query("SELECT * FROM records WHERE regno='$regno' AND date='$date'");
                $count = $stmt->num_rows;
                if ($count==0) {
                    $sql = "INSERT INTO records VALUES ('', '$regno', '$date', '$time');";
                    if (mysqli_query($conn, $sql)) {
                        echo "<script> alert('Attendance Record Marked Successfully!'); location.href='record.php'; </script>";
                    } else {
                        echo "Error: ". mysqli_error($conn);
                    }
                } else {
                    echo "<script> alert('Attendance Already Signed!'); location.href='record.php'; </script>";
                }
            }
        }
        if(isset($_POST['cancel'])){
            header('Location:record.php');				
        }
        ?>
    </head>

    <body>
        <div class="container-scroller">
            <?php 
            include("nav.php"); 
            ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-md-12 d-flex align-items-stretch grid-margin">
                            <div class="row flex-grow">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="page-header clearfix">
                                                <h2 style="float:left">Add Attendance Record</h2>				
                                            </div>
                                            <form class="forms-sample" method="post" enctype="multipart/form-data">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <br/>
                                                            <label for="qpaper">Staff</label>
                                                            <select class="form-control" name="regno" required>
                                                                <option value="">-- select staff --</option>
                                                                <?php
                                                                $sql = mysqli_query($conn, "SELECT * FROM users WHERE Role='Lecturer'");

                                                                while ($row = mysqli_fetch_array($sql)) {
                                                                    echo '<option value="'.$row['Username'].'">'.$row["fullname"].'</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-dark mr-2" name="insert">Submit</button>
                                                <input type="button" class="btn btn-light" name="cancel" value="Cancel" onclick="window.location.href='record.php'"/>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                include("../footer.php"); 
                ?>
            </div>
        </div>
        </div>
    <script src="../vendors/js/vendor.bundle.base.js"></script>
    <script src="../vendors/js/vendor.bundle.addons.js"></script>
    <script src="../js/off-canvas.js"></script>
    <script src="../js/misc.js"></script>
    <!-- <script src="../js/jquery.js"></script> -->

    <script>
        function fetchCrs(depid) {
            $.ajax({
                method: 'POST',
                url: 'process.php',
                data: {depid: depid},
                success: function(res) {
                    $('#allcrs').html(res);
                },
                dataType: 'text'
            });
        }
    </script>
    </body>
</html>