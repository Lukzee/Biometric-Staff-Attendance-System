<!DOCTYPE html>
<?php
include("header.php");
require_once '../db_connect.php';
?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Lecturer Records</title>
    <link rel="stylesheet" href="../vendors/iconfonts/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../vendors/css/vendor.bundle.addons.css">
    <link rel="stylesheet" href="../css/font_awesome/fontawesome-4.3.0.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="../images/favicon.png" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet">
    <style>
        .icon {
            color: #e24826;
        }

        .icon:hover {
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
                                            <h2 style="float:left">Filter Lecturer</h2>
                                        </div>
                                        <form class="forms-sample" method="post">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" placeholder="Full Name" name="studentName">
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
                                    <h2 style="float:left">Lecturer Details</h2>

                                    <a href="staffAdd.php" class="btn btn-dark pull-right" style="float: right">Add New Lecturer</a>

                                    <!-- <a href="../fa/index.php" class="btn btn-dark pull-right" style="float: right; margin-right: 10px;">Enroll Lecturer</a> -->
                                </div>
                                <?php
                                $sql = "SELECT * FROM users where Username !='admin'";
                                $result = $conn->query($sql);
                                $rownum = $result->num_rows;
                                if (isset($_POST['search'])) {
                                    $sql = "SELECT * FROM users ";
                                    $where = "Username !='admin'";
                                    $limit = "";
                                    if (!empty($_POST["studentName"])) {
                                        if (!empty($where))
                                            $where .= " AND ";
                                        $where .= "fullname LIKE '%{$_POST["studentName"]}%' ";
                                    }
                                    if (!empty($_POST["count"]))
                                        $limit .= "LIMIT {$_POST["count"]} ";
                                    if (!empty($where)) {
                                        $sql .= "WHERE " . $where;
                                    }
                                    if (!empty($limit)) {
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
                                                <th class="border-top-0">Lecturer Name</th>
                                                <th class="border-top-0">Username</th>
                                                <th class="border-top-0">Role</th>
                                                <th class="border-top-0">Department</th>
                                                <th class="border-top-0">Course</th>
                                                <th class="border-top-0">Face Data</th>
                                                <th class="border-top-0">Voice Data</th>
                                                <th class="border-top-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 0;
                                            while ($row = $result->fetch_assoc()) {
                                                $i++;
                                                $class_name_sql = "SELECT * FROM dep WHERE id='" . $row['depid'] . "';";
                                                $class_name = $conn->query($class_name_sql);
                                                $class_name_row = $class_name->fetch_assoc();

                                                $crs = "SELECT * FROM subject WHERE id='" . $row['courseid'] . "';";
                                                $crs_name = $conn->query($crs);
                                                $crs_row = $crs_name->fetch_assoc();
                                                echo
                                                '<tr>
                                                    <td>' . $i . '</td>
                                                    <td>' . $row['fullname'] . '</td>
                                                    <td>' . $row['Username'] . '</td>
                                                    <td>' . $row['Role'] . '</td>
                                                    <td>' . $class_name_row['depname'] . '</td>
                                                    <td>' . $crs_row['subjectName'] . '</td>
                                                    <td>';
                                                if (is_dir('../fa/labels/' . $row['Username'] . '/')) {
                                                    echo 'Enrolled';
                                                } else {
                                                    echo '<a href="../fa/index.php?uIDD=' . $row['Username'] . '">Enroll now</a>';
                                                }
                                                echo '</td>';

                                                if (empty($row['voice_data'])) { ?>
                                                    <td><a href="#" onclick="modalShow('<?= $row['Username'] ?>');">Enroll now</a></td>
                                            <?php } else {
                                                    echo '<td>Enrolled</td>';
                                                }

                                                echo '<td>
                                                    <a href="staffUpdate.php?id=' . $row['id'] . '" title="Update Lecturer" data-toggle="tooltip" class="icon"><i class="fa fa-edit"></i></a>&nbsp;';
                                                echo '
                                                    </td>
                                                    </tr>';
                                            }
                                            echo "<tfoot class='foot'><td colspan='6'><div id='records'>" . $rownum . " records found</div></td></tfoot>";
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

    <!-- Modal style -->
    <style>
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1040;
        }

        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            width: 90%;
            max-width: 400px;
            position: relative;
        }

        .btn {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .mic {
            font-size: 40px;
            cursor: pointer;
            color: red;
        }

        .wave {
            margin-top: 1rem;
            display: none;
            height: 10px;
            background: linear-gradient(to right, #00f, #0ff);
            animation: waveAnim 0.5s infinite alternate;
        }

        @keyframes waveAnim {
            from {
                width: 30%
            }

            to {
                width: 80%
            }
        }

        .status {
            font-size: 20px;
            margin-top: 10px;
        }

        .check {
            color: green;
            font-size: 24px;
            display: none;
        }
    </style>

    <!-- Modal -->
    <div class="modal" id="voiceModal">
        <div class="modal-content">
            <h3>Enroll & Verify Voice</h3>

            <input type="hidden" id="username" value="john_doe">
            <input type="hidden" id="voice_enroll">
            <input type="hidden" id="voice_verify">

            <div>
                <p>1. Enroll Voice <span id="enrollCheck" class="check">✔</span></p>
                <span class="material-symbols-rounded mic" onclick="startListening('enroll')">mic</span>
            </div>

            <div>
                <p>2. Confirm Voice <span id="verifyCheck" class="check">✔</span></p>
                <span class="material-symbols-rounded mic" onclick="startListening('verify')">mic</span>
            </div>

            <div class="wave" id="waveAnim"></div>
            <div class="status" id="status"></div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });

        function modalShow(username) {
            // Set username value dynamically
            document.getElementById("username").value = username;

            // Show the modal
            const modal = document.getElementById("voiceModal");
            if (modal) {
                modal.style.display = "flex";
            }
        }

        // Optional: Close modal on outside click
        window.onclick = function(event) {
            const modal = document.getElementById("voiceModal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };

        const wave = document.getElementById("waveAnim");
        const status = document.getElementById("status");
        let recognition = null;

        function startListening(type) {
            if (!('webkitSpeechRecognition' in window)) return alert('Speech recognition not supported');

            recognition = new webkitSpeechRecognition();
            recognition.lang = 'en-US';
            recognition.continuous = false;
            recognition.interimResults = false;

            wave.style.display = 'block';
            status.textContent = 'Listening...';

            recognition.onresult = function(e) {
                wave.style.display = 'none';
                status.textContent = 'Captured.';

                const result = e.results[0][0].transcript.toLowerCase();
                document.getElementById("voice_" + type).value = result;
                document.getElementById(type + "Check").style.display = "inline";

                if (type === "verify") {
                    const enroll = document.getElementById("voice_enroll").value;
                    const verify = document.getElementById("voice_verify").value;

                    if (enroll !== verify) {
                        alert("Voice mismatch! Please retake both.");
                        document.getElementById("voice_enroll").value = "";
                        document.getElementById("voice_verify").value = "";
                        document.getElementById("enrollCheck").style.display = "none";
                        document.getElementById("verifyCheck").style.display = "none";
                    } else {
                        // Send to server
                        const xhr = new XMLHttpRequest();
                        xhr.open("POST", "process.php", true);
                        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                        const username = document.getElementById("username").value;
                        xhr.send("action=enroll&username=" + username + "&voice_data=" + encodeURIComponent(enroll));

                        xhr.onload = function() {
                            if (xhr.status === 200) {
                                status.textContent = "Voice data saved!";
                            }
                        }
                    }
                }
            };

            recognition.onerror = () => {
                wave.style.display = 'none';
                status.textContent = "Error or canceled.";
            };

            recognition.start();
        }
    </script>
    <script src="../vendors/js/vendor.bundle.base.js"></script>
    <script src="../vendors/js/vendor.bundle.addons.js"></script>
    <script src="../js/off-canvas.js"></script>
    <script src="../js/misc.js"></script>
</body>

</html>