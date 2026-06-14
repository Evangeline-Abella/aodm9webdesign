<?php 
session_start(); 
require_once 'database.php'; 

$user_id = 1; 

// 1. PROSESO NG PAG-SAVE
if (isset($_POST['update_edu_contact'])) {
    // Siguraduhing ang mga column names ay eksakto gaya ng nasa database schema mo
    $sql = "UPDATE User_Details SET 
            Elementary_School = ?, 
            High_School = ?, 
            College = ?, 
            Awards_Achievements = ?, 
            Social_Media_Links = ? 
            WHERE User_ID = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", 
        $_POST['elem'], 
        $_POST['high_school'], 
        $_POST['college'], 
        $_POST['awards'], 
        $_POST['socmed'], 
        $user_id);
    
    if ($stmt->execute()) {
        header("Location: education_contact.php");
        exit();
    }
}

// 2. PAG-FETCH NG DATA
$result = $conn->query("SELECT * FROM User_Details WHERE User_ID = $user_id");
$data = $result->fetch_assoc() ?? [];
$edit_mode = isset($_GET['edit']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Education & Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
            <?php echo !$edit_mode ? '<a href="?edit=1" class="btn btn-primary">Edit Details</a>' : '<a href="education_contact.php" class="btn btn-warning">Cancel</a>'; ?>
        </div>

        <div class="card p-4 shadow-sm">
            <?php if ($edit_mode): ?>
                <form method="POST">
                    <h4 class="text-primary mb-3">Edit Education & Contact</h4>
                    <div class="mb-3"><label class="fw-bold">Elementary School</label>
                        <input type="text" class="form-control" name="elem" value="<?php echo htmlspecialchars($data['Elementary_School'] ?? ''); ?>">
                    </div>
                    <div class="mb-3"><label class="fw-bold">High School</label>
                        <input type="text" class="form-control" name="high_school" value="<?php echo htmlspecialchars($data['High_School'] ?? ''); ?>">
                    </div>
                    <div class="mb-3"><label class="fw-bold">College</label>
                        <input type="text" class="form-control" name="college" value="<?php echo htmlspecialchars($data['College'] ?? ''); ?>">
                    </div>
                    <div class="mb-3"><label class="fw-bold">Awards / Achievements</label>
                        <textarea class="form-control" name="awards" rows="3"><?php echo htmlspecialchars($data['Awards_Achievements'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Social Media Links</label>
                        <input type="url" class="form-control" name="socmed" value="<?php echo htmlspecialchars($data['Social_Media_Links'] ?? ''); ?>" placeholder="https://...">
                    </div>
                    <button type="submit" name="update_edu_contact" class="btn btn-success w-100">Save Changes</button>
                </form>
            <?php else: ?>
                <h4 class="text-primary">Educational Background</h4>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item"><strong>Elementary:</strong> <?php echo htmlspecialchars($data['Elementary_School'] ?? 'N/A'); ?></li>
                    <li class="list-group-item"><strong>High School:</strong> <?php echo htmlspecialchars($data['High_School'] ?? 'N/A'); ?></li>
                    <li class="list-group-item"><strong>College:</strong> <?php echo htmlspecialchars($data['College'] ?? 'N/A'); ?></li>
                    <li class="list-group-item"><strong>Awards:</strong><br><?php echo nl2br(htmlspecialchars($data['Awards_Achievements'] ?? '')); ?></li>
                </ul>
                
                <h4 class="text-primary">Social Media</h4>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Links:</strong> 
                        <?php 
                            $link = $data['Social_Media_Links'] ?? ''; 
                            if (!empty($link)): 
                        ?>
                            <a href="<?php echo htmlspecialchars($link); ?>" target="_blank" class="text-decoration-none">
                                <?php echo htmlspecialchars($link); ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No link provided</span>
                        <?php endif; ?>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>