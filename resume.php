<?php 
session_start(); 
require_once 'database.php'; 

// Tinitiyak na konektado ang database connection variable
if (!isset($conn) && isset($link)) { $conn = $link; }

$user_id = 1; 
$message = "";

// 1. PROSESO NG PAG-SAVE SA DATABASE
if (isset($_POST['update_resume'])) {
    // Binago ang 'User_Details' tungo sa 'user_details' (maliit na titik lahat)
    $sql = "UPDATE user_details SET 
            Objective = ?, 
            Skills_And_Talents = ?, 
            Trainings_Seminars = ?, 
            Work_Experience = ?,
            Awards_Achievements = ?
            WHERE User_ID = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", 
        $_POST['objective'], 
        $_POST['skills'], 
        $_POST['trainings'], 
        $_POST['experience'], 
        $_POST['awards'],
        $user_id);
    
    if ($stmt->execute()) {
        // Redirect pabalik sa resume page (View mode) pagkatapos mag-save
        header("Location: resume.php");
        exit();
    }
}

// 2. PAG-FETCH NG DATA
// Ginawang maliit na titik ang pangalan ng talahanayan: 'user_details'
$result = $conn->query("SELECT * FROM user_details WHERE User_ID = $user_id");

if ($result) {
    $data = $result->fetch_assoc() ?? [];
} else {
    $data = [];
}

$edit_mode = isset($_GET['edit']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Resume</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
            <?php if (!$edit_mode): ?>
                <a href="?edit=1" class="btn btn-primary">Edit Resume</a>
            <?php else: ?>
                <a href="resume.php" class="btn btn-warning">Cancel Edit</a>
            <?php endif; ?>
        </div>

        <div class="card p-4 shadow-sm">
            <?php if ($edit_mode): ?>
                <form method="POST" action="resume.php">
                    <h4 class="mb-3">Edit Resume</h4>
                    <div class="mb-3"><label class="fw-bold">Objective</label>
                        <textarea class="form-control" name="objective" rows="3"><?php echo htmlspecialchars($data['Objective'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Skills & Talents</label>
                        <textarea class="form-control" name="skills" rows="4"><?php echo htmlspecialchars($data['Skills_And_Talents'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Trainings & Seminars</label>
                        <textarea class="form-control" name="trainings" rows="4"><?php echo htmlspecialchars($data['Trainings_Seminars'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Work Experience</label>
                        <textarea class="form-control" name="experience" rows="4"><?php echo htmlspecialchars($data['Work_Experience'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Awards & Achievements</label>
                        <textarea class="form-control" name="awards" rows="4"><?php echo htmlspecialchars($data['Awards_Achievements'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" name="update_resume" class="btn btn-success w-100">Save Changes</button>
                </form>
            <?php else: ?>
                <h2 class="text-primary">Resume</h2>
                <hr>
                <h5>Objective</h5>
                <p><?php echo nl2br(htmlspecialchars($data['Objective'] ?? '')); ?></p>
                
                <h5>Skills & Core Competencies</h5>
                <p><?php echo nl2br(htmlspecialchars($data['Skills_And_Talents'] ?? '')); ?></p>

                <h5>Trainings / Seminars Attended</h5>
                <p><?php echo nl2br(htmlspecialchars($data['Trainings_Seminars'] ?? '')); ?></p>

                <h5>Experience / Involvement</h5>
                <p><?php echo nl2br(htmlspecialchars($data['Work_Experience'] ?? '')); ?></p>
                
                <h5>Awards & Achievements</h5>
                <p><?php echo nl2br(htmlspecialchars($data['Awards_Achievements'] ?? '')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>