<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch complaint details
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM complaints WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $complaint = $result->fetch_assoc();
    if (!$complaint) {
        echo "Complaint not found.";
        exit();
    }
}

// Update complaint
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $description = $_POST['description'];

    $query = "UPDATE complaints SET title = ?, category = ?, status = ?, priority = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $title, $category, $status, $priority, $description, $id);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?status=success&message=" . urlencode("Complaint updated successfully!"));
    } else {
        header("Location: admin_dashboard.php?status=error&message=" . urlencode("Failed to update complaint."));
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Complaint</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0f0f1a;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .edit-container {
            background: rgba(20, 20, 35, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(255, 65, 108, 0.6), 0 0 40px rgba(106, 79, 191, 0.4);
            width: 550px;
            max-width: 95%;
            animation: fadeIn 0.6s ease-in-out;
        }

        .edit-container h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
            background: linear-gradient(90deg, #ff416c, #6a4fbf);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 10px rgba(255, 65, 108, 0.8);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #ddd;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 8px rgba(255, 65, 108, 0.8);
        }

        .form-group textarea {
            resize: vertical;
        }

        .form-group button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #ff416c, #6a4fbf);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            text-shadow: 0 0 6px rgba(0,0,0,0.6);
        }

        .form-group button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(255, 65, 108, 0.8), 0 0 25px rgba(106, 79, 191, 0.6);
        }

        /* Guidelines box */
        #priority-guidelines {
            display: none;
            margin-top: 12px;
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-left: 5px solid #ff416c;
            border-radius: 10px;
            font-size: 14px;
            color: #ccc;
        }

        #priority-guidelines h3 {
            margin-top: 0;
            color: #ff416c;
            font-size: 16px;
        }

        .guidelines-toggle {
            display: inline-block;
            margin-top: 5px;
            color: #ff416c;
            font-size: 14px;
            text-decoration: underline;
            cursor: pointer;
            transition: color 0.3s;
        }

        .guidelines-toggle:hover {
            color: #6a4fbf;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <h1>Edit Complaint</h1>
        <form method="POST" action="edit_complaint.php">
            <input type="hidden" name="id" value="<?= $complaint['id'] ?>">
            
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($complaint['title']) ?>" required>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="<?= htmlspecialchars($complaint['category']) ?>" required>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="Pending Review" <?= $complaint['status'] === 'Pending Review' ? 'selected' : '' ?>>Pending Review</option>
                    <option value="In Progress" <?= $complaint['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="Resolved" <?= $complaint['status'] === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                </select>
            </div>

            <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority" name="priority" required>
                    <option value="Low" <?= $complaint['priority'] === 'Low' ? 'selected' : '' ?>>Low</option>
                    <option value="Medium" <?= $complaint['priority'] === 'Medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="High" <?= $complaint['priority'] === 'High' ? 'selected' : '' ?>>High</option>
                </select>
            </div>

            <div class="form-group">
                <a class="guidelines-toggle" onclick="toggleGuidelines(event)">Guidelines to Edit Priority</a>
                <div id="priority-guidelines">
                    <h3>Priority Guidelines</h3>
                    <ul>
                        <li><strong>High:</strong> Urgent issues impacting safety or essential services. <br><em>Examples:</em> Sewage leak, open wires, major road damage.</li>
                        <li><strong>Medium:</strong> Important but not urgent. <br><em>Examples:</em> Damaged signboard, noise complaints, blocked footpath.</li>
                        <li><strong>Low:</strong> Minor concerns with no immediate impact. <br><em>Examples:</em> Faded paint, overgrown plants, cosmetic issues.</li>
                    </ul>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5"><?= htmlspecialchars($complaint['description']) ?></textarea>
            </div>

            <div class="form-group">
                <button type="submit">Update Complaint</button>
            </div>
        </form>
    </div>

    <script>
        function toggleGuidelines(e) {
            e.preventDefault();
            const box = document.getElementById('priority-guidelines');
            box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
        }
    </script>
</body>
</html>
