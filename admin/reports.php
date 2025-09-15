<?php
$page_title = 'अहवाल - ग्रामपंचायत व्यवस्थापन';
$show_navbar = true;
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();

// Check login
if (!$gp->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$active_tab = $_GET['tab'] ?? 'house-tax';

$house_taxes = $gp->getTaxes('house_tax');
$water_taxes = $gp->getTaxes('water_tax');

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
                <a href="water_tax.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-droplet me-2"></i>
                    पाणीपट्टी
                </a>
                <a href="reports.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-file-text me-2"></i>
                    अहवाल
                </a>
            </div>
        </div>
        
        <div class="col-md-10">
            <div class="container-fluid p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-file-text me-2"></i>अहवाल</h2>
                    <div>
                        <button class="btn btn-outline-primary" onclick="printReport()">
                            <i class="bi bi-printer me-1"></i>
                            प्रिंट
                        </button>
                        <button class="btn btn-outline-success" onclick="exportCurrentReport()">
                            <i class="bi bi-download me-1"></i>
                            Excel
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <?php
                $total_families = count($gp->getFamilies());
                $house_total = array_sum(array_column($house_taxes, 'amount'));
                $house_paid = array_sum(array_column(array_filter($house_taxes, function($t) { return $t['paid_status']; }), 'amount'));
                $water_total = array_sum(array_column($water_taxes, 'amount'));
                $water_paid = array_sum(array_column(array_filter($water_taxes, function($t) { return $t['paid_status']; }), 'amount'));
                ?>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-info text-white text-center">
                            <div class="card-body">
                                <h4><?php echo $total_families; ?></h4>
                                <p class="mb-0">एकूण कुटुंबे</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white text-center">
                            <div class="card-body">
                                <h4>₹<?php echo number_format($house_paid + $water_paid); ?></h4>
                                <p class="mb-0">एकूण भरलेले</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark text-center">
                            <div class="card-body">
                                <h4>₹<?php echo number_format(($house_total - $house_paid) + ($water_total - $water_paid)); ?></h4>
                                <p class="mb-0">एकूण थकबाकी</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-primary text-white text-center">
                            <div class="card-body">
                                <h4>₹<?php echo number_format($house_total + $water_total); ?></h4>
                                <p class="mb-0">एकूण कर</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $active_tab === 'house-tax' ? 'active' : ''; ?>" 
                           href="?tab=house-tax">
                            <i class="bi bi-house me-1"></i>
                            घरपट्टी अहवाल
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $active_tab === 'water-tax' ? 'active' : ''; ?>" 
                           href="?tab=water-tax">
                            <i class="bi bi-droplet me-1"></i>
                            पाणीपट्टी अहवाल
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $active_tab === 'summary' ? 'active' : ''; ?>" 
                           href="?tab=summary">
                            <i class="bi bi-bar-chart me-1"></i>
                            संक्षिप्त अहवाल
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <?php if ($active_tab === 'house-tax'): ?>
                <div class="card">
                    <div class="card-header">
                        <h5>घरपट्टी संपूर्ण अहवाल</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="reportTable">
                                <thead>
                                    <tr>
                                        <th>अनुक्रमांक</th>
                                        <th>कुटुंब मुखी</th>
                                        <th>वर्ष</th>
                                        <th>रक्कम</th>
                                        <th>स्थिती</th>
                                        <th>भरल्याची तारीख</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($house_taxes)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            अजून घरपट्टी नोंदी नाहीत
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($house_taxes as $index => $tax): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($tax['family_head']); ?></td>
                                        <td><?php echo $tax['year']; ?></td>
                                        <td>₹<?php echo number_format($tax['amount']); ?></td>
                                        <td>
                                            <?php if ($tax['paid_status']): ?>
                                                <span class="badge bg-success">भरलेले</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">थकबाकी</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($tax['paid_date']): ?>
                                                <?php echo date('d/m/Y', strtotime($tax['paid_date'])); ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php elseif ($active_tab === 'water-tax'): ?>
                <div class="card">
                    <div class="card-header">
                        <h5>पाणीपट्टी संपूर्ण अहवाल</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="reportTable">
                                <thead>
                                    <tr>
                                        <th>अनुक्रमांक</th>
                                        <th>कुटुंब मुखी</th>
                                        <th>वर्ष</th>
                                        <th>रक्कम</th>
                                        <th>स्थिती</th>
                                        <th>भरल्याची तारीख</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($water_taxes)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            अजून पाणीपट्टी नोंदी नाहीत
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($water_taxes as $index => $tax): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($tax['family_head']); ?></td>
                                        <td><?php echo $tax['year']; ?></td>
                                        <td>₹<?php echo number_format($tax['amount']); ?></td>
                                        <td>
                                            <?php if ($tax['paid_status']): ?>
                                                <span class="badge bg-success">भरलेले</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">थकबाकी</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($tax['paid_date']): ?>
                                                <?php echo date('d/m/Y', strtotime($tax['paid_date'])); ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php else: // Summary tab ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>वर्षानुसार घरपट्टी सारांश</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>वर्ष</th>
                                            <th>एकूण</th>
                                            <th>भरलेले</th>
                                            <th>थकबाकी</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $house_summary = array();
                                        foreach ($house_taxes as $tax) {
                                            if (!isset($house_summary[$tax['year']])) {
                                                $house_summary[$tax['year']] = ['total' => 0, 'paid' => 0];
                                            }
                                            $house_summary[$tax['year']]['total'] += $tax['amount'];
                                            if ($tax['paid_status']) {
                                                $house_summary[$tax['year']]['paid'] += $tax['amount'];
                                            }
                                        }
                                        ?>
                                        <?php foreach ($house_summary as $year => $data): ?>
                                        <tr>
                                            <td><?php echo $year; ?></td>
                                            <td>₹<?php echo number_format($data['total']); ?></td>
                                            <td class="text-success">₹<?php echo number_format($data['paid']); ?></td>
                                            <td class="text-danger">₹<?php echo number_format($data['total'] - $data['paid']); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>वर्षानुसार पाणीपट्टी सारांश</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>वर्ष</th>
                                            <th>एकूण</th>
                                            <th>भरलेले</th>
                                            <th>थकबाकी</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $water_summary = array();
                                        foreach ($water_taxes as $tax) {
                                            if (!isset($water_summary[$tax['year']])) {
                                                $water_summary[$tax['year']] = ['total' => 0, 'paid' => 0];
                                            }
                                            $water_summary[$tax['year']]['total'] += $tax['amount'];
                                            if ($tax['paid_status']) {
                                                $water_summary[$tax['year']]['paid'] += $tax['amount'];
                                            }
                                        }
                                        ?>
                                        <?php foreach ($water_summary as $year => $data): ?>
                                        <tr>
                                            <td><?php echo $year; ?></td>
                                            <td>₹<?php echo number_format($data['total']); ?></td>
                                            <td class="text-success">₹<?php echo number_format($data['paid']); ?></td>
                                            <td class="text-danger">₹<?php echo number_format($data['total'] - $data['paid']); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function exportCurrentReport() {
    const activeTab = '<?php echo $active_tab; ?>';
    let filename;
    
    switch(activeTab) {
        case 'house-tax':
            filename = 'घरपट्टी_अहवाल_' + new Date().toISOString().split('T')[0];
            break;
        case 'water-tax':
            filename = 'पाणीपट्टी_अहवाल_' + new Date().toISOString().split('T')[0];
            break;
        default:
            filename = 'संक्षिप्त_अहवाल_' + new Date().toISOString().split('T')[0];
    }
    
    exportToExcel('reportTable', filename);
}
</script>

<?php include '../includes/footer.php'; ?>