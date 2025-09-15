<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'ग्रामपंचायत व्यवस्थापन'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts for Marathi -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Noto Sans Devanagari', sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.25);
        }
        
        .card.bg-info {
            background: linear-gradient(135deg, #36b9cc 0%, #3dd5f3 100%) !important;
        }
        
        .card.bg-success {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%) !important;
        }
        
        .card.bg-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;
        }
        
        .card.bg-warning {
            background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%) !important;
        }
        
        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4e73df 0%, #36b9cc 100%);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(50, 50, 93, 0.1), 0 3px 6px rgba(0, 0, 0, 0.08);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            border: none;
        }
        
        .table {
            color: #5a5c69;
        }
        
        .table thead th {
            background-color: #f8f9fc;
            border-color: #e3e6f0;
            color: #5a5c69;
            font-weight: 600;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e3e6f0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .modal-content {
            border: none;
            border-radius: 15px;
        }
        
        .login-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .login-container .bg-primary {
            background: linear-gradient(135deg, #4e73df 0%, #36b9cc 100%) !important;
        }
        
        .sidebar {
            background-color: #f8f9fc;
            min-height: calc(100vh - 56px);
        }
        
        .list-group-item {
            border: none;
            border-radius: 0;
            padding: 15px 20px;
            font-weight: 500;
            color: #5a5c69;
            transition: all 0.3s ease;
        }
        
        .list-group-item:hover {
            background-color: #eaecf4;
            color: #3a3b45;
        }
        
        .list-group-item.active {
            background: linear-gradient(135deg, #4e73df 0%, #36b9cc 100%);
            color: white;
            border-color: transparent;
        }
    </style>
</head>
<body>

<?php if (isset($show_navbar) && $show_navbar): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="bi bi-building me-2"></i>
            ग्रामपंचायत व्यवस्थापन
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="bi bi-speedometer2 me-1"></i>
                        डॅशबोर्ड
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'families.php' ? 'active' : ''; ?>" href="families.php">
                        <i class="bi bi-people me-1"></i>
                        कुटुंब व्यवस्थापन
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'house_tax.php' ? 'active' : ''; ?>" href="house_tax.php">
                        <i class="bi bi-house me-1"></i>
                        घरपट्टी
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'water_tax.php' ? 'active' : ''; ?>" href="water_tax.php">
                        <i class="bi bi-droplet me-1"></i>
                        पाणीपट्टी
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                        <i class="bi bi-file-text me-1"></i>
                        अहवाल
                    </a>
                </li>
            </ul>
            
            <div class="navbar-nav">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo $_SESSION['admin_username']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            बाहेर पडा
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>