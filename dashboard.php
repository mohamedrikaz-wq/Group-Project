<?php 
include 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's reports
$reports_query = "SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($reports_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reports = $stmt->get_result();

// Handle report deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM reports WHERE id = ? AND user_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("ii", $delete_id, $user_id);
    $delete_stmt->execute();
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Clean Community</title>
    <style>
        .dashboard {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .welcome-banner {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .reports-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
        }
        
        .status-reported { background: #ffeaa7; color: #d35400; }
        .status-in_progress { background: #74b9ff; color: #0984e3; }
        .status-resolved { background: #55efc4; color: #00b894; }
        .status-closed { background: #dfe6e9; color: #636e72; }
        
        .action-buttons a {
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }
        
        .btn-edit { background: #3498db; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-view { background: #2ecc71; color: white; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">♻️ Clean Community</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="report.php">+ New Report</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="dashboard">
        <div class="welcome-banner">
            <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
            <p>Track and manage your waste reports</p>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card">
                <div style="font-size: 2rem; color: #27ae60;"><?php echo $reports->num_rows; ?></div>
                <div>Total Reports</div>
            </div>
            <div class="stat-card">
                <div style="font-size: 2rem; color: #3498db;">
                    <?php 
                    $resolved = $conn->query("SELECT COUNT(*) FROM reports WHERE user_id = $user_id AND status IN ('resolved', 'closed')")->fetch_row()[0];
                    echo $resolved;
                    ?>
                </div>
                <div>Resolved</div>
            </div>
            <div class="stat-card">
                <div style="font-size: 2rem; color: #e74c3c;">
                    <?php 
                    $pending = $conn->query("SELECT COUNT(*) FROM reports WHERE user_id = $user_id AND status IN ('reported', 'in_progress')")->fetch_row()[0];
                    echo $pending;
                    ?>
                </div>
                <div>Pending</div>
            </div>
        </div>
        
        <div class="reports-table">
            <h2 style="padding: 1.5rem; margin: 0;">Your Reports</h2>
            <?php if($reports->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($report = $reports->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $report['id']; ?></td>
                            <td><?php echo $report['title']; ?></td>
                            <td><?php echo $report['location']; ?></td>
                            <td><?php echo ucfirst($report['waste_type']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $report['status']; ?>">
                                    <?php echo str_replace('_', ' ', ucfirst($report['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                            <td class="action-buttons">
                                <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn-view">View</a>
                                <a href="edit_report.php?id=<?php echo $report['id']; ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?php echo $report['id']; ?>" class="btn-delete" onclick="return confirm('Delete this report?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem;">
                    <p>No reports submitted yet.</p>
                    <a href="report.php" style="display: inline-block; margin-top: 1rem; padding: 0.8rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 5px;">
                        Submit Your First Report
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>