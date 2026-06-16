<!-- Edit Patient Modal -->
<div class="modal fade" id="editPatientModal" tabindex="-1" aria-labelledby="editPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPatientModalLabel">Edit Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPatientForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" id="edit_phone" name="phone" class="form-control"
                               onkeypress="validatePhone(event)"
                               oninput="enforcePhoneLength(this)"
                               maxlength="10" required>
                        <small id="editPhoneError" class="text-danger d-none">Phone number must be exactly 10 digits.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth" id="edit_dobInput" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Age</label>
                            <input type="text" id="edit_ageDisplay" class="form-control bg-light" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" id="edit_joining_date" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX + Validation Script -->
<script>
    $(document).ready(function () {
        // Fetch patient data and open modal
        $('.editPatientBtn').on('click', function () {
            let id = $(this).data('id');

            $.ajax({
                url: '/admin/patients/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#edit_name').val(data.name);
                    $('#edit_phone').val(data.phone);
                    $('#edit_dobInput').val(data.date_of_birth);
                    $('#edit_joining_date').val(data.joining_date);

                    // Calculate age on load
                    calculateAge('#edit_dobInput', '#edit_ageDisplay');

                    $('#editPatientForm').attr('action', '/admin/patients/update/' + id);
                    $('#editPatientModal').modal('show');
                },
                error: function() {
                    alert('Failed to fetch patient details.');
                }
            });
        });

        // Calculate age when DOB changes
        $('#edit_dobInput').on('change', function() {
            calculateAge('#edit_dobInput', '#edit_ageDisplay');
        });

        function calculateAge(dobSelector, ageSelector) {
            const dobVal = $(dobSelector).val();
            if (dobVal) {
                const dob = new Date(dobVal);
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                $(ageSelector).val(age + ' years');
            } else {
                $(ageSelector).val('');
            }
        }
    });

    function validatePhone(event) {
        let char = String.fromCharCode(event.which);
        if (!char.match(/[0-9]/)) {
            event.preventDefault();
        }
    }

    function enforcePhoneLength(input) {
        let phoneError = document.getElementById("editPhoneError");
        input.value = input.value.replace(/\D/g, '');
        phoneError.classList.toggle("d-none", input.value.length === 10);
    }
</script>
