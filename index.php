<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clean Community | Waste Reporting System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        
        /* Navigation */
        nav {
            background: #2c3e50;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo { font-size: 1.5rem; font-weight: bold; }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            padding: 0.5rem;
        }
        
        .nav-links a:hover { background: #34495e; border-radius: 4px; }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(44, 62, 80, 0.8)), 
                        url('https://images.unsplash.com/photo-1557170335-a0b0db5b637f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            color: white;
            text-align: center;
            padding: 6rem 2rem;
        }
        
        .hero h1 { font-size: 3rem; margin-bottom: 1rem; }
        .hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto 2rem; }
        
        .cta-button {
            display: inline-block;
            background: #27ae60;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1rem;
            transition: background 0.3s;
        }
        
        .cta-button:hover { background: #219653; }
        
        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 4rem 2rem;
            background: #f8f9fa;
        }
        
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .feature-card i { 
            font-size: 2.5rem; 
            color: #27ae60;
            margin-bottom: 1rem;
        }
        
        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
        }
        
        .stats { 
            display: flex; 
            justify-content: space-around;
            padding: 2rem;
            background: #27ae60;
            color: white;
        }
        
        .stat-item { text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="logo">♻️ Clean Community</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="report.php">Report Issue</a>
            <?php if(isAdmin()): ?>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
            <?php if(isLoggedIn()): ?>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <h1>Report Waste, Save Spaces</h1>
        <p>Join our community in keeping our environment clean. Report illegal dumping, waste accumulation, and other environmental issues in your area.</p>
        <?php if(isLoggedIn()): ?>
            <a href="report.php" class="cta-button">Report New Issue</a>
        <?php else: ?>
            <a href="login.php" class="cta-button">Get Started</a>
        <?php endif; ?>
    </section>
    
    <!-- Statistics -->
    <?php
    $total_reports = $conn->query("SELECT COUNT(*) as count FROM reports")->fetch_assoc()['count'];
    $resolved_reports = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status='resolved'")->fetch_assoc()['count'];
    $active_users = $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM reports")->fetch_assoc()['count'];
    ?>
    <section class="stats">
        <div class="stat-item">
            <div class="stat-number"><?php echo $total_reports; ?></div>
            <div>Reports Submitted</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $resolved_reports; ?></div>
            <div>Issues Resolved</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $active_users; ?></div>
            <div>Active Users</div>
        </div>
    </section>
    
    <!-- Features -->
    <section class="features">
        <div class="feature-card">
            <div>📱</div>
            <h3>Easy Reporting</h3>
            <p>Submit waste reports in minutes with photos and location details</p>
        </div>
        <div class="feature-card">
            <div>👥</div>
            <h3>Community Driven</h3>
            <p>Work together with neighbors and local authorities</p>
        </div>
        <div class="feature-card">
            <div>📊</div>
            <h3>Track Progress</h3>
            <p>Monitor the status of your reports from submission to resolution</p>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <p>Clean Community Initiative &copy; 2025</p>
        <p>Help us build a cleaner, healthier environment</p>
    </footer>
</body>
</html>