<div class="modal fade" id="addPatientModal" tabindex="-1" aria-labelledby="addPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPatientModalLabel">Add Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('admin/patients/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" id="patientPhone" name="phone" class="form-control"
                               onkeypress="validatePhone(event)"
                               oninput="enforcePhoneLength(this)"
                               maxlength="10" required>
                        <small id="patientPhoneError" class="text-danger d-none">Phone number must be exactly 10 digits.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth" id="dobInput" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Age</label>
                            <input type="text" id="ageDisplay" class="form-control bg-light" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function validatePhone(event) {
        var char = String.fromCharCode(event.which);
        if (!char.match(/[0-9]/)) {
            event.preventDefault();
        }
    }

    function enforcePhoneLength(input) {
        let phoneError = document.getElementById("patientPhoneError");
        input.value = input.value.replace(/\D/g, '');
        phoneError.classList.toggle("d-none", input.value.length === 10);
    }

    // Calculate age when DOB changes
    document.addEventListener('DOMContentLoaded', function () {
        const dobInput = document.getElementById('dobInput');
        const ageDisplay = document.getElementById('ageDisplay');

        dobInput.addEventListener('change', function () {
            const dob = new Date(this.value);
            if (!isNaN(dob)) {
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                ageDisplay.value = age + " years";
            } else {
                ageDisplay.value = '';
            }
        });
    });
</script>
