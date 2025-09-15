<!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Confirm delete actions
        function confirmDelete(message) {
            return confirm(message || 'तुम्हाला खरोखर हे काढायचे आहे का?');
        }

        // Format currency
        function formatCurrency(amount) {
            return '₹' + parseFloat(amount).toLocaleString('en-IN');
        }

        // Form validation
        function validateForm(formId) {
            var form = document.getElementById(formId);
            var inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            var valid = true;

            inputs.forEach(function(input) {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    valid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            return valid;
        }

        // Add member input field
        function addMemberField() {
            var container = document.getElementById('membersContainer');
            var memberCount = container.querySelectorAll('.member-input').length;
            
            var div = document.createElement('div');
            div.className = 'input-group mb-2 member-input';
            div.innerHTML = `
                <input type="text" class="form-control" name="members[]" placeholder="सदस्याचे नाव">
                <button type="button" class="btn btn-outline-danger" onclick="removeMemberField(this)">
                    <i class="bi bi-trash"></i>
                </button>
            `;
            
            container.appendChild(div);
        }

        // Remove member input field
        function removeMemberField(button) {
            button.parentElement.remove();
        }

        // Add Aadhaar input field
        function addAadhaarField() {
            var container = document.getElementById('aadhaarContainer');
            
            var div = document.createElement('div');
            div.className = 'input-group mb-2 aadhaar-input';
            div.innerHTML = `
                <input type="text" class="form-control" name="aadhaar_numbers[]" placeholder="आधार नंबर" maxlength="12">
                <button type="button" class="btn btn-outline-danger" onclick="removeAadhaarField(this)">
                    <i class="bi bi-trash"></i>
                </button>
            `;
            
            container.appendChild(div);
        }

        // Remove Aadhaar input field
        function removeAadhaarField(button) {
            button.parentElement.remove();
        }

        // Pay tax function
        function payTax(familyId, taxType, year, button) {
            if (confirm('तुम्हाला खरोखर हा कर भरला म्हणून चिन्हांकित करायचा आहे का?')) {
                $.ajax({
                    url: 'pay_tax.php',
                    method: 'POST',
                    data: {
                        family_id: familyId,
                        tax_type: taxType,
                        year: year
                    },
                    success: function(response) {
                        if (response.success) {
                            $(button).closest('tr').find('.status-badge').removeClass('bg-danger').addClass('bg-success').text('भरलेले');
                            $(button).remove();
                            location.reload(); // Refresh to update statistics
                        } else {
                            alert('Error: ' + (response.message || 'कर भरण्यात समस्या आली'));
                        }
                    },
                    error: function() {
                        alert('कर भरण्यात समस्या आली');
                    }
                });
            }
        }

        // Generate taxes for year
        function generateTaxes(year) {
            if (confirm(`तुम्हाला ${year} च्या सर्व कुटुंबांसाठी कर तयार करायचे आहेत का?`)) {
                $.ajax({
                    url: 'generate_taxes.php',
                    method: 'POST',
                    data: { year: year },
                    success: function(response) {
                        if (response.success) {
                            alert(`${response.created} कर तयार केले गेले`);
                            location.reload();
                        } else {
                            alert('Error: ' + (response.message || 'कर तयार करण्यात समस्या आली'));
                        }
                    },
                    error: function() {
                        alert('कर तयार करण्यात समस्या आली');
                    }
                });
            }
        }

        // Print function
        function printReport() {
            window.print();
        }

        // Export to Excel function
        function exportToExcel(tableId, filename) {
            var table = document.getElementById(tableId);
            var wb = XLSX.utils.table_to_book(table);
            XLSX.writeFile(wb, filename + '.xlsx');
        }
    </script>

    <?php if (isset($additional_js)): ?>
        <?php echo $additional_js; ?>
    <?php endif; ?>
</body>
</html>