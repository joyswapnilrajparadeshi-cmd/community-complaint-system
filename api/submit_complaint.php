<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $reporter_name = $_SESSION['username'];

    $title         = trim($_POST['title']);
    $desc          = trim($_POST['description']);
    $priority      = $_POST['priority'] ?? 'Low';
    $category      = $_POST['category'] ?? '';
    $location      = $_POST['location'] ?? '';
    $latitude      = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null;
    $longitude     = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null;
    $incident_date = $_POST['incident_date'] ?? null;
    $department_id = $_POST['department_id'] ?? null; // <-- Take from form

    $reported_at = date("Y-m-d H:i:s");

    // Insert complaint
    $stmt = $conn->prepare("INSERT INTO complaints 
        (user_id, title, description, priority, category, location, latitude, longitude, reporter_name, department_id, reported_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "isssssdisss",
        $user_id,
        $title,
        $desc,
        $priority,
        $category,
        $location,
        $latitude,
        $longitude,
        $reporter_name,
        $department_id,
        $reported_at
    );

    if ($stmt->execute()) {
        $complaint_id = $stmt->insert_id;
        $stmt->close();

        // Handle multiple evidence files
        if (!empty($_FILES['evidence']['name'][0])) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            foreach ($_FILES['evidence']['name'] as $key => $filename) {
                $tmpName  = $_FILES['evidence']['tmp_name'][$key];
                $filePath = $uploadDir . time() . "_" . basename($filename);

                if (move_uploaded_file($tmpName, $filePath)) {
                    $stmt2 = $conn->prepare("INSERT INTO complaint_media (complaint_id, file_path) VALUES (?, ?)");
                    $stmt2->bind_param("is", $complaint_id, $filePath);
                    $stmt2->execute();
                    $stmt2->close();
                }
            }
        }

        // Handle voice recording (Base64)
        if (!empty($_POST['voice_file'])) {
            $voiceData = $_POST['voice_file'];
            if (strpos($voiceData, 'base64,') !== false) {
                $voiceData = explode('base64,', $voiceData)[1];
            }
            $voiceData = base64_decode($voiceData);

            $voiceDir = '../uploads/';
            if (!is_dir($voiceDir)) mkdir($voiceDir, 0777, true);

            $voicePath = $voiceDir . time() . "_voice.webm";
            file_put_contents($voicePath, $voiceData);

            $stmt3 = $conn->prepare("INSERT INTO complaint_media (complaint_id, file_path) VALUES (?, ?)");
            $stmt3->bind_param("is", $complaint_id, $voicePath);
            $stmt3->execute();
            $stmt3->close();
        }

        header("Location: ../user_dashboard.php?success=Complaint submitted successfully.");
        exit();
    } else {
        header("Location: ../new_complaint.php?error=" . urlencode($stmt->error));
        exit();
    }
} else {
    header("Location: ../new_complaint.php");
    exit();
}
?>
