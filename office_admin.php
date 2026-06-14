<?php 
session_start(); 
require_once 'database.php'; 

$user_id = 1; 

// 1. PROSESO NG PAG-SAVE
if (isset($_POST['update_bsoa'])) {
    $sql = "UPDATE User_Details SET 
            Your_Course = ?, 
            Office_Administration_Topics = ?, 
            Importance_Of_Office_Administration = ?, 
            Career_Opportunities_Related_To_The_Course = ?,
            Objective = ? 
            WHERE User_ID = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", 
        $_POST['title'], 
        $_POST['topics'], 
        $_POST['importance'], 
        $_POST['careers'], 
        $_POST['description'], 
        $user_id);
    
    if ($stmt->execute()) {
        // PAG-REDIRECT: Pagkatapos mag-save, babalik sa page na ito (View Mode)
        header("Location: office_admin.php");
        exit(); 
    }
}

// 2. PAG-FETCH NG DATA
$result = $conn->query("SELECT * FROM User_Details WHERE User_ID = $user_id");
$data = $result->fetch_assoc() ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BSOA Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
            <?php if (!isset($_GET['edit'])): ?>
                <a href="?edit=1" class="btn btn-primary">Edit Details</a>
            <?php else: ?>
                <a href="office_admin.php" class="btn btn-warning">Cancel Edit</a>
            <?php endif; ?>
        </div>

        <div class="card p-4 shadow-sm">
            <?php if (isset($_GET['edit'])): ?>
                <form method="POST">
                    <div class="mb-3"><label class="fw-bold">Course Title</label>
                        <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($data['Your_Course'] ?? ''); ?>">
                    </div>
                    <div class="mb-3"><label class="fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="5"><?php echo htmlspecialchars($data['Objective'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Topics</label>
                        <textarea class="form-control" name="topics" rows="6"><?php echo htmlspecialchars($data['Office_Administration_Topics'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Importance</label>
                        <textarea class="form-control" name="importance" rows="6"><?php echo htmlspecialchars($data['Importance_Of_Office_Administration'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Career Opportunities</label>
                        <textarea class="form-control" name="careers" rows="6"><?php echo htmlspecialchars($data['Career_Opportunities_Related_To_The_Course'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" name="update_bsoa" class="btn btn-success w-100">Save Changes</button>
                </form>
            <?php else: ?>
                <h2 class="text-dark"><?php echo htmlspecialchars($data['Your_Course'] ?? 'Bachelor of Science in Office Administration (BSOA)'); ?></h2>
                <hr>
                <p class="lead text-muted"><?php echo nl2br(htmlspecialchars($data['Objective'] ?? '')); ?></p>
                
                <h4 class="text-primary mt-4">Office Administration Topics</h4>
                <p><?php echo nl2br(htmlspecialchars($data['Office_Administration_Topics'] ?? '')); ?></p>
                
                <h4 class="text-primary mt-4">Importance of Office Administration</h4>
                <p><?php echo nl2br(htmlspecialchars($data['Importance_Of_Office_Administration'] ?? '')); ?></p>
                
                <h4 class="text-primary mt-4">Career Opportunities</h4>
                <p><?php echo nl2br(htmlspecialchars($data['Career_Opportunities_Related_To_The_Course'] ?? '')); ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>