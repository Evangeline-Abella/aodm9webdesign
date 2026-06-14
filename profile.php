<?php
session_start();
require_once 'database.php'; 

// Proteksyon: Kung hindi naka-login, ibalik sa login.php para maging ligtas
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Kunin ang ID ng kasalukuyang naka-login na user
$user_id = intval($_SESSION['user_id']);

$success_msg = "";
$error_msg = "";

// Alamin kung "Users" o "users" ang table sa database
$table_check = $conn->query("SHOW TABLES LIKE 'Users'");
$table_name = ($table_check && $table_check->num_rows > 0) ? "Users" : "users";

// PROSESO NG PAG-SAVE AT PAG-UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['update_profile']) || isset($_POST['full_name']))) {
    $name         = $conn->real_escape_string($_POST['full_name']);
    $bio          = $conn->real_escape_string($_POST['bio']);
    $phone        = $conn->real_escape_string($_POST['phone']);
    $email        = $conn->real_escape_string($_POST['email']);
    $address      = $conn->real_escape_string($_POST['home_address']);
    $gender       = $conn->real_escape_string($_POST['gender']);
    $birthday     = $conn->real_escape_string($_POST['birthday']);
    
    $age          = !empty($_POST['age']) ? intval($_POST['age']) : "NULL";
    $height       = $conn->real_escape_string($_POST['height']);
    $weight       = $conn->real_escape_string($_POST['weight']);
    $nationality  = $conn->real_escape_string($_POST['nationality']);
    $birth_place  = $conn->real_escape_string($_POST['birth_place']);
    $civil_status = $conn->real_escape_string($_POST['civil_status']);
    $religion     = $conn->real_escape_string($_POST['religion']);

    $education    = $conn->real_escape_string($_POST['educational_background']);
    $skills       = $conn->real_escape_string($_POST['skills_summary']);
    $achievements = $conn->real_escape_string($_POST['achievements_certifications']);
    $experience   = $conn->real_escape_string($_POST['pre_professional_experience']);
    $references   = $conn->real_escape_string($_POST['character_references']);

    // LOHIKA PARA SA PAG-UPDATE NG PROFILE PICTURE
    $profile_picture_query = "";
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        $file_extension = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Gumawa ng uploads folder kung wala pa ito
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            // Bigyan ng unique na pangalan ang file para hindi magka-duplicate
            $new_file_name = 'user_' . $user_id . '_' . time() . '.' . $file_extension;
            $upload_path = 'uploads/' . $new_file_name;
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path)) {
                // Ihanda ang SQL fragment para sa pag-update ng column
                $profile_picture_query = "Profile_Picture = '$upload_path', ";
            }
        } else {
            $error_msg = "Maling format ng larawan! (JPG, JPEG, PNG, o GIF lamang)";
        }
    }

    // EXECUTE DATABASE QUERY EXECUTION
    $update_query = "UPDATE $table_name SET 
                        Full_Name = '$name', 
                        Bio = '$bio', 
                        Phone_Number = '$phone', 
                        Email = '$email',
                        Home_Address = '$address',
                        Gender = '$gender', 
                        Birthday = " . (!empty($birthday) ? "'$birthday'" : "NULL") . ", 
                        Age = $age,
                        Height = '$height',
                        Weight = '$weight',
                        Nationality = '$nationality',
                        Birth_Place = '$birth_place',
                        Civil_Status = '$civil_status',
                        Religion = '$religion',
                        Educational_Background = '$education',
                        Skills_Summary = '$skills',
                        Achievements_Certifications = '$achievements',
                        Pre_Professional_Experience = '$experience',
                        Character_References = '$references',
                        $profile_picture_query
                        User_ID = $user_id
                     WHERE User_ID = $user_id";

    if (empty($error_msg)) {
        if ($conn->query($update_query)) {
            $success_msg = "Changes saved successfully!";
            $_SESSION['user_name'] = $name; // I-refresh ang top profile name cache kung may session
        } else {
            $error_msg = "Database Error: " . $conn->error;
        }
    }
}

// FETCH CURRENT DATA: Kukunin ang pinakabagong laman ng database para ipakita sa mga inputs
$user_query = $conn->query("SELECT * FROM $table_name WHERE User_ID = $user_id");
$user_data = $user_query ? $user_query->fetch_assoc() : array();

if (!$user_data) {
    $user_data = array();
}

// CASE VARIABLE NORMALIZER
$val_name   = $user_data['Full_Name'] ?? $user_data['full_name'] ?? '';
$val_bio    = $user_data['Bio'] ?? $user_data['bio'] ?? '';
$val_phone  = $user_data['Phone_Number'] ?? $user_data['phone_number'] ?? '';
$val_email  = $user_data['Email'] ?? $user_data['email'] ?? '';
$val_addr   = $user_data['Home_Address'] ?? $user_data['home_address'] ?? '';
$val_gender = $user_data['Gender'] ?? $user_data['gender'] ?? '';
$val_bday   = $user_data['Birthday'] ?? $user_data['birthday'] ?? '';
$val_age    = $user_data['Age'] ?? $user_data['age'] ?? '';
$val_height = $user_data['Height'] ?? $user_data['height'] ?? '';
$val_weight = $user_data['Weight'] ?? $user_data['weight'] ?? '';
$val_nat    = $user_data['Nationality'] ?? $user_data['nationality'] ?? '';
$val_bplace = $user_data['Birth_Place'] ?? $user_data['birth_place'] ?? '';
$val_civil  = $user_data['Civil_Status'] ?? $user_data['civil_status'] ?? '';
$val_rel    = $user_data['Religion'] ?? $user_data['religion'] ?? '';
$val_educ   = $user_data['Educational_Background'] ?? $user_data['educational_background'] ?? '';
$val_skills = $user_data['Skills_Summary'] ?? $user_data['skills_summary'] ?? '';
$val_ach    = $user_data['Achievements_Certifications'] ?? $user_data['achievements_certifications'] ?? '';
$val_exp    = $user_data['Pre_Professional_Experience'] ?? $user_data['pre_professional_experience'] ?? '';
$val_ref    = $user_data['Character_References'] ?? $user_data['character_references'] ?? '';
$val_pic    = $user_data['Profile_Picture'] ?? $user_data['profile_picture'] ?? '';

// Masking Helpers para sa Contact Display
$phone_display = !empty($val_phone) ? htmlspecialchars($val_phone) : '';
$last_two_phone = !empty($phone_display) ? substr($phone_display, -2) : '81';

$email_display = !empty($val_email) ? htmlspecialchars($val_email) : '';
if (!empty($email_display)) {
    $email_parts = explode('@', $email_display);
    $first_letter = substr($email_parts[0], 0, 1);
    $last_letter = substr($email_parts[0], -1);
    $domain = isset($email_parts[1]) ? $email_parts[1] : 'gmail.com';
    $masked_email = $first_letter . str_repeat('*', 8) . $last_letter . '@' . $domain;
} else {
    $masked_email = 'c*********7@gmail.com';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f5f5f5; font-family: -apple-system, Helvetica Neue, Roboto, Arial, sans-serif; color: #333; }
        .main-container { max-width: 520px; margin: 0 auto; background-color: #f5f5f5; min-height: 100vh; padding-bottom: 60px; }
        .header-bar { background: white; padding: 14px 16px; display: flex; align-items: center; border-bottom: 1px solid #e0e0e0; }
        .header-bar a { color: #ff5722; text-decoration: none; font-size: 20px; }
        .header-title { font-size: 18px; font-weight: 500; margin-left: 20px; color: #222; margin-bottom: 0; }
        .avatar-section { background: white; padding: 24px 0; text-align: center; border-bottom: 1px solid #f0f0f0; margin-bottom: 12px; }
        .avatar-circle { width: 80px; height: 80px; border-radius: 50%; background: #e0e0e0; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; color: #fff; font-size: 42px; overflow: hidden; }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
        .btn-edit-avatar { background: white; border: 1px solid #dcdcdc; font-size: 13px; color: #555; padding: 3px 12px; border-radius: 2px; text-decoration: none; display: inline-block; cursor: pointer; }
        .section-header-title { font-size: 12px; color: #757575; padding: 12px 16px 4px; text-transform: uppercase; font-weight: 500; letter-spacing: 0.5px; }
        .fields-group { background: white; margin-bottom: 14px; border-top: 1px solid #efefef; border-bottom: 1px solid #efefef; }
        .field-row { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid #f9f9f9; position: relative; }
        .field-row:last-child { border-bottom: none; }
        .label-text { font-size: 14px; color: #333; width: 140px; flex-shrink: 0; }
        .input-control { border: none; text-align: right; font-size: 14px; color: #555; width: 100%; padding: 2px 24px 2px 0; background: transparent; }
        .input-control:focus { outline: none; color: #000; }
        .textarea-control { border: none; font-size: 14px; color: #555; width: 100%; padding: 12px 16px; background: transparent; resize: none; min-height: 100px; line-height: 1.5; }
        .textarea-control:focus { outline: none; color: #000; }
        select.input-control { direction: rtl; appearance: none; -webkit-appearance: none; }
        .arrow-indicator { position: absolute; right: 16px; color: #bcccbc; font-size: 11px; pointer-events: none; }
        .masked-preview { font-size: 13px; color: #757575; margin-right: 5px; }
        .verify-link { color: #ff5722; font-size: 13px; text-decoration: none; margin-right: 5px; font-weight: 500; }
        .button-wrapper { padding: 16px; }
        .btn-shopee-orange { background-color: #ee4d2d; color: white; width: 100%; border: none; padding: 12px; border-radius: 4px; font-weight: 500; font-size: 15px; text-transform: uppercase; letter-spacing: 0.3px; }
        .btn-shopee-orange:hover { background-color: #d73c1f; }
    </style>
</head>
<body>

<div class="main-container shadow-sm">
    <form method="POST" action="profile.php" enctype="multipart/form-data">
        
        <header class="header-bar sticky-top">
            <a href="index.php"><i class="fas fa-arrow-left"></i></a>
            <h1 class="header-title">Edit Profile</h1>
        </header>

        <?php if(!empty($success_msg)): ?>
            <div class="alert alert-success m-3 py-2 small text-center border-0 rounded-1"><i class="fas fa-check-circle me-1"></i> <?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if(!empty($error_msg)): ?>
            <div class="alert alert-danger m-3 py-2 small text-center border-0 rounded-1"><i class="fas fa-exclamation-triangle me-1"></i> <?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="avatar-section">
            <div class="avatar-circle">
                <?php if(!empty($val_pic) && file_exists($val_pic)): ?>
                    <img src="<?php echo htmlspecialchars($val_pic); ?>" alt="Profile">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <label for="profile_pic" class="btn-edit-avatar"><i class="far fa-edit me-1"></i>Change Photo</label>
            <input type="file" id="profile_pic" name="profile_pic" accept="image/*" style="display: none;" onchange="previewImage(this)">
        </div>

        <div class="section-header-title">Basic Profile</div>
        <div class="fields-group">
            <div class="field-row">
                <span class="label-text">Name</span>
                <input type="text" class="input-control" name="full_name" placeholder="Enter full name" value="<?php echo htmlspecialchars($val_name); ?>" required>
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Bio</span>
                <input type="text" class="input-control" name="bio" placeholder="Add a short description bio statement" value="<?php echo htmlspecialchars($val_bio); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
        </div>

        <div class="section-header-title">Contact Information</div>
        <div class="fields-group">
            <div class="field-row">
                <span class="label-text">Phone</span>
                <div class="d-flex align-items-center justify-content-end w-100" style="padding-right: 20px;">
                    <input type="tel" class="input-control p-0" name="phone" placeholder="Enter Phone Number" value="<?php echo htmlspecialchars($val_phone); ?>" style="max-width: 120px;">
                    <?php if(!empty($val_phone)): ?>
                        <span class="masked-preview ms-1">(*********<?php echo $last_two_phone; ?>)</span>
                    <?php endif; ?>
                </div>
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Email</span>
                <div class="d-flex align-items-center justify-content-end w-100" style="padding-right: 20px;">
                    <input type="email" class="input-control p-0" name="email" placeholder="Enter Email Address" value="<?php echo htmlspecialchars($val_email); ?>" style="max-width: 130px;">
                    <span class="masked-preview ms-1" style="font-size:11px;"><?php echo $masked_email; ?></span>
                    <a href="#" class="verify-link ms-1 small">Verify</a>
                </div>
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Address</span>
                <input type="text" class="input-control" name="home_address" placeholder="e.g. San Jose, Antique" value="<?php echo htmlspecialchars($val_addr); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
        </div>

        <div class="section-header-title">Personal Identification</div>
        <div class="fields-group">
            <div class="field-row">
                <span class="label-text">Age</span>
                <input type="number" class="input-control" name="age" placeholder="e.g. 19" value="<?php echo htmlspecialchars($val_age); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Gender</span>
                <select class="input-control" name="gender">
                    <option value="" <?php echo empty($val_gender) ? 'selected' : ''; ?>>Select Gender</option>
                    <option value="Male" <?php echo ($val_gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($val_gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                </select>
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Birthday</span>
                <input type="date" class="input-control" name="birthday" value="<?php echo htmlspecialchars($val_bday); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Height</span>
                <input type="text" class="input-control" name="height" placeholder="e.g. 5'4\"" value="<?php echo htmlspecialchars($val_height); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Weight</span>
                <input type="text" class="input-control" name="weight" placeholder="e.g. 50kg." value="<?php echo htmlspecialchars($val_weight); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Nationality</span>
                <input type="text" class="input-control" name="nationality" placeholder="e.g. Filipino" value="<?php echo htmlspecialchars($val_nat); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Birth Place</span>
                <input type="text" class="input-control" name="birth_place" placeholder="e.g. Navotas City" value="<?php echo htmlspecialchars($val_bplace); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Civil Status</span>
                <input type="text" class="input-control" name="civil_status" placeholder="e.g. Single" value="<?php echo htmlspecialchars($val_civil); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
            <div class="field-row">
                <span class="label-text">Religion</span>
                <input type="text" class="input-control" name="religion" placeholder="e.g. Roman Catholic" value="<?php echo htmlspecialchars($val_rel); ?>">
                <i class="fas fa-chevron-right arrow-indicator"></i>
            </div>
        </div>

        <div class="section-header-title">Educational Background</div>
        <div class="fields-group">
            <textarea class="textarea-control" name="educational_background" placeholder="TERTIARY: Bachelor of Science in Office Administration (University of Antique)..."><?php echo htmlspecialchars($val_educ); ?></textarea>
        </div>

        <div class="section-header-title">Skills Summary</div>
        <div class="fields-group">
            <textarea class="textarea-control" name="skills_summary" placeholder="• Highly organized and detail-oriented..."><?php echo htmlspecialchars($val_skills); ?></textarea>
        </div>

        <div class="section-header-title">Achievement & Certification</div>
        <div class="fields-group">
            <textarea class="textarea-control" name="achievements_certifications" placeholder="• Civil Service Professional Exam Passer..."><?php echo htmlspecialchars($val_ach); ?></textarea>
        </div>

        <div class="section-header-title">Pre Professional Experience</div>
        <div class="fields-group">
            <textarea class="textarea-control" name="pre_professional_experience" placeholder="• 400-hour On the Job Training..."><?php echo htmlspecialchars($val_exp); ?></textarea>
        </div>

        <div class="section-header-title">Character References</div>
        <div class="fields-group">
            <textarea class="textarea-control" name="character_references" placeholder="1. Mr. Antonio L. Guiawan..."><?php echo htmlspecialchars($val_ref); ?></textarea>
        </div>

        <div class="button-wrapper">
            <button type="submit" name="update_profile" class="btn btn-shopee-orange shadow fw-bold">Save All Profile Data</button>
        </div>

    </form>
</div>

<script>
// Instant image preview feature para sa UI bago i-save sa database
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var avatarCircle = document.querySelector('.avatar-circle');
            avatarCircle.innerHTML = '<img src="' + e.target.result + '" alt="Profile">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>