    <!-- Include this in your Blade file, for example: resources/views/admin/appointments/index.blade.php -->

    <!-- Edit Appointment Modal -->
    <div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="editAppointmentForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <!-- Row: Patient + Phone -->
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <label>Patient</label>
                                <input type="text" class="form-control" id="edit_patient_name" name="patient_name" autocomplete="off" required>
                                <input type="hidden" id="edit_patient_id" name="patient_id">
                                <div id="edit_patient_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                            </div>
                            <div class="col-md-6">
                                <label>Phone</label>
                                <input type="text" id="edit_phone" name="phone" class="form-control" maxlength="10" required>
                            </div>
                        </div>

                        <!-- Row: Date + Time -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Date</label>
                                <input type="date" name="date" id="edit_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label>Time</label>
                                <input type="time" name="time" id="edit_time" class="form-control" required>
                            </div>
                        </div>

                        <!-- Row: Doctor + Doctor Type -->
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <label>Doctor</label>
                                <input type="text" id="edit_doctor_name" name="doctor_name" class="form-control" autocomplete="off">
                                <input type="hidden" id="edit_doctor_id" name="doctor_id">
                                <div id="edit_doctor_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                            </div>
                            <div class="col-md-6">
                                <label>Doctor Type</label>
                                <input type="text" id="edit_doctor_type" name="doctor_type" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- Note -->
                        <div class="mb-3">
                            <label>Note</label>
                            <textarea name="note" id="edit_note" class="form-control" rows="2"></textarea>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" id="edit_status" class="form-control" required>
                                <option value="" disabled>Select Status</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="missed">Missed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // ====================== PATIENT AUTOCOMPLETE ======================
        const editPatientInput = document.getElementById('edit_patient_name');
        const editPatientIdInput = document.getElementById('edit_patient_id');
        const editPhoneInput = document.getElementById('edit_phone');
        const editSuggestionsBox = document.getElementById('edit_patient_suggestions');
        let isMouseDownOnEditSuggestion = false;

        document.addEventListener('click', function (e) {
            if (!editPatientInput.contains(e.target)) {
                editSuggestionsBox.style.display = 'none';
            }
        });

        editPatientInput.addEventListener('input', function () {
            fetch(`/admin/patients/search?query=${encodeURIComponent(this.value.trim())}`)
                .then(res => res.json())
                .then(data => {
                    editSuggestionsBox.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(patient => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.className = 'dropdown-item';
                            item.textContent = `${patient.name} (${patient.phone})`;
                            item.dataset.id = patient.id;
                            item.dataset.name = patient.name;
                            item.dataset.phone = patient.phone;

                            item.addEventListener('mousedown', () => isMouseDownOnEditSuggestion = true);
                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                editPatientInput.value = this.dataset.name;
                                editPatientIdInput.value = this.dataset.id;
                                editPhoneInput.value = this.dataset.phone;
                                editSuggestionsBox.style.display = 'none';
                            });

                            editSuggestionsBox.appendChild(item);
                        });
                        editSuggestionsBox.style.display = 'block';
                    } else {
                        editSuggestionsBox.style.display = 'none';
                    }
                });
        });

        editPatientInput.addEventListener('blur', () => {
            setTimeout(() => {
                if (!isMouseDownOnEditSuggestion) {
                    editSuggestionsBox.style.display = 'none';
                }
                isMouseDownOnEditSuggestion = false;
            }, 200);
        });

        // ====================== DOCTOR AUTOCOMPLETE ======================
        const editDoctorInput = document.getElementById('edit_doctor_name');
        const editDoctorIdInput = document.getElementById('edit_doctor_id');
        const editDoctorTypeInput = document.getElementById('edit_doctor_type');
        const editDoctorBox = document.getElementById('edit_doctor_suggestions');
        let isMouseDownOnEditDoctor = false;

        editDoctorInput.addEventListener('input', function () {
            fetch(`/admin/doctors/search?query=${encodeURIComponent(this.value.trim())}`)
                .then(res => res.json())
                .then(data => {
                    editDoctorBox.innerHTML = '';
                    if (data.length > 0) {
                        // Inside fetch success for doctor autocomplete in edit modal
                        data.forEach(doctor => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.className = 'dropdown-item';
                            item.textContent = `${doctor.name} (${doctor.doctor_type})`; // updated here
                            item.dataset.id = doctor.id;
                            item.dataset.name = doctor.name;
                            item.dataset.type = doctor.doctor_type; // updated here

                            item.addEventListener('mousedown', () => isMouseDownOnEditDoctor = true);
                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                editDoctorInput.value = this.dataset.name;
                                editDoctorIdInput.value = this.dataset.id;
                                editDoctorTypeInput.value = this.dataset.type;
                                editDoctorBox.style.display = 'none';
                            });

                            editDoctorBox.appendChild(item);
                        });

                        editDoctorBox.style.display = 'block';
                    } else {
                        editDoctorBox.style.display = 'none';
                    }
                });
        });

        editDoctorInput.addEventListener('blur', () => {
            setTimeout(() => {
                if (!isMouseDownOnEditDoctor) {
                    editDoctorBox.style.display = 'none';
                }
                isMouseDownOnEditDoctor = false;
            }, 200);
        });

        // ====================== OPEN EDIT MODAL ======================
        $(document).on('click', '.editAppointmentBtn', function () {
            const id = $(this).data('id');

            $.ajax({
                url: `/admin/appointments/${id}`,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#editAppointmentForm').attr('action', '/admin/appointments/update/' + id);

                    // Patient
                    $('#edit_patient_name').val(data.patient?.name || data.name || '');
                    $('#edit_patient_id').val(data.patient_id);
                    $('#edit_phone').val(data.patient?.phone || data.phone || '');

                    // Doctor
                    $('#edit_doctor_name').val(data.doctor?.name || '');
                    $('#edit_doctor_id').val(data.doctor_id || '');
                    $('#edit_doctor_type').val(data.doctor?.type || '');

                    // Others
                    $('#edit_date').val(data.date || '');
                    $('#edit_time').val(data.time || '');
                    $('#edit_note').val(data.note || '');
                    $('#edit_status').val(data.status || '');

                    $('#editAppointmentModal').modal('show');
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    alert('Failed to load appointment details.');
                }
            });
        });
    });
    </script>
