<?php
$page_title = 'प्रशासक लॉगिन - ग्रामपंचायत व्यवस्थापन';
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();

// Redirect if already logged in
if ($gp->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($gp->login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'अवैध लॉगिन माहिती';
    }
}

include '../includes/header.php';
?>

<div class="login-container">
    <div class="container-fluid vh-100">
        <div class="row h-100">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-primary">
                <div class="text-white text-center">
                    <h1 class="display-4 mb-4">🏛️</h1>
                    <h2 class="mb-3">ग्रामपंचायत व्यवस्थापन</h2>
                    <p class="lead">आपल्या गावाच्या प्रगतीसाठी डिजिटल सेवा</p>
                    <div class="mt-4">
                        <small class="text-white-50">
                            <i class="bi bi-shield-check me-1"></i>
                            सुरक्षित आणि विश्वसनीय
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <div class="card shadow-lg" style="width: 400px;">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4">प्रशासक लॉगिन</h3>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <?php echo $error; ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" id="loginForm">
                            <div class="mb-3">
                                <label class="form-label">वापरकर्ता नाव</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control" name="username" 
                                           placeholder="admin" required value="<?php echo $_POST['username'] ?? ''; ?>">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">संकेतशब्द</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" name="password" 
                                           placeholder="Admin@123" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                लॉगिन करा
                            </button>
                        </form>

                        <div class="mt-4 text-center text-muted">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                डीफॉल्ट: admin / Admin@123
                            </small>
                        </div>

                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                सिस्टम वेळ: <?php echo date('d/m/Y H:i:s'); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const username = document.querySelector('input[name="username"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    
    if (!username || !password) {
        e.preventDefault();
        alert('कृपया वापरकर्ता नाव आणि संकेतशब्द टाका');
    }
});
</script>

<?php include '../includes/footer.php'; ?>