<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$reporter_name = $_SESSION['username'] ?? '';
include("db.php"); // Make sure $conn is available
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit New Complaint - CivicGuardians</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
/* ===== Styles (same as before) ===== */
body { font-family: 'Roboto', sans-serif; margin:0; padding:0; background: linear-gradient(135deg, #e0f7fa, #b2dfdb); color:#222; overflow-x:hidden; }
.floating-icon { position:absolute; font-size:2rem; color: rgba(0,191,165,0.2); animation: floatUp 15s linear infinite; }
@keyframes floatUp { 0% { transform: translateY(100vh) rotate(0deg); opacity:0; } 50% { opacity:0.5; } 100% { transform: translateY(-10vh) rotate(360deg); opacity:0; } }
header { text-align:center; background: linear-gradient(90deg,#00bfa5,#1de9b6); padding:2rem 1rem; color:#fff; position:relative; overflow:hidden; }
header img.logo { width:100px; margin-bottom:10px; animation: rotateLogo 15s linear infinite; }
header h1 { margin:0; font-size:2.5rem; text-shadow:0 0 20px #00bfa5,0 0 30px #1de9b6; }
header::before{ content:''; position:absolute; width:200%; height:200%; background: radial-gradient(circle, rgba(255,255,255,0.15) 10%, transparent 10%); background-size:50% 50%; animation: rotateBg 30s linear infinite; top:-50%; left:-50%; }
@keyframes rotateBg { 0%{transform:rotate(0deg);} 100%{transform:rotate(360deg);} }
@keyframes rotateLogo { 0%{transform:rotate(0deg);} 100%{transform:rotate(360deg);} }
nav{ display:flex; justify-content:center; flex-wrap:wrap; background:#00695c; padding:0.75rem 0; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
nav a{ color:white; text-decoration:none; margin:0.5rem 1rem; font-size:1.1rem; padding:0.5rem 1.5rem; border-radius:50px; transition: all 0.3s ease; }
nav a:hover{ background:#00bfa5; color:#004d40; box-shadow:0 0 15px #00bfa5,0 0 30px #1de9b6; }
.container{ max-width:800px; margin:3rem auto 5rem; background: linear-gradient(145deg,#ffffff,#e0f7fa); padding:35px 40px; border-radius:20px; box-shadow:0 15px 30px rgba(0,0,0,0.3); position:relative; overflow:hidden; animation: fadeIn 1.5s ease; }
@keyframes fadeIn { 0%{opacity:0; transform:translateY(-30px);} 100%{opacity:1; transform:translateY(0);} }
h2 { text-align: center; font-size: 2rem; color: #00bfa5; margin-bottom: 25px; text-shadow: 1px 1px 2px #004d40; }
label { font-weight:700; margin-bottom:6px; display:block; color:#004d40; }
input, textarea, select { width:100%; padding:12px 15px; margin:10px 0 20px 0; border-radius:12px; border:2px solid #00bfa5; font-size:1rem; transition:0.3s; }
input:focus, textarea:focus, select:focus{ border-color:#1de9b6; box-shadow:0 0 10px rgba(0,191,165,0.5); outline:none; }
textarea{ min-height:140px; }
.char-count { font-size:0.85rem; color:#555; text-align:right; margin-top:-16px; margin-bottom:12px; }
button{ background:linear-gradient(90deg,#00bfa5,#1de9b6); color:white; padding:14px; border:none; border-radius:50px; font-size:1.1rem; cursor:pointer; width:100%; font-weight:bold; box-shadow:0 6px 15px rgba(0,0,0,0.3); transition: all 0.3s ease; animation: pulse 2s infinite; }
button:hover{ transform: translateY(-3px) scale(1.05); box-shadow:0 10px 25px rgba(0,0,0,0.4); background:#1de9b6; }
@keyframes pulse{ 0%,100%{ box-shadow:0 0 20px #00bfa5,0 0 40px #1de9b6; } 50%{ box-shadow:0 0 40px #00bfa5,0 0 70px #1de9b6; } }
#map{ height:350px; border-radius:20px; border:2px solid #00bfa5; margin-bottom:20px; box-shadow:0 5px 15px rgba(0,0,0,0.2); }
#file-names{ font-size:0.9rem; color:#555; margin-top:-15px; margin-bottom:15px; }
.voice-controls{ margin-bottom:15px; }
.voice-controls button{ width:48%; display:inline-block; margin-right:2%; }
.success-msg{color:green; font-weight:bold; margin-bottom:15px; text-align:center;}
.error-msg{color:red; font-weight:bold; margin-bottom:15px; text-align:center;}
footer{ background:#004d40; color:white; text-align:center; padding:2rem 1rem; }
footer a{color:#1de9b6; text-decoration:none;}
footer a:hover{text-decoration:underline;}
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>

<!-- Floating Icons -->
<i class="fas fa-map-marker-alt floating-icon" style="left:10%; animation-delay:0s;"></i>
<i class="fas fa-bug floating-icon" style="left:40%; animation-delay:5s;"></i>
<i class="fas fa-lightbulb floating-icon" style="left:70%; animation-delay:10s;"></i>

<header>
    <a href="index.php"><img src="assets/logo.png" alt="CivicGuardians Logo" class="logo"></a>
    <h1>Smart Community Complaint System</h1>
</header>

<nav>
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="user_dashboard.php"><i class="fas fa-user"></i> Dashboard</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<div class="container">
    <h2>Submit a New Complaint</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg">Complaint submitted successfully!</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="error-msg"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="api/submit_complaint.php" method="POST" enctype="multipart/form-data" novalidate>
        <label for="title">Complaint Title <sup style="color:red">*</sup></label>
        <input type="text" id="title" name="title" maxlength="100" placeholder="Enter title" required>

        <label for="description">Description <sup style="color:red">*</sup></label>
        <textarea id="description" name="description" maxlength="1000" placeholder="Describe the issue..." required></textarea>
        <div class="char-count" id="desc-count">0 / 1000</div>

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="">-- Select Category --</option>
            <option value="Infrastructure">Infrastructure</option>
            <option value="Public Safety">Public Safety</option>
            <option value="Utilities">Utilities</option>
            <option value="Environmental">Environmental</option>
        </select>

        <label for="department">Select Department <sup style="color:red">*</sup></label>
        <select name="department_id" id="department" required>
            <option value="">-- Select Department --</option>
        </select>

        <label for="incident_date">Incident Date & Time</label>
        <input type="datetime-local" id="incident_date" name="incident_date">

        <label for="location">Location <sup style="color:red">*</sup></label>
        <input type="text" id="location" name="location" placeholder="Where did this happen?" required>

        <label for="geo_tagging">Pin Location on Map <sup style="color:red">*</sup></label>
        <div id="map"></div>
        <input type="hidden" id="latitude" name="latitude" required>
        <input type="hidden" id="longitude" name="longitude" required>

        <label for="evidence">Upload Evidence (Images or PDF) - Optional</label>
        <input type="file" id="evidence" name="evidence[]" accept="image/*,application/pdf" multiple>
        <p id="file-names"></p>

        <label for="voice_note">Voice Explanation (Optional)</label>
        <div class="voice-controls">
            <button type="button" id="start-record"><i class="fas fa-microphone"></i> Start Recording</button>
            <button type="button" id="stop-record" disabled><i class="fas fa-stop-circle"></i> Stop Recording</button>
        </div>
        <audio id="audio-playback" controls></audio>
        <input type="hidden" id="voice_file" name="voice_file">

        <button type="submit"><i class="fas fa-paper-plane"></i> Submit Complaint</button>
    </form>
</div>

<script>
const desc = document.getElementById('description');
const descCount = document.getElementById('desc-count');
desc.addEventListener('input', () => { descCount.textContent = `${desc.value.length} / 1000`; });

const evidenceInput = document.getElementById('evidence');
const fileNames = document.getElementById('file-names');
evidenceInput.addEventListener('change', () => {
    const files = Array.from(evidenceInput.files).map(f => f.name);
    fileNames.textContent = files.join(", ");
});

// ===== Leaflet Map =====
const map = L.map('map').setView([12.971598, 77.594566], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let marker;
if(navigator.geolocation){
    navigator.geolocation.getCurrentPosition(pos=>{
        const lat=pos.coords.latitude, lon=pos.coords.longitude;
        marker = L.marker([lat, lon]).addTo(map);
        map.setView([lat, lon],15);
        document.getElementById('latitude').value=lat;
        document.getElementById('longitude').value=lon;
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`)
            .then(res=>res.json()).then(data=>{ document.getElementById('location').value=data.display_name; });
    });
}
map.on('click', e=>{
    if(marker) map.removeLayer(marker);
    marker = L.marker([e.latlng.lat,e.latlng.lng]).addTo(map);
    document.getElementById('latitude').value=e.latlng.lat;
    document.getElementById('longitude').value=e.latlng.lng;
    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
        .then(res=>res.json()).then(data=>{ document.getElementById('location').value=data.display_name; });
});

// ===== Voice Recording =====
let mediaRecorder,audioChunks=[];
const startBtn=document.getElementById('start-record');
const stopBtn=document.getElementById('stop-record');
const audioPlayback=document.getElementById('audio-playback');
const voiceInput=document.getElementById('voice_file');

startBtn.addEventListener('click', async ()=>{
    if(!navigator.mediaDevices){ alert('Your browser does not support audio recording.'); return; }
    const stream = await navigator.mediaDevices.getUserMedia({audio:true});
    mediaRecorder = new MediaRecorder(stream);
    audioChunks=[];
    mediaRecorder.ondataavailable=e=>audioChunks.push(e.data);
    mediaRecorder.onstop=()=>{
        const audioBlob=new Blob(audioChunks,{type:'audio/webm'});
        audioPlayback.src=URL.createObjectURL(audioBlob);
        const reader=new FileReader();
        reader.readAsDataURL(audioBlob);
        reader.onloadend=()=>{ voiceInput.value=reader.result; };
    };
    mediaRecorder.start();
    startBtn.disabled=true;
    stopBtn.disabled=false;
});

stopBtn.addEventListener('click', ()=>{
    mediaRecorder.stop();
    startBtn.disabled=false;
    stopBtn.disabled=true;
});

// ===== Dynamic Department Selection =====
const categorySelect = document.getElementById('category');
const departmentSelect = document.getElementById('department');

categorySelect.addEventListener('change', () => {
    const category = categorySelect.value;
    departmentSelect.innerHTML = '<option>Loading...</option>';

    fetch(`get_departments.php?category=${encodeURIComponent(category)}`)
        .then(res => res.json())
        .then(data => {
            let options = '<option value="">-- Select Department --</option>';
            if(data.length > 0){
                data.forEach(dept => {
                    options += `<option value="${dept.id}">${dept.name}</option>`;
                });
            } else {
                options += '<option value="">No departments available</option>';
            }
            departmentSelect.innerHTML = options;
        })
        .catch(err => {
            console.error(err);
            departmentSelect.innerHTML = '<option value="">Error loading departments</option>';
        });
});
</script>
</body>
</html>
