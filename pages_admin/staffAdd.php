<!-- All the fields should be autopouplate including the checkboxes and select from database-->
<!DOCTYPE html>
<?php 
include("header.php");
require_once '../db_connect.php';
?>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Update staff Records</title>
        <link rel="stylesheet" href="../vendors/iconfonts/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="../vendors/css/vendor.bundle.addons.css">
        <link rel="stylesheet" href="/record/css/font_awesome/fontawesome-4.3.0.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="shortcut icon" href="../images/favicon.png" />
        <?php
        if(isset($_POST['insert'])){
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }
            else{
                $StaffFullname=isset($_POST['StaffFullname'])?$_POST['StaffFullname']:null;
                $uname=isset($_POST['uname'])?$_POST['uname']:null;
                $pass=isset($_POST['pass'])?password_hash($_POST['pass'], PASSWORD_DEFAULT):null;
                $role=isset($_POST['role'])?$_POST['role']:null;
                $dep=isset($_POST['dep'])?$_POST['dep']:null;
                $course=isset($_POST['course'])?$_POST['course']:null;

                // check if staff already exists in database
                $stmt = $conn->prepare("SELECT Username FROM users WHERE Username=?");
                $stmt->bind_param("s", $uname);
                $stmt->execute();
                $result = $stmt->get_result();
                $stmt->close();

                $count = $result->num_rows;

                if($count==0){
                    $sql = "INSERT INTO users (Username, Password, Role, fullname, depid, courseid) VALUES ('$uname','$pass','$role', '$StaffFullname', '$dep', '$course');";
                    if (mysqli_query($conn, $sql)) {
                        echo "<script> alert('".$StaffFullname." Added Successfully!'); location.href='staffView.php'; </script>";
                    } 
                    else {
                        $errMSG = "Error: ". mysqli_error($conn);
                    }
                }
                else {
                    $errMSG = "Staff already exists!";
                }
            }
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
                                                <h2 style="float:left">Add staff</h2>				
                                            </div>
                                            <form class="forms-sample" method="post">
                                                <div class="form-group">
                                                    <br/>
                                                    <label for="StaffFullname">Lecturer FullName</label>
                                                    <input type="text" class="form-control" placeholder="" name="StaffFullname" id="StaffFullname" required>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <br/>
                                                            <label for="uname">Lecturer Username</label>
                                                            <input type="text" class="form-control" placeholder="" name="uname" id="uname" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <br/>
                                                            <label for="pass">Lecturer Password</label>
                                                            <input type="password" class="form-control" placeholder="" name="pass" id="pass">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Role</label>
                                                            <select class="form-control" name="role" required>
                                                                <option value="">-- select staff role --</option>
                                                                <option value="Lecturer">Lecturer</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Department</label>
                                                            <select class="form-control" name="dep" required onchange="fetchCrs(this.value);">
                                                                <option value="">-- select staff department --</option>
                                                                <?php
                                                                $req = mysqli_query($conn, "SELECT * FROM dep");
                                                                while ($rr = mysqli_fetch_array($req)) {
                                                                    ?><option value="<?php echo $rr['id'] ?>"><?php echo $rr["depname"] ?></option><?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group" id="allcrs">
                                                            <label>Course</label>
                                                            <select class="form-control" name="course">
                                                                <option value="">-- select course --</option>
                                                                <?php
                                                                $req = mysqli_query($conn, "SELECT * FROM subject");
                                                                while ($rr = mysqli_fetch_array($req)) {
                                                                    ?><option value="<?php echo $rr['id'] ?>"><?php echo $rr["subjectName"] ?></option><?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>											
                                                <button type="submit" class="btn btn-dark mr-2" name="insert">Submit</button>


                                                <?php
                                                echo '<br/><br/>';

                                                if (isset($errMSG)) {
                                                ?>
                                                <div class="form-group">
                                                    <div class="alert alert-danger alert-icon-left alert-arrow-left alert-info mb-2" role="alert">
                                                        <span class="alert-icon"><i class="fa fa-info"></i></span> <?php echo $errMSG; ?>
                                                    </div>
                                                </div>
                                                <?php
                                                }

                                                if (isset($scMSG)) {

                                                ?>
                                                <div class="form-group">
                                                    <div class="alert alert-success alert-icon-left alert-arrow-left alert-info mb-2" role="alert">
                                                        <span class="alert-icon"><i class="fa fa-info"></i></span> <?php echo $scMSG; ?>
                                                    </div>
                                                </div>
                                                <?php
                                                }
                                                ?>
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
        <script src="../vendors/js/vendor.bundle.base.js"></script>
        <script src="../vendors/js/vendor.bundle.addons.js"></script>
        <script src="../js/off-canvas.js"></script>
        <script src="../js/misc.js"></script>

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