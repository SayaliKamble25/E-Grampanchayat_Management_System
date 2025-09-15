<?php
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();

// Check login
if (!$gp->isLoggedIn()) {
    echo '<div class="alert alert-danger">Unauthorized access</div>';
    exit;
}

$family_id = $_GET['id'] ?? '';

if (empty($family_id)) {
    echo '<div class="alert alert-danger">Family ID is required</div>';
    exit;
}

$family = $gp->getFamily($family_id);

if (!$family) {
    echo '<div class="alert alert-danger">Family not found</div>';
    exit;
}

$members = json_decode($family['members'], true) ?: array();
$aadhaar_numbers = json_decode($family['aadhaar_numbers'], true) ?: array();

// Get family taxes
$family_taxes = $gp->getTaxes(null, null);
$family_tax_records = array_filter($family_taxes, function($tax) use ($family_id) {
    return $tax['family_id'] == $family_id;
});
?>

<div class="row">
    <div class="col-md-6">
        <h5 class="mb-3">कुटुंबाची माहिती</h5>
        
        <table class="table table-borderless">
            <tr>
                <td><strong>कुटुंब मुखी:</strong></td>
                <td><?php echo htmlspecialchars($family['family_head']); ?></td>
            </tr>
            <tr>
                <td><strong>पत्ता:</strong></td>
                <td><?php echo htmlspecialchars($family['address']); ?></td>
            </tr>
            <tr>
                <td><strong>फोन:</strong></td>
                <td><?php echo htmlspecialchars($family['phone']); ?></td>
            </tr>
            <tr>
                <td><strong>नोंदणी तारीख:</strong></td>
                <td><?php echo date('d/m/Y', strtotime($family['created_at'])); ?></td>
            </tr>
        </table>

        <h6 class="mt-4 mb-3">कुटुंब सदस्य (<?php echo count($members) + 1; ?>)</h6>
        <ol class="list-group list-group-numbered">
            <li class="list-group-item">
                <?php echo htmlspecialchars($family['family_head']); ?>
                <span class="badge bg-primary">मुखी</span>
            </li>
            <?php foreach ($members as $member): ?>
            <li class="list-group-item"><?php echo htmlspecialchars($member); ?></li>
            <?php endforeach; ?>
        </ol>

        <?php if (!empty($aadhaar_numbers)): ?>
        <h6 class="mt-4 mb-3">आधार नंबर</h6>
        <ul class="list-group">
            <?php foreach ($aadhaar_numbers as $aadhaar): ?>
            <li class="list-group-item">
                <i class="bi bi-credit-card me-2"></i>
                <?php echo htmlspecialchars($aadhaar); ?>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <h5 class="mb-3">कराची माहिती</h5>
        
        <?php if (empty($family_tax_records)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            या कुटुंबासाठी अजून कर तयार केले गेले नाहीत
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>प्रकार</th>
                        <th>वर्ष</th>
                        <th>रक्कम</th>
                        <th>स्थिती</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($family_tax_records as $tax): ?>
                    <tr>
                        <td>
                            <?php if ($tax['tax_type'] == 'house_tax'): ?>
                                <i class="bi bi-house me-1"></i> घरपट्टी
                            <?php else: ?>
                                <i class="bi bi-droplet me-1"></i> पाणीपट्टी
                            <?php endif; ?>
                        </td>
                        <td><?php echo $tax['year']; ?></td>
                        <td>₹<?php echo number_format($tax['amount']); ?></td>
                        <td>
                            <?php if ($tax['paid_status']): ?>
                                <span class="badge bg-success">भरलेले</span>
                            <?php else: ?>
                                <span class="badge bg-danger">थकबाकी</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php
        $total_amount = array_sum(array_column($family_tax_records, 'amount'));
        $paid_amount = array_sum(array_column(array_filter($family_tax_records, function($t) { return $t['paid_status']; }), 'amount'));
        $pending_amount = $total_amount - $paid_amount;
        ?>
        
        <div class="mt-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="text-success">
                                <strong>₹<?php echo number_format($paid_amount); ?></strong>
                                <br><small>भरलेले</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-danger">
                                <strong>₹<?php echo number_format($pending_amount); ?></strong>
                                <br><small>थकबाकी</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-primary">
                                <strong>₹<?php echo number_format($total_amount); ?></strong>
                                <br><small>एकूण</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>