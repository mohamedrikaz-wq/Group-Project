<?php
include 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);
    $waste_type = sanitize($_POST['waste_type']);
    $severity = sanitize($_POST['severity']);
    $user_id = $_SESSION['user_id'];
    
    // Handle file upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $filename = time() . '_' . basename($_FILES['image']['name']);
            $target_path = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = $target_path;
            }
        }
    }
    
    // Insert report
    $stmt = $conn->prepare("INSERT INTO reports (user_id, title, location, description, waste_type, severity, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $user_id, $title, $location, $description, $waste_type, $severity, $image_path);
    
    if ($stmt->execute()) {
        $success = "Report submitted successfully!";
        $_POST = array(); // Clear form
    } else {
        $error = "Error submitting report: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report | Clean Community</title>
    <style>
        .report-form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .submit-btn {
            background: #27ae60;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            width: 100%;
        }
        
        .submit-btn:hover {
            background: #219653;
        }
        
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
        }
        
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .preview-image {
            max-width: 200px;
            margin-top: 1rem;
            border-radius: 5px;
            display: none;
        }
    </style>
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('image-preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
        
        function validateForm() {
            const title = document.getElementById('title').value;
            const location = document.getElementById('location').value;
            const description = document.getElementById('description').value;
            
            if (title.trim() === '' || location.trim() === '' || description.trim() === '') {
                alert('Please fill in all required fields');
                return false;
            }
            
            return true;
        }
    </script>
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
    
    <div class="report-form-container">
        <h1>Submit Waste Report</h1>
        <p>Help us keep the community clean by reporting waste issues</p>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="title">Report Title *</label>
                <input type="text" id="title" name="title" value="<?php echo isset($_POST['title']) ? $_POST['title'] : ''; ?>" required placeholder="e.g., Illegal Dumping at Main Street">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" value="<?php echo isset($_POST['location']) ? $_POST['location'] : ''; ?>" required placeholder="e.g., 123 Main St, City">
                </div>
                
                <div class="form-group">
                    <label for="waste_type">Type of Waste *</label>
                    <select id="waste_type" name="waste_type" required>
                        <option value="">Select type</option>
                        <option value="plastic" <?php echo (isset($_POST['waste_type']) && $_POST['waste_type'] == 'plastic') ? 'selected' : ''; ?>>Plastic Waste</option>
                        <option value="organic" <?php echo (isset($_POST['waste_type']) && $_POST['waste_type'] == 'organic') ? 'selected' : ''; ?>>Organic Waste</option>
                        <option value="electronic" <?php echo (isset($_POST['waste_type']) && $_POST['waste_type'] == 'electronic') ? 'selected' : ''; ?>>E-Waste</option>
                        <option value="construction" <?php echo (isset($_POST['waste_type']) && $_POST['waste_type'] == 'construction') ? 'selected' : ''; ?>>Construction Waste</option>
                        <option value="other" <?php echo (isset($_POST['waste_type']) && $_POST['waste_type'] == 'other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="severity">Severity Level *</label>
                    <select id="severity" name="severity" required>
                        <option value="low" <?php echo (isset($_POST['severity']) && $_POST['severity'] == 'low') ? 'selected' : ''; ?>>Low - Minor issue</option>
                        <option value="medium" <?php echo (isset($_POST['severity']) && $_POST['severity'] == 'medium') ? 'selected' : ''; ?>>Medium - Needs attention</option>
                        <option value="high" <?php echo (isset($_POST['severity']) && $_POST['severity'] == 'high') ? 'selected' : ''; ?>>High - Urgent</option>
                        <option value="critical" <?php echo (isset($_POST['severity']) && $_POST['severity'] == 'critical') ? 'selected' : ''; ?>>Critical - Health hazard</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="image">Photo (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                    <img id="image-preview" class="preview-image" alt="Image preview">
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required placeholder="Describe the waste issue in detail..."><?php echo isset($_POST['description']) ? $_POST['description'] : ''; ?></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Submit Report</button>
        </form>
    </div>
</body>
</html>