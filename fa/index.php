<?php
require_once '../db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Enroll Face</title>
    <style>
        body {
            background-image: linear-gradient(to top, #cfd9df 0%, #e2ebf0 100%);
        }
        .col-md-5 {
            margin: auto;
        }
        .main-content {
            vertical-align: middle;
            text-align: center;
        }

        .full-height {
            height: 100vh;
        }

        .h-100 {
            height: 100% !important;
        }

        video {
            width: 100%;
            height: 300px;
            border: none;
        }
        #canvas {
            display:none;
        }

        .btn {
            color: #fff;
            width: 50%;
            border: none;
            border-radius: 100px;
            padding: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .divider {
            width: 100%;
            background-color: #A9A9A9;
            height: 1px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container full-height">
        <div class="row h-100">
            <div class="col-md-5 main-content">
                <!--video for webcam-->
                <video id="video">Video stream not available.</video>
                <canvas id="canvas"></canvas>

                <!--message-->
                <div id="enrollment-message" style="margin: 15px 0px;">Take 2 pictures of yourself</div>

                <!--capture button-->
                <button id="captureButton" type="button" class="btn">Capture (0)</button>

                <div class="divider"></div>
                <input type="hidden" id="imgn">

                <!--input form for details-->
                <div id="enrollment-form-wrapper">
                    <h3 class="form-title">About Staff</h3>

                    <div class="form-group">
                        <select class="form-control" id="usnInput" onchange="checkStat(this.value)">
                            <option value="">-- Select Staff USN --</option>
                            <?php $uIDD = $_GET['uIDD'];
                            $sql = mysqli_query($conn, "SELECT * FROM users WHERE Username='$uIDD'");

                            while ($row = mysqli_fetch_array($sql)) {
                                echo '<option value="'.$row['Username'].'">'.$row["fullname"].'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <span id="staffSttatus" class="btn"> - </span>
                </div>
            </div>
        </div>
    </div>

    <script src="jquery-3.4.1.min.js"></script>
    <script>
        (function() {
          // The width and height of the captured photo. We will set the
          // width to the value defined here, but the height will be
          // calculated based on the aspect ratio of the input stream.

          var width = 320;    // We will scale the photo width to this
          var height = 0;     // This will be computed based on the input stream

          // |streaming| indicates whether or not we're currently streaming
          // video from the camera. Obviously, we start at false.

          var streaming = false;

          // The various HTML elements we need to configure or control. These
          // will be set by the startup() function.

          var video = null;
          var canvas = null;
          var startbutton = null;

          function startup() {
            video = document.getElementById('video');
            canvas = document.getElementById('canvas');
            startbutton = document.getElementById('captureButton');

            navigator.mediaDevices.getUserMedia({video: true, audio: false})
            .then(function(stream) {
            video.srcObject = stream;
            video.play();
            })
            .catch(function(err) {
            console.log("An error occurred: " + err);
            });

            video.addEventListener('canplay', function(ev){
            if (!streaming) {
              height = video.videoHeight / (video.videoWidth/width);
            
              // Firefox currently has a bug where the height can't be read from
              // the video, so we will make assumptions if this happens.
            
              if (isNaN(height)) {
              height = width / (4/3);
              }
            
              video.setAttribute('width', width);
              video.setAttribute('height', height);
              canvas.setAttribute('width', width);
              canvas.setAttribute('height', height);
              streaming = true;
            }
            }, false);

            startbutton.addEventListener('click', function(ev){
            takepicture();
            ev.preventDefault();
            }, false);
            
            clearphoto();
          }

          // Fill the photo with an indication that none has been
          // captured.

          function clearphoto() {
            var context = canvas.getContext('2d');
            context.fillStyle = "#AAA";
            context.fillRect(0, 0, canvas.width, canvas.height);

            var data = canvas.toDataURL('image/png');
          }
          
          // Capture a photo by fetching the current contents of the video
          // and drawing it into a canvas, then converting that to a PNG
          // format data URL. By drawing it on an offscreen canvas and then
          // drawing that to the screen, we can change its size and/or apply
          // other changes before drawing it.

          function takepicture() {
            var context = canvas.getContext('2d');
            if (width && height) {
                canvas.width = width;
                canvas.height = height;
                context.drawImage(video, 0, 0, width, height);
                
                var data = canvas.toDataURL('image/png');
                //get input values
                let usnInput = document.getElementById("usnInput").value;
                let imgn = document.getElementById("imgn").value;

                if (usnInput !== '' && imgn !== '') {
                    $.ajax({
                        method: "POST",
                        url: "process.php",
                        data: {
                            updUImg: data,
                            usn: usnInput,
                            imgn: imgn
                        },
                        success: function (res) {
                            if (res.indexOf('Error') >= 0) {
                                alert(res);
                            } else {
                                if (imgn == 1) {
                                    $('#captureButton').html('Capture (1)');
                                } else {
                                    $('#captureButton').html('Done');
                                }
                                checkStat(usnInput);
                            }
                        }
                    });
                }else{
                    alert('select your username!');
                }
            } else {
              clearphoto();
            }
          }

          // Set up our event listener to run the startup process
          // once loading is complete.
          window.addEventListener('load', startup, false);
        })();

        function checkStat(un) {
            $.ajax({
                method: "POST",
                url: "process.php",
                data: {
                    usernm: un
                },
                // success: (data, status, jqXHR) => {
                success: function (res) {
                    if (res.indexOf('Not') >= 0) {
                        $('#staffSttatus').html(res);
                        $('#imgn').val('1');
                        $('#captureButton').removeAttr('disabled');
                    } else if (res.indexOf('One') >= 0) {
                        $('#staffSttatus').html("Capture picture of yourself");
                        $('#imgn').val('1');
                        $('#captureButton').removeAttr('disabled');
                    } else if (res.indexOf('Two') >= 0) {
                        $('#staffSttatus').html("One more capture to go...");
                        $('#imgn').val('2');
                        $('#captureButton').removeAttr('disabled');
                    } else if (res.indexOf('Enrolled') >= 0) {
                        $('#staffSttatus').html(res);
                        $('#captureButton').attr('disabled', true);
                    }
                },
                dataType: 'text'
            });
        }
    </script>
</body>
</html>