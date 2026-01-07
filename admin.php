<?php
include 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

// Get all reports
$reports_query = "SELECT r.*, u.username FROM reports r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC";
$reports_result = $conn->query($reports_query);

// Update report status
if (isset($_POST['update_status'])) {
    $report_id = intval($_POST['report_id']);
    $status = sanitize($_POST['status']);
    
    $update_stmt = $conn->prepare("UPDATE reports SET status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $status, $report_id);
    $update_stmt->execute();
    
    header("Location: admin.php");
    exit();
}

// Delete report
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $delete_stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    $delete_stmt->bind_param("i", $delete_id);
    $delete_stmt->execute();
    
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Clean Community</title>
    <style>
        .admin-container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .admin-stat {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .reports-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .report-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .status-select {
            padding: 0.5rem;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn-update {
            background: #3498db;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .report-image {
            max-width: 200px;
            border-radius: 5px;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">♻️ Clean Community</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Panel</h1>
            <p>Manage all reports and system settings</p>
        </div>
        
        <div class="admin-stats">
            <div class="admin-stat">
                <div style="font-size: 2rem;"><?php echo $reports_result->num_rows; ?></div>
                <div>Total Reports</div>
            </div>
            <div class="admin-stat">
                <div style="font-size: 2rem; color: #e74c3c;">
                    <?php 
                    $pending = $conn->query("SELECT COUNT(*) FROM reports WHERE status IN ('reported', 'in_progress')")->fetch_row()[0];
                    echo $pending;
                    ?>
                </div>
                <div>Pending</div>
            </div>
            <div class="admin-stat">
                <div style="font-size: 2rem; color: #27ae60;">
                    <?php 
                    $resolved = $conn->query("SELECT COUNT(*) FROM reports WHERE status IN ('resolved', 'closed')")->fetch_row()[0];
                    echo $resolved;
                    ?>
                </div>
                <div>Resolved</div>
            </div>
            <div class="admin-stat">
                <div style="font-size: 2rem; color: #3498db;">
                    <?php 
                    $users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
                    echo $users;
                    ?>
                </div>
                <div>Total Users</div>
            </div>
        </div>
        
        <h2>All Reports</h2>
        <div class="reports-grid">
            <?php if($reports_result->num_rows > 0): ?>
                <?php while($report = $reports_result->fetch_assoc()): ?>
                <div class="report-card">
                    <div class="report-header">
                        <div>
                            <strong>Report #<?php echo $report['id']; ?></strong>
                            <div>by <?php echo $report['username']; ?></div>
                        </div>
                        <div>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="reported" <?php echo $report['status'] == 'reported' ? 'selected' : ''; ?>>Reported</option>
                                    <option value="in_progress" <?php echo $report['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="resolved" <?php echo $report['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="closed" <?php echo $report['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                            <a href="?delete=<?php echo $report['id']; ?>" class="btn-delete" onclick="return confirm('Delete this report?')">Delete</a>
                        </div>
                    </div>
                    
                    <h3><?php echo $report['title']; ?></h3>
                    <p><strong>Location:</strong> <?php echo $report['location']; ?></p>
                    <p><strong>Type:</strong> <?php echo ucfirst($report['waste_type']); ?></p>
                    <p><strong>Severity:</strong> <?php echo ucfirst($report['severity']); ?></p>
                    <p><strong>Description:</strong> <?php echo $report['description']; ?></p>
                    
                    <?php if($report['image_path']): ?>
                        <img src="<?php echo $report['image_path']; ?>" alt="Report Image" class="report-image">
                    <?php endif; ?>
                    
                    <div style="margin-top: 1rem; color: #777; font-size: 0.9rem;">
                        Submitted: <?php echo date('M d, Y H:i', strtotime($report['created_at'])); ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; background: white; border-radius: 8px;">
                    <p>No reports found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>