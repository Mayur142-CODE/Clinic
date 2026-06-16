@extends('layouts.admin')

@section('content')

@if($appointment->status != 'completed')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center gap-4">
    <h5 class="mb-0">Create Prescription</h5>

    <h4 class="mb-0 text-primary fw-bold">
        Token #{{ $appointment->token_number }}
    </h4>

    @if($appointment->patient->prescriptions->count() > 0)
        <span class="badge bg-warning text-dark">Old</span>
    @else
        <span class="badge bg-success">New</span>
    @endif
</div>


    <div class="card-body">
        <form action="{{ url('/admin/prescriptions/store') }}" method="POST">
            @csrf

            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
            <input type="hidden" name="patient_id" value="{{ $appointment->patient->id }}">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Patient Name</label>
                    <input type="text" class="form-control" value="{{ $appointment->patient->name }}" readonly>
                </div>
                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" class="form-control" value="{{ $appointment->patient->phone }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Date of Birth</label>
                    <input type="text" class="form-control" value="{{ $appointment->patient->date_of_birth ? \Carbon\Carbon::parse($appointment->patient->date_of_birth)->format('d-m-Y') : 'N/A' }}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Age</label>
                    <input type="text" class="form-control" value="{{ $appointment->patient->date_of_birth ? \Carbon\Carbon::parse($appointment->patient->date_of_birth)->age . ' years' : 'N/A' }}" readonly>
                </div>
                <div class="col-md-4">
                    <label>Date of Joining</label>
                    <input type="text" class="form-control" value="{{ $appointment->patient->joining_date ? \Carbon\Carbon::parse($appointment->patient->joining_date)->format('d-m-Y') : 'N/A' }}" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label>Diagnosis</label>
                <textarea name="diagnosis" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>

            <hr>
            <h5>Medicines</h5>
            <div id="medicineRepeater">
                <div class="medicine-group row mb-2">
                    <div class="col-md-3 position-relative">
                        <input type="text" class="form-control medicine-input" name="medicines[0][medicine_name]" placeholder="Search Medicine" autocomplete="off" required>
                        <input type="hidden" name="medicines[0][medicine_id]" class="medicine-id">
                        <div class="autocomplete-suggestions"></div>
                    </div>
                    <div class="col-md-2">
                        <select name="medicines[0][dosage]" class="form-control" required>
                            <option value="">Dosage</option>
                            <option value="1-0-1">1-0-1</option>
                            <option value="1-1-1">1-1-1</option>
                            <option value="0-1-0">0-1-0</option>
                            <option value="1-0-0">1-0-0</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="medicines[0][duration]" class="form-control" required>
                            <option value="">Days</option>
                            @for($i = 1; $i <= 30; $i++)
                                <option value="{{ $i }}">{{ $i }} Day{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="medicines[0][instruction]" class="form-control" placeholder="Instruction">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-medicine">Remove</button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-info mb-3" id="addMedicine">Add Another Medicine</button>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">Save Prescription</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card mt-4">
    <div class="card-header">Prescription History</div>
    <div class="card-body">
        @if($appointment->patient->prescriptions->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Phone</th>
                            <th>Appointment Date</th>
                            <th>Time</th>
                            <th>Prescripted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointment->patient->prescriptions as $prescription)
                        <tr>
                            <td>{{ $prescription->patient->name }}</td>
                            <td>{{ $prescription->patient->phone }}</td>
                            <td>{{ optional($prescription->appointment)->date }}</td>
                            <td>{{ optional($prescription->appointment)->time }}</td>
                            <td>{{ $prescription->created_at->format('d-m-Y h:i A') }}</td>
                            <td>
                                <a href="{{ url('/admin/prescriptions/show/' . $prescription->id) }}" class="btn btn-sm btn-primary" target="_blank">View</a>
                                <a href="{{ url('/admin/prescriptions/sendWhatsapp/' . $prescription->id) }}" class="btn btn-sm btn-success" target="_blank">📱 WhatsApp</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>No previous prescriptions found for this patient.</p>
        @endif
    </div>
</div>

<style>
.autocomplete-suggestions {
    position: absolute;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 9999;
    width: calc(100% - 2px);
    max-height: 200px;
    overflow-y: auto;
    display: none;
    margin-top: -1px;
}

.autocomplete-suggestions div {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}

.autocomplete-suggestions div:last-child {
    border-bottom: none;
}

.autocomplete-suggestions div:hover,
.autocomplete-suggestions div.active {
    background: #f5f5f5;
}

.autocomplete-suggestions .text-muted {
    color: #6c757d;
    cursor: default;
}

.autocomplete-suggestions .text-danger {
    color: #dc3545;
    cursor: default;
}
</style>

<script>
$(document).ready(function() {
    let medicineIndex = 1;

    // Add new medicine row
    $('#addMedicine').on('click', function () {
        let durationOptions = `<option value="">Days</option>`;
        for (let i = 1; i <= 30; i++) {
            durationOptions += `<option value="${i}">${i} Day${i > 1 ? 's' : ''}</option>`;
        }

        let row = `
        <div class="medicine-group row mb-2">
            <div class="col-md-3 position-relative">
                <input type="text" class="form-control medicine-input" name="medicines[${medicineIndex}][medicine_name]" placeholder="Search Medicine" autocomplete="off" required>
                <input type="hidden" name="medicines[${medicineIndex}][medicine_id]" class="medicine-id">
                <div class="autocomplete-suggestions"></div>
            </div>
            <div class="col-md-2">
                <select name="medicines[${medicineIndex}][dosage]" class="form-control" required>
                    <option value="">Dosage</option>
                    <option value="1-0-1">1-0-1</option>
                    <option value="1-1-1">1-1-1</option>
                    <option value="0-1-0">0-1-0</option>
                    <option value="1-0-0">1-0-0</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="medicines[${medicineIndex}][duration]" class="form-control" required>
                    ${durationOptions}
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="medicines[${medicineIndex}][instruction]" class="form-control" placeholder="Instruction">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-medicine">Remove</button>
            </div>
        </div>`;

        $('#medicineRepeater').append(row);
        medicineIndex++;
    });

    // Remove medicine row
    $(document).on('click', '.remove-medicine', function () {
        $(this).closest('.medicine-group').remove();
    });

    // Medicine search functionality
// Medicine search functionality
$(document).on('input', '.medicine-input', function () {
    const input = $(this);
    const query = input.val().trim();
    const container = input.closest('.col-md-3');
    const suggestionBox = container.find('.autocomplete-suggestions');

    if (query.length === 0) {
        suggestionBox.hide();
        return;
    }

    suggestionBox.html('<div class="text-muted p-2">Searching...</div>').show();

    clearTimeout(input.data('timeout'));
    input.data('timeout', setTimeout(function() {
        $.ajax({
            url: '{{ route("medicines.search") }}',
            method: 'GET',
            data: { query: query },
            success: function (response) {
                // Check if response is an array
                if (!Array.isArray(response)) {
                    suggestionBox.html('<div class="text-danger p-2">Invalid data format</div>').show();
                    return;
                }

                if (response.length === 0) {
                    suggestionBox.html('<div class="text-muted p-2">No medicines found</div>').show();
                    return;
                }

                let suggestions = '';
                response.forEach(function (item) {
                    suggestions += `<div data-id="${item.id}" data-name="${item.name}">${item.label}</div>`;
                });
                suggestionBox.html(suggestions).show();
            },
            error: function() {
                suggestionBox.html('<div class="text-danger p-2">Error loading results</div>').show();
            }
        });
    }, 300));
});

    // Handle suggestion selection
    $(document).on('click', '.autocomplete-suggestions div', function () {
        const selected = $(this);
        if(selected.hasClass('text-muted') || selected.hasClass('text-danger')) return;

        const container = selected.closest('.col-md-3');
        container.find('.medicine-input').val(selected.data('name'));
        container.find('.medicine-id').val(selected.data('id'));
        container.find('.autocomplete-suggestions').hide();
    });

    // Hide suggestions when clicking elsewhere
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.medicine-input, .autocomplete-suggestions').length) {
            $('.autocomplete-suggestions').hide();
        }
    });

    // Keyboard navigation for suggestions
    $(document).on('keydown', '.medicine-input', function(e) {
        const container = $(this).closest('.col-md-3');
        const suggestionBox = container.find('.autocomplete-suggestions');
        const suggestions = suggestionBox.find('div:not(.text-muted, .text-danger)');
        let active = suggestionBox.find('.active');

        if (!suggestionBox.is(':visible')) return;

        // Down arrow
        if (e.keyCode === 40) {
            e.preventDefault();
            if (!active.length) {
                suggestions.first().addClass('active');
            } else {
                active.removeClass('active');
                if (active.next().length) {
                    active.next().addClass('active');
                } else {
                    suggestions.first().addClass('active');
                }
            }
        }
        // Up arrow
        else if (e.keyCode === 38) {
            e.preventDefault();
            if (!active.length) {
                suggestions.last().addClass('active');
            } else {
                active.removeClass('active');
                if (active.prev().length) {
                    active.prev().addClass('active');
                } else {
                    suggestions.last().addClass('active');
                }
            }
        }
        // Enter
        else if (e.keyCode === 13) {
            e.preventDefault();
            if (active.length) {
                container.find('.medicine-input').val(active.data('name'));
                container.find('.medicine-id').val(active.data('id'));
                suggestionBox.hide();
            }
        }
    });
});
</script>

@endsection
