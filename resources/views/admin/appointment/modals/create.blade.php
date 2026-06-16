<!-- Create Appointment Modal -->
<div class="modal fade" id="addAppointmentModal" tabindex="-1" aria-labelledby="addAppointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ url('admin/appointments/store') }}" method="POST" id="addAppointmentForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- Patient Name + Phone -->
                    <div class="row mb-3">
                        <div class="col-md-6 position-relative">
                            <label for="patient_name">Patient Name</label>
                            <input type="text" class="form-control" id="patient_name" name="patient_name" autocomplete="off" required>
                            <input type="hidden" id="patient_id" name="patient_id">
                            <div id="patient_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone">Phone</label>
                            <input type="text" name="phone" id="appointmentPhone" class="form-control" maxlength="10" required>
                        </div>
                    </div>

                    <!-- Date + Time -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>Time</label>
                            <input type="time" name="time" class="form-control" required>
                        </div>
                    </div>

                    <!-- Doctor + Doctor Type -->
                    <div class="mb-3 position-relative row">
                        <div class="col-md-6">
                            <label for="doctor_name">Doctor</label>
                            <input type="text" id="doctor_name" name="doctor_name" class="form-control" autocomplete="off">
                            <input type="hidden" id="doctor_id" name="doctor_id">
                            <div id="doctor_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="doctor_type">Doctor Type</label>
                            <input type="text" id="doctor_type" name="doctor_type" class="form-control" readonly>
                        </div>
                    </div>

                    <!-- Note -->
                    <div class="mb-3">
                        <label>Note (optional)</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="" disabled selected>Select Status</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="missed">Missed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Appointment</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Styles -->
<style>
.dropdown-menu {
    max-height: 300px;
    overflow-y: auto;
    z-index: 1051;
}
.dropdown-item {
    cursor: pointer;
    padding: 0.5rem 1rem;
}
.dropdown-item:hover {
    background-color: #f8f9fa;
}
</style>

<!-- Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // PATIENT autocomplete — only when input is typed
    setupAutocomplete({
        inputId: 'patient_name',
        hiddenId: 'patient_id',
        dropdownId: 'patient_suggestions',
        url: '/admin/patients/search',
        valueFields: ['name', 'phone'],
        triggerOnFocus: false,
        onSelect: function(item) {
            document.getElementById('appointmentPhone').value = item.phone;
        }
    });

    // DOCTOR autocomplete — always fetch all doctors, on focus and input (show all suggestions)
    setupAutocomplete({
        inputId: 'doctor_name',
        hiddenId: 'doctor_id',
        dropdownId: 'doctor_suggestions',
        url: '/admin/doctors/search',
        valueFields: ['name', 'doctor_type'],
        triggerOnFocus: true,
        forceQueryEmpty: true,  // Always fetch all doctors
        onSelect: function(item) {
            document.getElementById('doctor_type').value = item.doctor_type || '';
        }
    });

    // Clear doctor_type & doctor_id when user types in doctor_name without selection
    const doctorInput = document.getElementById('doctor_name');
    doctorInput.addEventListener('input', function () {
        document.getElementById('doctor_type').value = '';
        document.getElementById('doctor_id').value = '';
    });

    function setupAutocomplete({inputId, hiddenId, dropdownId, url, valueFields, triggerOnFocus = false, onSelect = null, forceQueryEmpty = false}) {
        const input = document.getElementById(inputId);
        const hidden = document.getElementById(hiddenId);
        const dropdown = document.getElementById(dropdownId);
        let mouseDown = false;

        if (!input) return;

        input.addEventListener('input', function () {
            const queryToSend = forceQueryEmpty ? '' : this.value.trim();
            fetchSuggestions(queryToSend);
        });

        if (triggerOnFocus) {
            input.addEventListener('focus', function () {
                const queryToSend = forceQueryEmpty ? '' : this.value.trim();
                fetchSuggestions(queryToSend);
            });
        }

        input.addEventListener('blur', function () {
            setTimeout(() => {
                if (!mouseDown) dropdown.style.display = 'none';
                mouseDown = false;
            }, 200);
        });

        function fetchSuggestions(query) {
            fetch(`${url}?query=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    dropdown.innerHTML = '';
                    if (data.length) {
                        data.forEach(item => {
                            const a = document.createElement('a');
                            a.href = '#';
                            a.classList.add('dropdown-item');
                            a.textContent = valueFields.map(f => item[f]).join(' - ');
                            a.dataset.id = item.id;

                            a.addEventListener('mousedown', () => mouseDown = true);
                            a.addEventListener('click', function (e) {
                                e.preventDefault();
                                input.value = item.name;
                                hidden.value = item.id;
                                if (onSelect) onSelect(item);
                                dropdown.style.display = 'none';
                                mouseDown = false;
                            });

                            dropdown.appendChild(a);
                        });
                        dropdown.style.display = 'block';
                    } else {
                        dropdown.style.display = 'none';
                    }
                });
        }
    }

    // Auto-fill doctor if logged-in user is a doctor
    @if(auth()->check() && auth()->user()->role == 0)
        document.getElementById('doctor_name').value = "{{ auth()->user()->name }}";
        document.getElementById('doctor_id').value = "{{ auth()->user()->id }}";
        document.getElementById('doctor_type').value = "{{ auth()->user()->doctor_type ?? '' }}";
    @endif
});
</script>
