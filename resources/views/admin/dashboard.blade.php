@extends('layouts.admin')

@section('content')

@if(session('open_in_new_tab') && session('prescription_url'))
    <script>
        window.open("{{ session('prescription_url') }}", '_blank');
    </script>
@endif

<div class="row mb-4">

    <!-- Left Column: Ongoing Appointment -->
    <div class="col-md-4 mb-3">
        <a id="ongoingAppointmentCard" href="" style="text-decoration: none; cursor: pointer;">
            <div class="card text-bg-primary h-100" role="button">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <h6 class="card-title text-white">Today's Ongoing Appointment</h6>
                    <h5 id="patientName" class="mb-1 text-white">Loading...</h5>
                    <p id="appointmentDateTime" class="mb-2 text-white"></p>

                    <div>
                        <button class="btn btn-sm btn-light" id="prevBtn">Previous</button>
                        @if(Auth::Check() && Auth::User()->role == 0)
                        <a id="makePrescriptionBtn" class="btn btn-sm btn-success" href="#">Make Prescription</a>
                        @endif
                        <button class="btn btn-sm btn-light" id="nextBtn">Next</button>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Right Column: Other Cards -->
    <div class="col-md-8">

        <div class="row g-3">
            <a href="{{ url('admin/appointments/index2?type=today') }}" style="text-decoration: none;">
                    <div class="card text-bg-dark h-100">
                        <div class="card-body text-center">
                            <h6 class="card-title text-white">Today's Total Appointments</h6>
                            <h4 class="mb-0 text-white">{{ $todayAppointments->count() }}</h4>
                        </div>
                    </div>
                </a>

                <a href="{{ url('admin/appointments/index2?type=tomorrow') }}" style="text-decoration: none;">
                    <div class="card text-bg-info h-100">
                        <div class="card-body text-center">
                            <h6 class="card-title text-white">Tomorrow's Appointments</h6>
                            <h4 class="mb-0 text-white">{{ $tomorrowAppointments->count() ?? 0 }}</h4>
                        </div>
                    </div>
                </a>




            <!-- This Week Total Appointments -->
            <div class="col-md-6">
        <a href="{{ url('admin/appointments/index2?type=week') }}" style="text-decoration: none;">
                <div class="card text-bg-warning h-100">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <h6 class="card-title text-white">This Week Total Appointments</h6>
                        <h4 class="mb-0 text-white">{{ $thisWeekAppointments->count() ?? 0 }}</h4>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Pending Appointments -->
        <div class="col-md-6">
        <a href="{{ url('admin/appointments/index2?type=pending') }}" style="text-decoration: none;">
                <div class="card text-bg-secondary h-100">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <h6 class="card-title text-white">Total Pending Appointments</h6>
                        <h4 class="mb-0 text-white">{{ $totalPendingAppointments->count() ?? 0 }}</h4>
                    </div>
                </div>
            </a>
        </div>


            <div class="col-md-6">
                <div class="card text-bg-success h-100">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <h6 class="card-title text-white">Total Patients</h6>
                        <h4 class="mb-0 text-white">{{ $totalPatients }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card text-bg-dark h-100">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <h6 class="card-title text-white mb-3">Total Medicine</h6>
                        <h4 class="mb-0 text-white">{{ $totalMedicines }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
    let currentIndex = 0;
    let totalAppointments = 0;

    function fetchOngoingAppointment(index = 0) {
        $.ajax({
            url: '/admin/ongoing-appointment',
            method: 'GET',
            dataType: 'json',
            data: { index: index },
            success: function(response) {
                const card = $('#ongoingAppointmentCard');
                const patientName = $('#patientName');
                const appointmentDateTime = $('#appointmentDateTime');
                const makePrescriptionBtn = $('#makePrescriptionBtn');

                if (response.appointment) {
                    const data = response.appointment;
                        patientName.text(`Token #${data.token_number} - ${data.patient_name}`);
                    appointmentDateTime.text(`${data.date} at ${data.time}`);
                    makePrescriptionBtn.attr('href', data.url);

                    currentIndex = response.current_index;
                    totalAppointments = response.total;

                    $('#prevBtn').prop('disabled', currentIndex === 0);
                    $('#nextBtn').prop('disabled', currentIndex === totalAppointments - 1);

                    card.css('pointer-events', 'auto');
                    card.find('.card').addClass('text-bg-primary').removeClass('text-bg-secondary');
                } else {
                    patientName.text('No ongoing appointment today');
                    appointmentDateTime.text('');
                    makePrescriptionBtn.prop('disabled', true);
                    $('#prevBtn, #nextBtn').prop('disabled', true);

                    card.css('pointer-events', 'none');
                    card.find('.card').removeClass('text-bg-primary').addClass('text-bg-secondary');
                }
            },
            error: function() {
                $('#patientName').text('Error loading appointment');
                $('#appointmentDateTime').text('');
                $('#ongoingAppointmentCard').attr('href', '#').css('pointer-events', 'none');
            }
        });
    }

    fetchOngoingAppointment();

    $('#prevBtn').on('click', function () {
        if (currentIndex > 0) {
            fetchOngoingAppointment(currentIndex - 1);
        }
    });

    $('#nextBtn').on('click', function () {
        if (currentIndex < totalAppointments - 1) {
            fetchOngoingAppointment(currentIndex + 1);
        }
    });

    setInterval(() => fetchOngoingAppointment(currentIndex), 60000);
</script>

@endsection
