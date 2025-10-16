<!DOCTYPE html>
<?php 
include("header.php");
require_once '../db_connect.php';
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Attendance Records</title>
        <link rel="stylesheet" href="../vendors/iconfonts/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="../vendors/css/vendor.bundle.addons.css">
        <link rel="stylesheet" href="/record/css/font_awesome/fontawesome-4.3.0.min.css">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="shortcut icon" href="../images/favicon.png" />
        <style>
            .icon{
                color: #e24826;
            }
            .icon:hover{
                color: #d3323a;
            }
        </style>
    </head>
    <body>
        <div class="container-scroller">
            <?php 
            include("nav.php"); 
            ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-md-12 d-flex align-items-stretch grid-margin">
                            <div class="row flex-grow">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="page-header clearfix">
                                                <h2 style="float:left">Filter Attendance Record</h2>				
                                            </div>
                                            <form class="forms-sample" method="post">
                                                <div class="row">
                                                    <!-- <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" placeholder="Course Code" name="course">
                                                        </div>
                                                    </div> -->
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" placeholder="Username" name="user">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" placeholder="Date" name="sdate">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" placeholder="No. of Records" name="count">
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-dark mr-2" name="search">Submit</button>
                                                <button class="btn btn-light" name="cancel" type="reset">Cancel</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>	
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="page-header clearfix">
                                        <h2 style="float:left">Attendance Record Details</h2>

                                        <a href="addrec.php" class="btn btn-dark pull-right" style="float: right">Manual Attendance</a>

                                        <a href="../va/index.html" class="btn btn-dark pull-right" style="float: right; margin-right: 10px;">Voice Attendance</a>

                                        <a href="../fa/index.html" class="btn btn-dark pull-right" style="float: right; margin-right: 10px;">Facial Attendance</a>
                                    </div>					
                                    <?php 
                                    $sql = "SELECT * FROM records order by id desc";
                                    $result = $conn->query($sql); 
                                    $rownum = $result->num_rows; 
                                    if (isset($_POST['search'])){ 
                                        $sql = "SELECT * FROM records ";
                                        $limit = "";
                                        $where = "";
                                        
                                        if (!empty($_POST["user"])){
                                            if(!empty($where))
                                                $where .= " AND ";
                                            $where .= "regno LIKE '%{$_POST["user"]}%' "; 
                                        }
                                        if (!empty($_POST["sdate"])){
                                            if(!empty($where))
                                                $where .= " AND ";
                                            $where .= "date LIKE '%{$_POST["sdate"]}%' ";
                                        }
                                        if (!empty($_POST["count"])) 
                                            $limit .= "LIMIT {$_POST["count"]} "; 
                                        if (!empty($where)) {
                                            $sql .= "WHERE " . $where;
                                        }
                                        $sql .= " order by id desc";
                                        if (!empty($limit)){
                                            $sql .= " " . $limit;
                                        }
                                        $result = $conn->query($sql);
                                        $rownum = $result->num_rows;
                                    
                                    }
                                    ?>
                                    <div class="table-responsive">
                                        <table id="recent-orders" class="table table-hover table-xl mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="border-top-0">S/N</th>
                                                    <th class="border-top-0">Staff Name</th>
                                                    <th class="border-top-0">Username</th>
                                                    <th class="border-top-0">Date</th> 
                                                    <th class="border-top-0">Time in</th>
                                                    <th class="border-top-0">Emotion</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                        // mysqli_data_seek($result,0);
                                        $i=0;
                                        while ($row = $result->fetch_assoc())
                                        { $i++;
                                            $req3 = mysqli_query($conn, "SELECT * FROM users WHERE Username='".$row['regno']."'");
                                            $rr3 = mysqli_fetch_array($req3);
                                            
                                            echo 
                                                '<tr>
                                                    <td>'.$i.'</td>
                                                    <td>'.$rr3['fullname'].'</td>
                                                    <td>'.$row['regno']. '</td>
                                                    <td>'.$row['date'].'</td>
                                                    <td>'.$row['time'].'</td>
                                                    <td>'.$row['emotion'].'</td>
                                                </tr>';
                                        }
                                        echo "<tfoot class='foot'><td colspan='6'><div id='records'>".$rownum. " records found</div></td></tfoot>";
                                                ?>
                                            </tbody>
                                        </table>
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
        <script>
            $(document).ready(function(){
                $('[data-toggle="tooltip"]').tooltip();   
            });
        </script>
        <script src="../vendors/js/vendor.bundle.base.js"></script>
        <script src="../vendors/js/vendor.bundle.addons.js"></script>
        <script src="../js/off-canvas.js"></script>
        <script src="../js/misc.js"></script>
    </body>
</html>