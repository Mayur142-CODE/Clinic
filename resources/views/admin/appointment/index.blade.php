@extends('layouts.admin')

@section('content')

<div class="card">
    <h5 class="card-header">
        Appointment Management
        <!-- Button for adding new appointment -->
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">
            Add Appointment
        </button>
    </h5>

    @if ($errors->any())
        <div class="alert alert-danger m-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Table -->
    <div class="card-datatable text-nowrap table-responsive">
        <table class="custom-table table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Patient Name</th>
                    <th>Phone</th>
                    <th>Appointment Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($appointments as $appointment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $appointment->patient->name }}</td>
                        <td>{{ $appointment->patient->phone }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->date)->format('d-M-Y') }}</td>
                        <td>{{ $appointment->time }}</td>
                        <td>
                        @php
                            $status = $appointment->status ?? 'N/A';
                            switch ($status) {
                                case 'scheduled':
                                    $badgeClass = 'badge bg-primary';
                                    break;
                                case 'taken':
                                    $badgeClass = 'badge bg-info';
                                    break;
                                case 'completed':
                                    $badgeClass = 'badge bg-success';
                                    break;
                                case 'missed':
                                    $badgeClass = 'badge bg-danger';
                                    break;
                                case 'cancelled':
                                    $badgeClass = 'badge bg-secondary';
                                    break;
                                default:
                                    $badgeClass = 'badge bg-dark';
                            }
                        @endphp

                            <span class="{{ $badgeClass }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>

                       <td>
                            <i class="ti tabler-edit text-warning me-2 editAppointmentBtn"
                            style="cursor: pointer;"
                            data-id="{{ $appointment->id }}"></i>

                            <i class="ti tabler-trash text-danger"
                            style="cursor: pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteAppointmentModal"
                            data-id="{{ $appointment->id }}"></i>

                            <a href="{{ url('admin/prescriptions/create/' . $appointment->id) }}"
                            title="Make Prescription"

                            class="btn btn-sm btn-success me-2"
                            style="text-decoration: none;">

                            @if ($appointment->status == 'completed')
                            View Prescription
                            @else
                            Make Prescription
                            @endif
                            </a>
                            @if ($appointment->status != 'completed')
                                {{-- <a
                                    href="https://wa.me/91{{ $appointment->patient->phone }}?text={{ urlencode('Hello ' . $appointment->patient->name . ', this is a reminder that your appointment is scheduled for ' . \Carbon\Carbon::parse($appointment->date)->format('d-m-Y') . ' at ' . \Carbon\Carbon::parse($appointment->time)->format('h:i A') . '. Please arrive on time. Thank you!') }}"
                                    target="_blank"
                                    class="text-success me-2"
                                    title="Send WhatsApp Reminder"
                                    style="font-size: 1.25rem;"
                                >
                                    <i class="ti tabler-brand-whatsapp"></i>
                                </a> --}}
                                <a
                                    href="https://wa.me/91{{ $appointment->patient->phone }}?text={{ urlencode('Hello ' . $appointment->patient->name . ', this is a reminder that your appointment is scheduled for ' . \Carbon\Carbon::parse($appointment->date)->format('d-m-Y') . ' at ' . \Carbon\Carbon::parse($appointment->time)->format('h:i A') . '. Please arrive on time. Thank you!') }}"
                                    target="_blank"
                                    class="btn btn-sm btn-info"
                                    title="Send WhatsApp Reminder"
                                >
                                    Send Reminder
                                </a>
                            @endif

                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Include modals -->
@include('admin.appointment.modals.create')
@include('admin.appointment.modals.edit')
@include('admin.appointment.modals.delete')

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const shouldOpenModal = params.get('add_appointment');

        if (shouldOpenModal === '1') {
            const modalEl = document.getElementById('addAppointmentModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });
</script>


@endsection
