<?php
$page_title = 'कुटुंब व्यवस्थापन - ग्रामपंचायत व्यवस्थापन';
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

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $data = array(
                    'family_head' => $_POST['family_head'],
                    'members' => array_filter($_POST['members'] ?? array()),
                    'address' => $_POST['address'],
                    'phone' => $_POST['phone'],
                    'aadhaar_numbers' => array_filter($_POST['aadhaar_numbers'] ?? array())
                );
                
                if ($gp->createFamily($data)) {
                    $message = 'कुटुंब यशस्वीरीत्या जोडले गेले';
                } else {
                    $error = 'कुटुंब जोडण्यात समस्या आली';
                }
                break;
                
            case 'update':
                $family_id = $_POST['family_id'];
                $data = array(
                    'family_head' => $_POST['family_head'],
                    'members' => array_filter($_POST['members'] ?? array()),
                    'address' => $_POST['address'],
                    'phone' => $_POST['phone'],
                    'aadhaar_numbers' => array_filter($_POST['aadhaar_numbers'] ?? array())
                );
                
                if ($gp->updateFamily($family_id, $data)) {
                    $message = 'कुटुंब यशस्वीरीत्या अपडेट केले गेले';
                } else {
                    $error = 'कुटुंब अपडेट करण्यात समस्या आली';
                }
                break;
                
            case 'delete':
                $family_id = $_POST['family_id'];
                if ($gp->deleteFamily($family_id)) {
                    $message = 'कुटुंब यशस्वीरीत्या काढले गेले';
                } else {
                    $error = 'कुटुंब काढण्यात समस्या आली';
                }
                break;
        }
    }
}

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
                <a href="families.php" class="list-group-item list-group-item-action active">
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
                    <h2><i class="bi bi-people me-2"></i>कुटुंब व्यवस्थापन</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#familyModal" onclick="resetForm()">
                        <i class="bi bi-plus me-1"></i>
                        नवीन कुटुंब
                    </button>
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

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>अनुक्रमांक</th>
                                        <th>कुटुंब मुखी</th>
                                        <th>सदस्य संख्या</th>
                                        <th>पत्ता</th>
                                        <th>फोन</th>
                                        <th>तारीख</th>
                                        <th>क्रिया</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($families)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                अजून कोणतेही कुटुंब नोंदणी झालेली नाही
                                            </div>
                                            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#familyModal" onclick="resetForm()">
                                                <i class="bi bi-plus me-1"></i>
                                                पहिले कुटुंब जोडा
                                            </button>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($families as $index => $family): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($family['family_head']); ?></strong>
                                        </td>
                                        <td>
                                            <?php 
                                            $members = json_decode($family['members'], true) ?: array();
                                            $total_members = count($members) + 1; // +1 for family head
                                            ?>
                                            <span class="badge bg-info">
                                                <?php echo $total_members; ?> सदस्य
                                            </span>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars(substr($family['address'], 0, 50)) . (strlen($family['address']) > 50 ? '...' : ''); ?></small>
                                        </td>
                                        <td>
                                            <i class="bi bi-telephone me-1"></i>
                                            <?php echo htmlspecialchars($family['phone']); ?>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('d/m/Y', strtotime($family['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-info" 
                                                        onclick="viewFamily(<?php echo $family['id']; ?>)" 
                                                        title="पहा">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        onclick="editFamily(<?php echo htmlspecialchars(json_encode($family)); ?>)" 
                                                        title="संपादित करा">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST" style="display: inline;" 
                                                      onsubmit="return confirmDelete('तुम्हाला खरोखर हे कुटुंब काढायचे आहे का?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="family_id" value="<?php echo $family['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="काढा">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Family Modal -->
<div class="modal fade" id="familyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="familyModalTitle">नवीन कुटुंब जोडा</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="familyForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="create">
                    <input type="hidden" name="family_id" id="familyId">
                    
                    <div class="mb-3">
                        <label class="form-label">कुटुंब मुखी नाव <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="family_head" id="familyHead" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">इतर कुटुंब सदस्य</label>
                        <div id="membersContainer">
                            <!-- Dynamic member fields will be added here -->
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addMemberField()">
                            <i class="bi bi-plus me-1"></i>
                            सदस्य जोडा
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">पत्ता <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="address" id="familyAddress" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">फोन नंबर <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" name="phone" id="familyPhone" required 
                               pattern="[0-9]{10}" placeholder="10 अंकी फोन नंबर">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">आधार नंबर</label>
                        <div id="aadhaarContainer">
                            <!-- Dynamic aadhaar fields will be added here -->
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addAadhaarField()">
                            <i class="bi bi-plus me-1"></i>
                            आधार नंबर जोडा
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करा</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">सेव करा</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Family Modal -->
<div class="modal fade" id="viewFamilyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">कुटुंबाची माहिती</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewFamilyContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">बंद करा</button>
            </div>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('familyForm').reset();
    document.getElementById('formAction').value = 'create';
    document.getElementById('familyModalTitle').textContent = 'नवीन कुटुंब जोडा';
    document.getElementById('submitBtn').textContent = 'सेव करा';
    document.getElementById('familyId').value = '';
    document.getElementById('membersContainer').innerHTML = '';
    document.getElementById('aadhaarContainer').innerHTML = '';
}

function editFamily(family) {
    document.getElementById('formAction').value = 'update';
    document.getElementById('familyModalTitle').textContent = 'कुटुंब संपादित करा';
    document.getElementById('submitBtn').textContent = 'अपडेट करा';
    document.getElementById('familyId').value = family.id;
    document.getElementById('familyHead').value = family.family_head;
    document.getElementById('familyAddress').value = family.address;
    document.getElementById('familyPhone').value = family.phone;
    
    // Clear existing fields
    document.getElementById('membersContainer').innerHTML = '';
    document.getElementById('aadhaarContainer').innerHTML = '';
    
    // Add member fields
    const members = JSON.parse(family.members || '[]');
    members.forEach(function(member) {
        addMemberField(member);
    });
    
    // Add aadhaar fields
    const aadhaarNumbers = JSON.parse(family.aadhaar_numbers || '[]');
    aadhaarNumbers.forEach(function(aadhaar) {
        addAadhaarField(aadhaar);
    });
    
    new bootstrap.Modal(document.getElementById('familyModal')).show();
}

function addMemberField(value = '') {
    var container = document.getElementById('membersContainer');
    var div = document.createElement('div');
    div.className = 'input-group mb-2 member-input';
    div.innerHTML = `
        <input type="text" class="form-control" name="members[]" placeholder="सदस्याचे नाव" value="${value}">
        <button type="button" class="btn btn-outline-danger" onclick="removeMemberField(this)">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function addAadhaarField(value = '') {
    var container = document.getElementById('aadhaarContainer');
    var div = document.createElement('div');
    div.className = 'input-group mb-2 aadhaar-input';
    div.innerHTML = `
        <input type="text" class="form-control" name="aadhaar_numbers[]" placeholder="आधार नंबर" maxlength="12" value="${value}">
        <button type="button" class="btn btn-outline-danger" onclick="removeAadhaarField(this)">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function viewFamily(familyId) {
    // Load family details via AJAX
    fetch('view_family.php?id=' + familyId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('viewFamilyContent').innerHTML = data;
            new bootstrap.Modal(document.getElementById('viewFamilyModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('कुटुंबाची माहिती लोड करण्यात समस्या आली');
        });
}
</script>

<?php include '../includes/footer.php'; ?>