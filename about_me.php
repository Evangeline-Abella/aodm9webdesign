<?php 
session_start(); 
require_once 'database.php'; 

$user_id = 1; // ID ng user sa database

// 1. PROSESO NG PAG-SAVE
$message = "";
if (isset($_POST['update_profile'])) {
    $stmt = $conn->prepare("UPDATE User_Details SET 
        Welcome_Message = ?, 
        Course_And_Year = ?, 
        Short_Intro = ?, 
        Personal_Background = ?, 
        Hobbies_And_Interests = ?, 
        Skills_And_Talents = ?, 
        Career_Goals = ? 
        WHERE User_ID = ?");
    
    $stmt->bind_param("sssssssi", 
        $_POST['welcome'], 
        $_POST['course_year'], 
        $_POST['intro'], 
        $_POST['background'], 
        $_POST['hobbies'], 
        $_POST['skills'], 
        $_POST['goals'], 
        $user_id);
    
    if ($stmt->execute()) {
        // PAG-REDIRECT: Pagkatapos mag-save, babalik siya sa page na ito (View Mode)
        header("Location: about_me.php");
        exit(); // Importante ang exit() pagkatapos ng header
    }
}

// 2. PAG-FETCH NG DATA
$result = $conn->query("SELECT * FROM User_Details WHERE User_ID = $user_id");
$user = $result->fetch_assoc();

// Kung walang laman, gawing empty array para walang error
if (!$user) {
    $user = ['Welcome_Message'=>'', 'Course_And_Year'=>'', 'Short_Intro'=>'', 'Personal_Background'=>'', 'Hobbies_And_Interests'=>'', 'Skills_And_Talents'=>'', 'Career_Goals'=>''];
}

$edit_mode = isset($_GET['edit']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Me</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5" style="max-width: 800px;">
        <div class="d-flex justify-content-between mb-3">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
            <?php echo !$edit_mode ? '<a href="about_me.php?edit=1" class="btn btn-primary">Edit Profile</a>' : '<a href="about_me.php" class="btn btn-warning">Cancel</a>'; ?>
        </div>

        <div class="card p-4 shadow-sm">
            <?php if ($edit_mode): ?>
                <form method="POST">
                    <div class="mb-3"><label class="fw-bold">Welcome Message</label>
                        <textarea class="form-control" name="welcome" rows="3"><?php echo htmlspecialchars($user['Welcome_Message']); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Course and Year</label>
                        <input type="text" class="form-control" name="course_year" value="<?php echo htmlspecialchars($user['Course_And_Year']); ?>">
                    </div>
                    <div class="mb-3"><label class="fw-bold">Short Introduction</label>
                        <textarea class="form-control" name="intro" rows="3"><?php echo htmlspecialchars($user['Short_Intro']); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Personal Background</label>
                        <textarea class="form-control" name="background" rows="4"><?php echo htmlspecialchars($user['Personal_Background']); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Hobbies and Interests</label>
                        <textarea class="form-control" name="hobbies" rows="4"><?php echo htmlspecialchars($user['Hobbies_And_Interests']); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Skills and Talents</label>
                        <textarea class="form-control" name="skills" rows="4"><?php echo htmlspecialchars($user['Skills_And_Talents']); ?></textarea>
                    </div>
                    <div class="mb-3"><label class="fw-bold">Career Goals</label>
                        <textarea class="form-control" name="goals" rows="4"><?php echo htmlspecialchars($user['Career_Goals']); ?></textarea>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-success w-100">Save Changes</button>
                </form>
            <?php else: ?>
                <h2>About Me</h2>
                <hr>
                <p class="lead"><?php echo nl2br(htmlspecialchars($user['Welcome_Message'])); ?></p>
                <h5><strong>Course:</strong> <?php echo htmlspecialchars($user['Course_And_Year']); ?></h5>
                <hr>
                <h5>Short Introduction</h5>
                <p><?php echo nl2br(htmlspecialchars($user['Short_Intro'])); ?></p>
                <h5>Personal Background</h5>
                <p><?php echo nl2br(htmlspecialchars($user['Personal_Background'])); ?></p>
                <h5>Hobbies and Interests</h5>
                <p><?php echo nl2br(htmlspecialchars($user['Hobbies_And_Interests'])); ?></p>
                <h5>Skills and Talents</h5>
                <p><?php echo nl2br(htmlspecialchars($user['Skills_And_Talents'])); ?></p>
                <h5>Career Goals</h5>
                <p><?php echo nl2br(htmlspecialchars($user['Career_Goals'])); ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>