function getDDirs() {
  $.ajax({
    url: 'process.php',
    method: 'POST',
    data: { gDDirs: 1 },
    success: function (res) {
      $('#unamess').val(res);
    }
  });
}
getDDirs();

function markAtt(sUn, mood) {
  $.ajax({
    url: 'process.php',
    method: 'POST',
    data: { StaffUnn: sUn, StaffMood: mood },
    success: function (res) {
      alert(res);
    }
  });
}

const video = document.getElementById("video");

Promise.all([
  faceapi.nets.tinyFaceDetector.loadFromUri('./models'),
  faceapi.nets.ssdMobilenetv1.loadFromUri("./models"),
  faceapi.nets.faceRecognitionNet.loadFromUri("./models"),
  faceapi.nets.faceLandmark68Net.loadFromUri("./models"),
  faceapi.nets.faceExpressionNet.loadFromUri('./models')
]).then();

function startWebcam() {
  navigator.mediaDevices.getUserMedia({ video: true, audio: false })
    .then((stream) => {
      video.srcObject = stream;
      $('#loadgif').show();
    })
    .catch(console.error);
}

async function getLabeledFaceDescriptions() {
  const labels = JSON.parse($('#unamess').val());
  return Promise.all(labels.map(async (label) => {
    const descriptions = [];
    for (let i = 1; i <= 2; i++) {
      const img = await faceapi.fetchImage(`./labels/${label}/${i}.png`);
      const detections = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();
      descriptions.push(detections.descriptor);
    }
    return new faceapi.LabeledFaceDescriptors(label, descriptions);
  }));
}

function prediction_string(detection) {
  if (!detection || !detection.expressions) return '';
  const expressions = detection.expressions;
  const emotions = Object.keys(expressions).sort((a, b) => expressions[b] - expressions[a]);
  return emotions[0];
}

// --- RULE-BASED CHALLENGE VALIDATION LOGIC ---
let challengeActive = false;
let challengeType = null;
let challengeAttempts = 0;
let challengePassed = false;

// === UI Helper: status message display ===
const statusDiv = document.createElement('div');
statusDiv.style.position = 'absolute';
statusDiv.style.top = '10px';
statusDiv.style.left = '50%';
statusDiv.style.transform = 'translateX(-50%)';
statusDiv.style.background = 'rgba(0,0,0,0.7)';
statusDiv.style.color = '#fff';
statusDiv.style.padding = '10px 20px';
statusDiv.style.borderRadius = '10px';
statusDiv.style.fontSize = '20px';
statusDiv.style.zIndex = '999';
statusDiv.style.textAlign = 'center';
statusDiv.style.display = 'none';
document.body.append(statusDiv);

// Remove emojis and non-verbal characters for clear voice reading
function cleanForSpeech(text) {
  // Remove all emojis and other pictographs
  return text.replace(/([\p{Emoji_Presentation}\p{Extended_Pictographic}])/gu, '').trim();
}

function speakText(text) {
  const cleanText = cleanForSpeech(text);
  const utter = new SpeechSynthesisUtterance(cleanText);
  utter.lang = 'en-US';
  utter.rate = 1.0;
  utter.pitch = 1.0;
  const voices = window.speechSynthesis.getVoices();
  const femaleVoice = voices.find(v => v.name.toLowerCase().includes('female') || v.name.toLowerCase().includes('woman'));
  if (femaleVoice) utter.voice = femaleVoice;
  window.speechSynthesis.cancel();
  window.speechSynthesis.speak(utter);
}

function showStatus(msg, color = 'white', speak = false) {
  statusDiv.style.display = 'block';
  statusDiv.style.color = color;
  statusDiv.innerHTML = msg;

  if (speak) speakText(msg);
}

function hideStatus() {
  statusDiv.style.display = 'none';
}

// utility: detect blink using eye aspect ratio (EAR)
function getEAR(landmarks) {
  const leftEye = landmarks.getLeftEye();
  const rightEye = landmarks.getRightEye();

  const dist = (p1, p2) => Math.hypot(p1.x - p2.x, p1.y - p2.y);

  const leftEAR = (dist(leftEye[1], leftEye[5]) + dist(leftEye[2], leftEye[4])) /
    (2.0 * dist(leftEye[0], leftEye[3]));
  const rightEAR = (dist(rightEye[1], rightEye[5]) + dist(rightEye[2], rightEye[4])) /
    (2.0 * dist(rightEye[0], rightEye[3]));

  return (leftEAR + rightEAR) / 2.0;
}

// utility: detect head movement
function detectHeadMovement(detections, direction) {
  if (!detections || detections.length === 0) return false;
  const landmarks = detections[0].landmarks;
  const nose = landmarks.getNose()[3]; // middle point of the nose
  const faceBox = detections[0].detection.box;

  const noseXRatio = (nose.x - faceBox.x) / faceBox.width;

  if (direction === 'look-left' && noseXRatio < 0.4) return true;
  if (direction === 'look-right' && noseXRatio > 0.6) return true;

  return false;
}

// utility: detect smile using mouth corners
function detectSmile(landmarks) {
  const mouth = landmarks.getMouth();
  const mouthWidth = Math.hypot(mouth[6].x - mouth[0].x, mouth[6].y - mouth[0].y);
  const mouthHeight = Math.hypot(mouth[9].x - mouth[3].x, mouth[9].y - mouth[3].y);
  return mouthHeight / mouthWidth > 0.32; // slightly lowered threshold for real smiles
}

// === NEW: Random challenge generator ===
function randomChallenge() {
  const challenges = [
    { type: 'blink', text: 'Please blink twice 👁️' },
    { type: 'look-left', text: 'Please look slightly to your left 👈' },
    { type: 'look-right', text: 'Please look slightly to your right 👉' },
    { type: 'smile', text: 'Please smile 😊' },
    { type: 'neutral', text: 'Please keep a neutral face 😐' }
  ];
  return challenges[Math.floor(Math.random() * challenges.length)];
}

// === NEW: Verify challenge per frame ===
function verifyChallenge(challenge, detections) {
  if (!detections.length) return false;
  const det = detections[0];
  const landmarks = det.landmarks;
  const ear = getEAR(landmarks);
  const smile = detectSmile(landmarks);

  switch (challenge.type) {
    case 'blink':
      if (ear < 0.22) challengeAttempts++;
      if (challengeAttempts >= 2) return true;
      break;
    case 'look-left':
      if (detectHeadMovement(detections, 'look-left')) return true;
      break;
    case 'look-right':
      if (detectHeadMovement(detections, 'look-right')) return true;
      break;
    case 'smile':
      if (smile) return true;
      break;
    case 'neutral':
      if (!smile && head === 'center' && ear > 0.25) return true;
      break;
  }
  return false;
}

// === NEW: WASM-based liveness check (from repo) ===
async function wasmLivenessCheck(video) {
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  const imageData = canvas.toDataURL('image/jpeg', 0.4);

  const utf8Encoder = new TextEncoder('utf-8');
  const encodedData = utf8Encoder.encode(imageData);
  const dst = _malloc(encodedData.length + 1);
  HEAPU8.set(encodedData, dst);
  HEAPU8[dst + encodedData.length] = 0;

  const result = _nentendo(dst);
  _free(dst);
  return result; // confidence score
}

video.addEventListener("play", async () => {
  const labeledFaceDescriptors = await getLabeledFaceDescriptions();
  const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors);
  const canvas = faceapi.createCanvasFromMedia(video);
  document.body.append(canvas);
  const displaySize = { width: video.width, height: video.height };
  faceapi.matchDimensions(canvas, displaySize);

  const intervalId = setInterval(async () => {
    const detections = await faceapi
      .detectAllFaces(video)
      .withFaceLandmarks()
      .withFaceDescriptors()
      .withFaceExpressions();

    const resized = faceapi.resizeResults(detections, displaySize);
    const ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    faceapi.draw.drawDetections(canvas, resized);
    faceapi.draw.drawFaceLandmarks(canvas, resized);

    const results = resized.map((d) => faceMatcher.findBestMatch(d.descriptor));

    results.forEach(async (result, i) => {
      if (result._label !== 'unknown') {
        $('#loadgif').hide();

        if (!challengeActive) {
          challengeActive = true;
          const challenge = randomChallenge();
          challengeType = challenge;
          showStatus(`🎯 ${challenge.text}`, '#00BFFF', true);
        }

        const passed = verifyChallenge(challengeType, resized);

        if (passed && !challengePassed) {
          challengePassed = true;
          showStatus("✅ Rule-based challenge passed!", '#00FF00');

          const livenessScore = await wasmLivenessCheck(video);
          console.log("Liveness score:", livenessScore);

          if (livenessScore > 0.9) {
            showStatus("✅ AI-based liveness passed. Marking attendance...", '#00FF00');
            const mood = prediction_string(resized[i]);
            markAtt(result._label, mood || 'neutral');
            setTimeout(() => showStatus("🎉 Attendance marked successfully!", '#00FF00'), 1000);
            clearInterval(intervalId);
          } else {
            showStatus("❌ AI-based liveness failed. Try again.", 'red');
            setTimeout(() => location.reload(), 2000);
          }
        } else if (!challengePassed) {
          showStatus(`⏳ Waiting for action: ${challengeType.text}`, 'yellow');
        }
      }
    });
  }, 300);
});
