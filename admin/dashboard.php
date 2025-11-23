<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/config.php';
require_once '../database/connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Create database connection
$database = new Database();
$pdo = $database->getConnection();

// Get statistics
try {
    // Total services
    $stmt = $pdo->query("SELECT COUNT(*) as total_services FROM services");
    $total_services = $stmt->fetch(PDO::FETCH_ASSOC)['total_services'];

    // Total team members
    $stmt = $pdo->query("SELECT COUNT(*) as total_team FROM team_members");
    $total_team = $stmt->fetch(PDO::FETCH_ASSOC)['total_team'];

    // Total messages
    $stmt = $pdo->query("SELECT COUNT(*) as total_messages FROM contact_messages");
    $total_messages = $stmt->fetch(PDO::FETCH_ASSOC)['total_messages'];

    // New messages (last 7 days)
    $stmt = $pdo->query("SELECT COUNT(*) as new_messages FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $new_messages = $stmt->fetch(PDO::FETCH_ASSOC)['new_messages'];

    // Recent messages
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
    $recent_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PrimeTech Admin</title>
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
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #0B5FFF;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .stat-card i {
            font-size: 2.5rem;
            color: #0B5FFF;
            margin-bottom: 15px;
        }
        .brand-logo {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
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
            <a href="dashboard.php" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i>Dashboard
            </a>
            <a href="manage_services.php" class="nav-link">
                <i class="fas fa-laptop-code"></i>Manage Services
            </a>
            <a href="manage_team.php" class="nav-link">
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
            <h1 class="h3">Dashboard</h1>
            <div class="text-muted">
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-laptop-code"></i>
                    <h3><?php echo $total_services; ?></h3>
                    <p class="text-muted mb-0">Total Services</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $total_team; ?></h3>
                    <p class="text-muted mb-0">Team Members</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-envelope"></i>
                    <h3><?php echo $total_messages; ?></h3>
                    <p class="text-muted mb-0">Total Messages</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-bell"></i>
                    <h3><?php echo $new_messages; ?></h3>
                    <p class="text-muted mb-0">New Messages (7 days)</p>
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-clock me-2"></i>Recent Contact Messages
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_messages): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Service</th>
                                            <th>Message</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_messages as $message): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                                            <td><?php echo htmlspecialchars($message['email']); ?></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?php echo htmlspecialchars($message['service'] ?: 'Not specified'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <small><?php echo htmlspecialchars(substr($message['message'], 0, 50)); ?>...</small>
                                            </td>
                                            <td>
                                                <small><?php echo date('M j, Y', strtotime($message['created_at'])); ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $message['status'] == 'new' ? 'warning' : 'success'; ?>">
                                                    <?php echo ucfirst($message['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <a href="../contact.php" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View All Messages
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No messages yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>