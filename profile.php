<?php
include 'config.php';
session_start();
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user data from database
$user_id = $_SESSION['user_id'];
$message = "";
$messageClass = "";
$user_data = null;
$edit_mode = isset($_GET['edit']) && $_GET['edit'] == '1';

// Create uploads directory if it doesn't exist
$upload_dir = __DIR__ . '/uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Fetch user data from database (needed before form processing)
try {
    $stmt = $pdo->prepare("SELECT id, name, email, created_at, profile_image FROM users WHERE id = :user_id LIMIT 1");
    $stmt->execute([':user_id' => $user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user_data) {
        $message = "User not found";
        $messageClass = "bg-danger";
    }
} catch (PDOException $e) {
    $message = "Database error: " . htmlspecialchars($e->getMessage());
    $messageClass = "bg-danger";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $user_data) {
    $update_fields = [];
    $update_values = [];
    
    // Update name if provided
    if (isset($_POST['name']) && !empty(trim($_POST['name']))) {
        $new_name = trim($_POST['name']);
        $update_fields[] = "name = :name";
        $update_values[':name'] = $new_name;
        $_SESSION['name'] = $new_name; // Update session
    }
    
    // Update password if provided
    if (isset($_POST['new_password']) && !empty($_POST['new_password'])) {
        // Verify old password first
        if (isset($_POST['old_password']) && !empty($_POST['old_password'])) {
            try {
                $check_stmt = $pdo->prepare("SELECT password FROM users WHERE id = :user_id LIMIT 1");
                $check_stmt->execute([':user_id' => $user_id]);
                $current_user = $check_stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($current_user && password_verify($_POST['old_password'], $current_user['password'])) {
                    // Old password is correct, hash new password
                    $hashed_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
                    $update_fields[] = "password = :password";
                    $update_values[':password'] = $hashed_password;
                } else {
                    $message = "Old password is incorrect";
                    $messageClass = "bg-danger";
                }
            } catch (PDOException $e) {
                $message = "Error verifying password: " . htmlspecialchars($e->getMessage());
                $messageClass = "bg-danger";
            }
        } else {
            $message = "Please enter your old password";
            $messageClass = "bg-danger";
        }
    }
    
    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['profile_image'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
            $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $file_ext;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                // Delete old profile image if exists
                if ($user_data && !empty($user_data['profile_image'])) {
                    $old_image_path = __DIR__ . '/' . $user_data['profile_image'];
                    if (file_exists($old_image_path) && strpos($user_data['profile_image'], 'uploads/') === 0) {
                        @unlink($old_image_path);
                    }
                }
                
                $profile_image_path = 'uploads/' . $new_filename;
                $update_fields[] = "profile_image = :profile_image";
                $update_values[':profile_image'] = $profile_image_path;
            } else {
                $message = "Failed to upload image";
                $messageClass = "bg-danger";
            }
        } else {
            $message = "Invalid image file. Only JPEG, PNG, GIF up to 5MB allowed";
            $messageClass = "bg-danger";
        }
    }
    
    // Update database if there are fields to update
    if (!empty($update_fields) && empty($message)) {
        try {
            $update_values[':user_id'] = $user_id;
            $sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = :user_id";
            $update_stmt = $pdo->prepare($sql);
            $update_stmt->execute($update_values);
            
            $message = "Profile updated successfully!";
            $messageClass = "bg-success";
            $edit_mode = false; // Exit edit mode after successful update
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT id, name, email, created_at, profile_image FROM users WHERE id = :user_id LIMIT 1");
            $stmt->execute([':user_id' => $user_id]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $message = "Error updating profile: " . htmlspecialchars($e->getMessage());
            $messageClass = "bg-danger";
        }
    } elseif (empty($update_fields) && empty($message)) {
        $message = "No changes to update";
        $messageClass = "bg-warning";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="style/profile.css">
</head>
<body class="profile-page">
    <div class="form-container">
        <h1>My Profile</h1>
        
        <?php if ($message): ?>
            <div class="toast <?php echo $messageClass ?: 'bg-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($user_data): ?>
            <?php if ($edit_mode): ?>
                <!-- Edit Form -->
                <form method="POST" enctype="multipart/form-data" class="profile-form">
                    <div class="profile-info">
                        <div class="profile-field">
                            <label>Profile Image:</label>
                            <div class="profile-image-container">
                                <?php if (!empty($user_data['profile_image'])): ?>
                                    <img src="<?php echo htmlspecialchars($user_data['profile_image']); ?>" alt="Profile Image" class="profile-img-preview">
                                <?php else: ?>
                                    <div class="profile-img-placeholder">No image</div>
                                <?php endif; ?>
                                <input type="file" name="profile_image" id="profile_image" accept="image/jpeg,image/jpg,image/png,image/gif">
                                <small>Max 5MB. Formats: JPEG, PNG, GIF</small>
                            </div>
                        </div>
                        
                        <div class="profile-field">
                            <label for="name">Name:</label>
                            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user_data['name']); ?>" class="form-input" required>
                        </div>
                        
                        <div class="profile-field">
                            <label>Email:</label>
                            <div class="profile-value readonly">
                                <?php echo htmlspecialchars($user_data['email']); ?>
                                <small>Email cannot be changed</small>
                            </div>
                        </div>
                        
                        <div class="profile-field">
                            <label for="old_password">Old Password:</label>
                            <input type="password" name="old_password" id="old_password" class="form-input" placeholder="Enter old password to change password">
                            <small>Only required if changing password</small>
                        </div>
                        
                        <div class="profile-field">
                            <label for="new_password">New Password:</label>
                            <input type="password" name="new_password" id="new_password" class="form-input" placeholder="Enter new password">
                            <small>Leave blank if not changing password</small>
                        </div>
                        
                        <?php if (isset($user_data['created_at'])): ?>
                        <div class="profile-field">
                            <label>Member Since:</label>
                            <div class="profile-value"><?php echo date('F j, Y', strtotime($user_data['created_at'])); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Save Changes</button>
                        <a href="profile.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            <?php else: ?>
                <!-- View Mode -->
                <div class="profile-info">
                    <div class="profile-field">
                        <label>Profile Image:</label>
                        <div class="profile-value">
                            <?php if (!empty($user_data['profile_image'])): ?>
                                <img src="<?php echo htmlspecialchars($user_data['profile_image']); ?>" alt="Profile Image" class="profile-img">
                            <?php else: ?>
                                <div class="profile-img-placeholder">No image</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="profile-field">
                        <label>Name:</label>
                        <div class="profile-value"><?php echo htmlspecialchars($user_data['name']); ?></div>
                    </div>
                    
                    <div class="profile-field">
                        <label>Email:</label>
                        <div class="profile-value"><?php echo htmlspecialchars($user_data['email']); ?></div>
                    </div>
                    
                    <?php if (isset($user_data['created_at'])): ?>
                    <div class="profile-field">
                        <label>Member Since:</label>
                        <div class="profile-value"><?php echo date('F j, Y', strtotime($user_data['created_at'])); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-actions">
                    <a href="profile.php?edit=1" class="btn-primary">Edit Profile</a>
                    <a href="index.php" class="btn-secondary">← Back to Home</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>