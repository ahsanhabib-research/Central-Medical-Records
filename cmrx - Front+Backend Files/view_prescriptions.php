<?php

include 'database.php';

if (!isset($_SESSION['med_id'])) {
    die("Error: No med_id found in session. Please login first.");
}

$med_id = $_SESSION['med_id'];

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$con->set_charset("utf8mb4");

$query = "SELECT * FROM prescription WHERE MED_ID = ?";
$stmt = $con->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $con->error);
}

$stmt->bind_param("i", $med_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription Viewer | HealthPortal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --secondary: #10b981;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #94a3b8;
            --danger: #ef4444;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #fdf8ff 100%);
            color: var(--dark);
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .header {
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .user-badge {
            background: var(--primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .prescription-grid {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        
        .prescription-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .prescription-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
        }
        
        .card-header {
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            display: flex;
            justify-content: space-between;
        }
        
        .card-body {
            padding: 1.5rem;
            text-align: center;
            position: relative;
        }
        
        .file-icon {
            width: 80px;
            height: 80px;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        
        .file-icon i {
            font-size: 2rem;
            color: var(--primary);
        }
        
        .card-footer {
            padding: 1rem;
            display: flex;
            gap: 0.75rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            flex: 1;
            justify-content: center;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: 1px solid var(--primary);
        }
        
        .btn-primary:hover {
            background: var(--primary-light);
            border-color: var(--primary-light);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--gray);
        }
        
        .btn-outline:hover {
            background: rgba(79, 70, 229, 0.05);
            border-color: var(--primary);
        }
        
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-icon {
            font-size: 3.5rem;
            color: var(--gray);
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }
        
        .empty-state p {
            color: var(--gray);
            max-width: 400px;
            margin: 0 auto;
        }
        
        .status-badge {
            position: absolute;
            top: -12px;
            right: 16px;
            background: var(--secondary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .prescription-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1><i class="fas fa-prescription-bottle-alt"></i> Your Prescriptions</h1>
                <div class="user-badge">
                    <i class="fas fa-user-md"></i>
                    <span>MED ID: <?php echo htmlspecialchars($med_id); ?></span>
                </div>
            </div>

            <div class="prescription-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="prescription-card">
                            <div class="card-header">
                                <span>#<?php echo htmlspecialchars($row['Prescription_Serial']); ?></span>
                                <span><?php echo date('M j, Y', strtotime($row['Prescription_Date'])); ?></span>
                            </div>
                            <div class="card-body">
                                <div class="status-badge">Active</div>
                                <div class="file-icon">
                                    <i class="fas fa-file-prescription"></i>
                                </div>
                                <h3>Prescription</h3>
                                <p class="text-muted">Issued on <?php echo date('F j, Y', strtotime($row['Prescription_Date'])); ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="<?php echo htmlspecialchars($row['Pres_File_Path']); ?>" target="_blank" class="btn btn-outline">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="download.php?file=<?php echo urlencode(basename($row['Pres_File_Path'])); ?>" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-prescription-bottle"></i>
                        </div>
                        <h3>No Prescriptions Found</h3>
                        <p>You don't have any prescriptions yet. When you receive a prescription, it will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>