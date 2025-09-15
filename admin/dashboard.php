<?php
$page_title = 'डॅशबोर्ड - ग्रामपंचायत व्यवस्थापन';
$show_navbar = true;
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();

// Check login
if (!$gp->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$stats = $gp->getDashboardStats();

include '../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 sidebar">
            <div class="list-group list-group-flush">
                <a href="dashboard.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-speedometer2 me-2"></i>
                    डॅशबोर्ड
                </a>
                <a href="families.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i>
                    कुटुंब व्यवस्थापन
                </a>
                <a href="house_tax.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-house me-2"></i>
                    घरपट्टी
                </a>
                <a href="water_tax.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-droplet me-2"></i>
                    पाणीपट्टी
                </a>
                <a href="reports.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-file-text me-2"></i>
                    अहवाल
                </a>
            </div>
        </div>
        
        <div class="col-md-10">
            <div class="container-fluid p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-speedometer2 me-2"></i>डॅशबोर्ड</h2>
                    <div>
                        <button class="btn btn-outline-primary me-2" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>
                            रिफ्रेश
                        </button>
                        <small class="text-muted">
                            शेवटचे अपडेट: <?php echo date('d/m/Y H:i:s'); ?>
                        </small>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?php echo $stats['total_families'] ?? 0; ?></h4>
                                        <p class="mb-0">एकूण कुटुंबे</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people fs-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small><i class="bi bi-arrow-right me-1"></i>कुटुंब व्यवस्थापन पहा</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4>₹<?php echo number_format($stats['paid_house_tax'] ?? 0); ?></h4>
                                        <p class="mb-0">भरलेली घरपट्टी</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-house-check fs-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small><i class="bi bi-arrow-right me-1"></i>घरपट्टी पहा</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4>₹<?php echo number_format($stats['paid_water_tax'] ?? 0); ?></h4>
                                        <p class="mb-0">भरलेली पाणीपट्टी</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-droplet-fill fs-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small><i class="bi bi-arrow-right me-1"></i>पाणीपट्टी पहा</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <?php 
                                        $total_pending = ($stats['pending_house_tax'] ?? 0) + ($stats['pending_water_tax'] ?? 0);
                                        ?>
                                        <h4>₹<?php echo number_format($total_pending); ?></h4>
                                        <p class="mb-0">थकबाकी एकूण</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-exclamation-triangle fs-1"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small><i class="bi bi-arrow-right me-1"></i>अहवाल पहा</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Statistics -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="bi bi-house me-2"></i>घरपट्टी स्थिती</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>भरलेली</span>
                                    <span class="text-success fw-bold">₹<?php echo number_format($stats['paid_house_tax'] ?? 0); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>थकबाकी</span>
                                    <span class="text-danger fw-bold">₹<?php echo number_format($stats['pending_house_tax'] ?? 0); ?></span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">एकूण</span>
                                    <span class="fw-bold">₹<?php echo number_format($stats['total_house_tax'] ?? 0); ?></span>
                                </div>
                                
                                <?php if (($stats['total_house_tax'] ?? 0) > 0): ?>
                                <div class="progress mt-3" style="height: 10px;">
                                    <?php 
                                    $paid_percentage = (($stats['paid_house_tax'] ?? 0) / ($stats['total_house_tax'] ?? 1)) * 100;
                                    ?>
                                    <div class="progress-bar bg-success" style="width: <?php echo $paid_percentage; ?>%"></div>
                                </div>
                                <small class="text-muted">भरलेले: <?php echo number_format($paid_percentage, 1); ?>%</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="bi bi-droplet me-2"></i>पाणीपट्टी स्थिती</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>भरलेली</span>
                                    <span class="text-success fw-bold">₹<?php echo number_format($stats['paid_water_tax'] ?? 0); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>थकबाकी</span>
                                    <span class="text-danger fw-bold">₹<?php echo number_format($stats['pending_water_tax'] ?? 0); ?></span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">एकूण</span>
                                    <span class="fw-bold">₹<?php echo number_format($stats['total_water_tax'] ?? 0); ?></span>
                                </div>
                                
                                <?php if (($stats['total_water_tax'] ?? 0) > 0): ?>
                                <div class="progress mt-3" style="height: 10px;">
                                    <?php 
                                    $paid_percentage = (($stats['paid_water_tax'] ?? 0) / ($stats['total_water_tax'] ?? 1)) * 100;
                                    ?>
                                    <div class="progress-bar bg-primary" style="width: <?php echo $paid_percentage; ?>%"></div>
                                </div>
                                <small class="text-muted">भरलेले: <?php echo number_format($paid_percentage, 1); ?>%</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="bi bi-lightning me-2"></i>त्वरित कार्ये</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="d-grid">
                                            <a href="families.php" class="btn btn-outline-primary">
                                                <i class="bi bi-people me-2"></i>
                                                नवीन कुटुंब जोडा
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-grid">
                                            <button class="btn btn-outline-success" onclick="generateTaxes(<?php echo date('Y'); ?>)">
                                                <i class="bi bi-plus-circle me-2"></i>
                                                <?php echo date('Y'); ?> चे कर तयार करा
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-grid">
                                            <a href="reports.php" class="btn btn-outline-info">
                                                <i class="bi bi-file-text me-2"></i>
                                                अहवाल पहा
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-grid">
                                            <button class="btn btn-outline-warning" onclick="printReport()">
                                                <i class="bi bi-printer me-2"></i>
                                                डॅशबोर्ड प्रिंट
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>