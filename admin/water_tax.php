<?php
$page_title = 'पाणीपट्टी व्यवस्थापन - ग्रामपंचायत व्यवस्थापन';
$show_navbar = true;
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();

// Check login
if (!$gp->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';
$selected_year = $_GET['year'] ?? date('Y');

// Handle tax generation
if (isset($_POST['generate_taxes'])) {
    $year = $_POST['year'];
    $created = $gp->generateTaxesForYear($year);
    if ($created !== false) {
        $message = "$created कर तयार केले गेले वर्ष $year साठी";
    } else {
        $error = 'कर तयार करण्यात समस्या आली';
    }
}

$water_taxes = $gp->getTaxes('water_tax', $selected_year);
$families = $gp->getFamilies();

include '../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 sidebar">
            <div class="list-group list-group-flush">
                <a href="dashboard.php" class="list-group-item list-group-item-action">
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
                <a href="water_tax.php" class="list-group-item list-group-item-action active">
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
                    <h2><i class="bi bi-droplet me-2"></i>पाणीपट्टी व्यवस्थापन</h2>
                    <div class="d-flex align-items-center">
                        <form method="GET" class="d-flex me-3">
                            <select name="year" class="form-select me-2" onchange="this.form.submit()">
                                <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo $selected_year == $y ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </form>
                        <button class="btn btn-primary" onclick="generateTaxes(<?php echo $selected_year; ?>)">
                            <i class="bi bi-plus me-1"></i>
                            <?php echo $selected_year; ?> चे कर तयार करा
                        </button>
                    </div>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Tax Statistics -->
                <?php if (!empty($water_taxes)): ?>
                <div class="row mb-4">
                    <?php
                    $total_amount = 0;
                    $paid_amount = 0;
                    $paid_count = 0;
                    $total_count = count($water_taxes);
                    
                    foreach ($water_taxes as $tax) {
                        $total_amount += $tax['amount'];
                        if ($tax['paid_status']) {
                            $paid_amount += $tax['amount'];
                            $paid_count++;
                        }
                    }
                    $pending_amount = $total_amount - $paid_amount;
                    $pending_count = $total_count - $paid_count;
                    ?>
                    
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h4><?php echo $total_count; ?></h4>
                                <p class="mb-0">एकूण नोंदी</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h4>₹<?php echo number_format($paid_amount); ?></h4>
                                <p class="mb-0">भरलेले (<?php echo $paid_count; ?>)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body text-center">
                                <h4>₹<?php echo number_format($pending_amount); ?></h4>
                                <p class="mb-0">थकबाकी (<?php echo $pending_count; ?>)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h4>₹<?php echo number_format($total_amount); ?></h4>
                                <p class="mb-0">एकूण रक्कम</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="taxTable">
                                <thead>
                                    <tr>
                                        <th>अनुक्रमांक</th>
                                        <th>कुटुंब मुखी</th>
                                        <th>वर्ष</th>
                                        <th>रक्कम</th>
                                        <th>स्थिती</th>
                                        <th>भरल्याची तारीख</th>
                                        <th>क्रिया</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($water_taxes)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                <?php echo $selected_year; ?> साठी अजून पाणीपट्टी तयार केली गेली नाही
                                            </div>
                                            <?php if (!empty($families)): ?>
                                            <button class="btn btn-primary mt-2" onclick="generateTaxes(<?php echo $selected_year; ?>)">
                                                <i class="bi bi-plus me-1"></i>
                                                <?php echo $selected_year; ?> चे कर तयार करा
                                            </button>
                                            <?php else: ?>
                                            <div class="mt-2">
                                                <a href="families.php" class="btn btn-outline-primary">
                                                    <i class="bi bi-people me-1"></i>
                                                    आधी कुटुंबे जोडा
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($water_taxes as $index => $tax): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($tax['family_head']); ?></strong>
                                        </td>
                                        <td><?php echo $tax['year']; ?></td>
                                        <td>₹<?php echo number_format($tax['amount']); ?></td>
                                        <td>
                                            <?php if ($tax['paid_status']): ?>
                                                <span class="badge bg-success status-badge">भरलेले</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger status-badge">थकबाकी</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($tax['paid_date']): ?>
                                                <small><?php echo date('d/m/Y', strtotime($tax['paid_date'])); ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!$tax['paid_status']): ?>
                                                <button class="btn btn-sm btn-success" 
                                                        onclick="payTax(<?php echo $tax['family_id']; ?>, 'water_tax', <?php echo $tax['year']; ?>, this)">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    भरले म्हणून चिन्हांकित करा
                                                </button>
                                            <?php else: ?>
                                                <span class="text-success">
                                                    <i class="bi bi-check-circle"></i>
                                                    भरले
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php if (!empty($water_taxes)): ?>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                एकूण <?php echo count($water_taxes); ?> नोंदी
                            </small>
                            <div>
                                <button class="btn btn-outline-primary btn-sm" onclick="printReport()">
                                    <i class="bi bi-printer me-1"></i>
                                    प्रिंट
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="exportToExcel('taxTable', 'पाणीपट्टी_<?php echo $selected_year; ?>')">
                                    <i class="bi bi-download me-1"></i>
                                    Excel
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>