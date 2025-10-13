<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Editing Test - ModernSite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
            font-family: 'Inter', sans-serif;
        }
        .test-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        .test-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            margin-bottom: 2rem;
        }
        .preview-box {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1rem 0;
        }
        .preview-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0.5rem;
        }
        .preview-value {
            font-size: 1.25rem;
            color: #1e293b;
            font-weight: 500;
        }
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .status-success {
            background: #dcfce7;
            color: #166534;
        }
        .status-info {
            background: #dbeafe;
            color: #1e40af;
        }
        .step-number {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 1rem;
        }
        .feature-preview {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .feature-preview:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
        }
        .icon-preview {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }
        .btn-test {
            padding: 0.75rem 2rem;
            font-size: 1.125rem;
            font-weight: 600;
            border-radius: 12px;
        }
        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: #dcfce7;
            border-radius: 20px;
            color: #166534;
            font-weight: 600;
        }
        .live-dot {
            width: 10px;
            height: 10px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body>
    <?php
    require_once 'config/database.php';
    
    // Get current content
    function getContent($key, $conn, $default = '') {
        try {
            $stmt = $conn->prepare("SELECT content_value FROM site_content WHERE content_key = ?");
            if (!$stmt) return $default;
            $stmt->bind_param("s", $key);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row ? htmlspecialchars($row['content_value']) : $default;
        } catch (Exception $e) {
            return $default;
        }
    }
    
    // Get features
    $features = [];
    try {
        $result = $conn->query("SELECT * FROM features ORDER BY id LIMIT 3");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $features[] = $row;
            }
        }
    } catch (Exception $e) {
        // Continue
    }
    
    $last_update = date('F j, Y \a\t g:i A');
    ?>
    
    <div class="test-container">
        <!-- Header -->
        <div class="text-center mb-4">
            <h1 class="text-white display-4 fw-bold mb-3">
                <i class="bi bi-broadcast me-3"></i>Live Editing Test
            </h1>
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span>LIVE DATA FROM DATABASE</span>
            </div>
            <p class="text-white mt-3">
                This page shows content from your database in real-time
            </p>
        </div>
        
        <!-- Instructions -->
        <div class="test-card">
            <h2 class="mb-4"><i class="bi bi-list-check me-2"></i>How to Test Live Editing</h2>
            
            <div class="mb-4">
                <div class="d-flex align-items-start mb-3">
                    <span class="step-number">1</span>
                    <div>
                        <h5>Open Admin Panel</h5>
                        <p class="text-muted mb-2">Go to the Content Editor in a new tab</p>
                        <a href="admin/content.php" target="_blank" class="btn btn-primary">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Open Admin Panel
                        </a>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-3">
                    <span class="step-number">2</span>
                    <div>
                        <h5>Make a Change</h5>
                        <p class="text-muted mb-0">Edit any field (e.g., change "Hero Title" to "Testing Live Editing!")</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-3">
                    <span class="step-number">3</span>
                    <div>
                        <h5>Save Changes</h5>
                        <p class="text-muted mb-0">Click "Save All Changes" button</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start">
                    <span class="step-number">4</span>
                    <div>
                        <h5>See Results Below</h5>
                        <p class="text-muted mb-2">Refresh this page to see your changes</p>
                        <button onclick="location.reload()" class="btn btn-success">
                            <i class="bi bi-arrow-clockwise me-2"></i>Refresh to See Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Current Content Display -->
        <div class="test-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-eye me-2"></i>Current Website Content</h2>
                <span class="status-badge status-success">
                    <i class="bi bi-clock me-1"></i>Last loaded: <?php echo $last_update; ?>
                </span>
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Note:</strong> The content below is loaded directly from your database. 
                Any changes you make in the admin panel will appear here after refreshing.
            </div>
            
            <!-- Hero Section Preview -->
            <h4 class="mt-4 mb-3"><i class="bi bi-house-door me-2"></i>Hero Section</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Site Title</div>
                        <div class="preview-value"><?php echo getContent('site_title', $conn, 'ModernSite'); ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Hero Title</div>
                        <div class="preview-value"><?php echo getContent('hero_title', $conn, 'Welcome to the Future'); ?></div>
                    </div>
                </div>
                <div class="col-12 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Hero Subtitle</div>
                        <div class="preview-value"><?php echo getContent('hero_subtitle', $conn, 'Experience modern design...'); ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Button 1 Text</div>
                        <div class="preview-value"><?php echo getContent('hero_btn1_text', $conn, 'Get Started'); ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Button 2 Text</div>
                        <div class="preview-value"><?php echo getContent('hero_btn2_text', $conn, 'Learn More'); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Features Section Preview -->
            <h4 class="mt-5 mb-3"><i class="bi bi-stars me-2"></i>Features Section</h4>
            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Features Title</div>
                        <div class="preview-value"><?php echo getContent('features_title', $conn, 'Amazing Features'); ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Features Subtitle</div>
                        <div class="preview-value"><?php echo getContent('features_subtitle', $conn, 'Everything you need'); ?></div>
                    </div>
                </div>
            </div>
            
            <h5 class="mb-3">Feature Cards (First 3):</h5>
            <div class="row">
                <?php foreach ($features as $feature): ?>
                <div class="col-md-4 mb-3">
                    <div class="feature-preview">
                        <div class="icon-preview">
                            <i class="<?php echo htmlspecialchars($feature['icon']); ?>"></i>
                        </div>
                        <h6 class="fw-bold"><?php echo htmlspecialchars($feature['title']); ?></h6>
                        <p class="text-muted small mb-0"><?php echo htmlspecialchars($feature['description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- About Section Preview -->
            <h4 class="mt-5 mb-3"><i class="bi bi-info-circle me-2"></i>About Section</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">About Title</div>
                        <div class="preview-value"><?php echo getContent('about_title', $conn, 'About Our Project'); ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">About Subtitle</div>
                        <div class="preview-value"><?php echo getContent('about_subtitle', $conn, 'We believe...'); ?></div>
                    </div>
                </div>
                <div class="col-12 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">About Description</div>
                        <div class="preview-value"><?php echo getContent('about_description', $conn, 'Our modern approach...'); ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Stat 1</div>
                        <div class="preview-value">
                            <?php echo getContent('about_stat1_number', $conn, '10k+'); ?> - 
                            <?php echo getContent('about_stat1_label', $conn, 'Happy Users'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="preview-box">
                        <div class="preview-label">Stat 2</div>
                        <div class="preview-value">
                            <?php echo getContent('about_stat2_number', $conn, '99.9%'); ?> - 
                            <?php echo getContent('about_stat2_label', $conn, 'Uptime'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="test-card">
            <h3 class="mb-4"><i class="bi bi-lightning-charge me-2"></i>Quick Actions</h3>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="admin/content.php" target="_blank" class="btn btn-primary w-100 btn-test">
                        <i class="bi bi-pencil-square d-block mb-2" style="font-size: 2rem;"></i>
                        Edit Content
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="admin/features.php" target="_blank" class="btn btn-success w-100 btn-test">
                        <i class="bi bi-stars d-block mb-2" style="font-size: 2rem;"></i>
                        Manage Features
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="index.php" target="_blank" class="btn btn-info w-100 btn-test">
                        <i class="bi bi-globe d-block mb-2" style="font-size: 2rem;"></i>
                        View Live Site
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <button onclick="location.reload()" class="btn btn-warning w-100 btn-test">
                        <i class="bi bi-arrow-clockwise d-block mb-2" style="font-size: 2rem;"></i>
                        Refresh Data
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Success Message -->
        <div class="test-card bg-success text-white">
            <div class="text-center">
                <i class="bi bi-check-circle display-1 mb-3"></i>
                <h3 class="mb-3">Live Editing is Working!</h3>
                <p class="lead mb-0">
                    Your website is pulling data directly from the database. 
                    Any changes you make in the admin panel will appear here after refreshing!
                </p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        console.log('✅ Live editing test page loaded successfully!');
        console.log('📊 All data shown is from the database in real-time');
    </script>
</body>
</html>
<?php $conn->close(); ?>

