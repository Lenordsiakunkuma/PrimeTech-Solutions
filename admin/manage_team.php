<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Create uploads directory if it doesn't exist
$upload_dir = '../assets/images/team/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ADD team member
    if (isset($_POST['add_member'])) {
        $name = trim($_POST['name']);
        $role = trim($_POST['role']);
        $bio = trim($_POST['bio']);
        $skills = trim($_POST['skills']);
        $photo = '';

        // Handle file upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['photo'];
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                // Generate unique filename
                $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $name) . '.' . $file_extension;
                $file_path = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $file_path)) {
                    $photo = $filename;
                } else {
                    $error = 'Failed to upload photo.';
                }
            } else {
                $error = 'Invalid file type. Please upload JPG, JPEG, PNG, GIF, or WebP images only.';
            }
        }

        if (empty($error) && !empty($name) && !empty($role)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO team_members (name, role, bio, skills, photo) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $role, $bio, $skills, $photo]);
                $message = 'Team member added successfully!';
            } catch (PDOException $e) {
                $error = 'Error adding team member: ' . $e->getMessage();
            }
        }
    }

    // UPDATE team member
    elseif (isset($_POST['update_member'])) {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $role = trim($_POST['role']);
        $bio = trim($_POST['bio']);
        $skills = trim($_POST['skills']);
        $current_photo = $_POST['current_photo'] ?? '';
        $photo = $current_photo;

        // Handle file upload for update
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['photo'];
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                // Generate unique filename
                $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $name) . '.' . $file_extension;
                $file_path = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $file_path)) {
                    // Delete old photo if it exists
                    if (!empty($current_photo) && file_exists($upload_dir . $current_photo)) {
                        unlink($upload_dir . $current_photo);
                    }
                    $photo = $filename;
                } else {
                    $error = 'Failed to upload photo.';
                }
            } else {
                $error = 'Invalid file type. Please upload JPG, JPEG, PNG, GIF, or WebP images only.';
            }
        }

        if (empty($error) && !empty($name) && !empty($role)) {
            try {
                $stmt = $pdo->prepare("UPDATE team_members SET name = ?, role = ?, bio = ?, skills = ?, photo = ? WHERE id = ?");
                $stmt->execute([$name, $role, $bio, $skills, $photo, $id]);
                $message = 'Team member updated successfully!';
            } catch (PDOException $e) {
                $error = 'Error updating team member: ' . $e->getMessage();
            }
        }
    }

    // DELETE team member
    elseif (isset($_POST['delete_member'])) {
        $id = $_POST['id'];
        
        try {
            // Get member data to delete photo
            $stmt = $pdo->prepare("SELECT photo FROM team_members WHERE id = ?");
            $stmt->execute([$id]);
            $member = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Delete photo file if exists
            if ($member && !empty($member['photo']) && file_exists($upload_dir . $member['photo'])) {
                unlink($upload_dir . $member['photo']);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM team_members WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Team member deleted successfully!';
        } catch (PDOException $e) {
            $error = 'Error deleting team member: ' . $e->getMessage();
        }
    }
}

// FETCH all team members
try {
    $stmt = $pdo->query("SELECT * FROM team_members ORDER BY id DESC");
    $team_members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Team - PrimeTech Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #0F1724, #1e293b);
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(11, 95, 255, 0.2);
            color: white;
        }
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .brand-logo {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .team-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .team-photo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #0B5FFF;
        }
        .photo-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }
        .file-upload-container {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        .file-upload-container:hover {
            border-color: #0B5FFF;
            background: #f0f8ff;
        }
        .file-upload-container.dragover {
            border-color: #0B5FFF;
            background: #e7f3ff;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand-logo">
            <span style="color: white">Prime</span><span style="color: #F59E0B">Tech</span>
            <small class="d-block text-muted" style="font-size: 0.7rem;">Admin Panel</small>
        </div>
        
        <nav class="nav flex-column p-3">
            <a href="dashboard.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i>Dashboard
            </a>
            <a href="manage_services.php" class="nav-link">
                <i class="fas fa-laptop-code"></i>Manage Services
            </a>
            <a href="manage_team.php" class="nav-link active">
                <i class="fas fa-users"></i>Manage Team
            </a>
            <a href="../contact.php" class="nav-link" target="_blank">
                <i class="fas fa-eye"></i>View Site
            </a>
            <div class="mt-4 pt-3 border-top border-secondary">
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Manage Team Members</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                <i class="fas fa-user-plus me-2"></i>Add Team Member
            </button>
        </div>

        <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row">
            <?php foreach ($team_members as $member): ?>
            <div class="col-md-6 mb-4">
                <div class="card team-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <?php if (!empty($member['photo'])): ?>
                                <img src="../assets/images/team/<?php echo htmlspecialchars($member['photo']); ?>" 
                                     alt="<?php echo htmlspecialchars($member['name']); ?>" 
                                     class="team-photo me-3">
                            <?php else: ?>
                                <div class="team-photo me-3 bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user fa-2x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($member['name']); ?></h5>
                                <h6 class="card-subtitle text-primary"><?php echo htmlspecialchars($member['role']); ?></h6>
                            </div>
                        </div>
                        <p class="card-text"><?php echo htmlspecialchars($member['bio']); ?></p>
                        <?php if ($member['skills']): ?>
                        <div class="mb-3">
                            <strong>Skills:</strong>
                            <p class="text-muted small"><?php echo htmlspecialchars($member['skills']); ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Added: <?php echo date('M j, Y', strtotime($member['created_at'])); ?>
                            </small>
                            <div>
                                <button class="btn btn-sm btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editMemberModal"
                                        data-id="<?php echo $member['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($member['name']); ?>"
                                        data-role="<?php echo htmlspecialchars($member['role']); ?>"
                                        data-bio="<?php echo htmlspecialchars($member['bio']); ?>"
                                        data-skills="<?php echo htmlspecialchars($member['skills']); ?>"
                                        data-photo="<?php echo htmlspecialchars($member['photo']); ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this team member?')">
                                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                    <button type="submit" name="delete_member" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($team_members)): ?>
        <div class="text-center py-5">
            <i class="fas fa-users fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Team Members Added Yet</h4>
            <p class="text-muted">Start building your team by adding the first member.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                <i class="fas fa-user-plus me-2"></i>Add First Member
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Team Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">Role/Position *</label>
                                <input type="text" class="form-control" id="role" name="role" required>
                            </div>
                        </div>
                        
                        <!-- Photo Upload -->
                        <div class="mb-3">
                            <label class="form-label">Profile Photo</label>
                            <div class="file-upload-container" id="uploadContainer">
                                <div id="photoPreview" class="mb-3 d-none">
                                    <img id="previewImage" class="photo-preview" src="" alt="Preview">
                                </div>
                                <div id="uploadPlaceholder">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="mb-1">Click to upload or drag and drop</p>
                                    <p class="small text-muted mb-0">JPG, JPEG, PNG, GIF, WebP (Max 5MB)</p>
                                </div>
                                <input type="file" class="d-none" id="photo" name="photo" accept="image/*">
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="document.getElementById('photo').click()">
                                    <i class="fas fa-upload me-1"></i>Choose File
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio/Description</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="skills" class="form-label">Skills (comma separated)</label>
                            <textarea class="form-control" id="skills" name="skills" rows="2" placeholder="e.g., PHP, JavaScript, UI/UX Design"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_member" class="btn btn-primary">Add Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMemberModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Team Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="current_photo" id="edit_current_photo">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_role" class="form-label">Role/Position *</label>
                                <input type="text" class="form-control" id="edit_role" name="role" required>
                            </div>
                        </div>
                        
                        <!-- Photo Upload for Edit -->
                        <div class="mb-3">
                            <label class="form-label">Profile Photo</label>
                            <div class="file-upload-container" id="editUploadContainer">
                                <div id="editPhotoPreview" class="mb-3">
                                    <img id="editPreviewImage" class="photo-preview" src="" alt="Current Photo">
                                </div>
                                <div id="editUploadPlaceholder" class="d-none">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="mb-1">Click to upload or drag and drop</p>
                                    <p class="small text-muted mb-0">JPG, JPEG, PNG, GIF, WebP (Max 5MB)</p>
                                </div>
                                <input type="file" class="d-none" id="edit_photo" name="photo" accept="image/*">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('edit_photo').click()">
                                        <i class="fas fa-upload me-1"></i>Change Photo
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removePhoto()">
                                        <i class="fas fa-trash me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_bio" class="form-label">Bio/Description</label>
                            <textarea class="form-control" id="edit_bio" name="bio" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_skills" class="form-label">Skills (comma separated)</label>
                            <textarea class="form-control" id="edit_skills" name="skills" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_member" class="btn btn-primary">Update Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File upload functionality for Add Modal
        const photoInput = document.getElementById('photo');
        const previewImage = document.getElementById('previewImage');
        const photoPreview = document.getElementById('photoPreview');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const uploadContainer = document.getElementById('uploadContainer');

        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    photoPreview.classList.remove('d-none');
                    uploadPlaceholder.classList.add('d-none');
                }
                reader.readAsDataURL(file);
            }
        });

        // Drag and drop functionality
        uploadContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadContainer.classList.add('dragover');
        });

        uploadContainer.addEventListener('dragleave', function() {
            uploadContainer.classList.remove('dragover');
        });

        uploadContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadContainer.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                photoInput.files = files;
                photoInput.dispatchEvent(new Event('change'));
            }
        });

        // File upload functionality for Edit Modal
        const editPhotoInput = document.getElementById('edit_photo');
        const editPreviewImage = document.getElementById('editPreviewImage');
        const editPhotoPreview = document.getElementById('editPhotoPreview');
        const editUploadPlaceholder = document.getElementById('editUploadPlaceholder');
        const editUploadContainer = document.getElementById('editUploadContainer');

        editPhotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    editPreviewImage.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Drag and drop for edit modal
        editUploadContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            editUploadContainer.classList.add('dragover');
        });

        editUploadContainer.addEventListener('dragleave', function() {
            editUploadContainer.classList.remove('dragover');
        });

        editUploadContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            editUploadContainer.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                editPhotoInput.files = files;
                editPhotoInput.dispatchEvent(new Event('change'));
            }
        });

        // Remove photo function
        function removePhoto() {
            editPreviewImage.src = '';
            editPhotoInput.value = '';
            document.getElementById('edit_current_photo').value = '';
        }

        // Populate edit modal with member data
        document.addEventListener('DOMContentLoaded', function() {
            const editModal = document.getElementById('editMemberModal');
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const role = button.getAttribute('data-role');
                const bio = button.getAttribute('data-bio');
                const skills = button.getAttribute('data-skills');
                const photo = button.getAttribute('data-photo');
                
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_role').value = role;
                document.getElementById('edit_bio').value = bio;
                document.getElementById('edit_skills').value = skills;
                document.getElementById('edit_current_photo').value = photo;
                
                // Set photo preview
                if (photo) {
                    editPreviewImage.src = '../assets/images/team/' + photo;
                } else {
                    editPreviewImage.src = '';
                    editPreviewImage.alt = 'No photo';
                }
            });
        });
    </script>
</body>
</html>