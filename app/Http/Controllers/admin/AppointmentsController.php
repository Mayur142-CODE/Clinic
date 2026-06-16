<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AppointmentsController extends Controller
{
    public function index()
    {
        // Fetch all appointments with their associated patients
        $appointments = Appointment::with('patient')->get();
        $patients = Patient::all();
        // Pass the appointments to the view
        return view('admin.appointment.index', compact('appointments','patients'));

    }

    public function store(Request $request)
    {
        // Build base validation rules
        $rules = [
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'note' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,completed,missed,cancelled',
            'doctor_id' => 'required|exists:users,id', // assuming doctors are users
        ];

        // If no patient_id (new patient), phone is required and must be unique
        if (!$request->patient_id) {
            $rules['phone'] = 'required|digits:10|unique:patients,phone';
        } else {
            // If patient_id exists (existing patient), phone is required but uniqueness is not enforced
            $rules['phone'] = 'required|digits:10';
        }

        $request->validate($rules);

        // Check if patient exists or needs to be created
        $patientId = $request->patient_id;

        if (!$patientId) {
            // Create new patient if no suggestion selected
            $patient = Patient::create([
                'name' => $request->patient_name,
                'phone' => $request->phone,
            ]);
            $patientId = $patient->id;
        }

        // Combine date + time into a DateTime object
        $requestedDateTime = \Carbon\Carbon::parse($request->date . ' ' . $request->time);
        $startRange = $requestedDateTime->copy()->subMinutes(30);
        $endRange = $requestedDateTime->copy()->addMinutes(30);

        // Conflict check
        $conflict = Appointment::whereDate('date', $request->date)
            ->whereTime('time', '>=', $startRange->format('H:i:s'))
            ->whereTime('time', '<', $endRange->format('H:i:s'))
            ->where('status', '!=', 'completed')
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->withErrors(['time' => 'Another appointment is already scheduled within 30 minutes of the selected time.'])
                ->withInput();
        }
        $tokenNumber = Appointment::whereDate('date', $request->date)->max('token_number');
        $tokenNumber = $tokenNumber ? $tokenNumber + 1 : 1;

        // Create appointment with doctor_id
        Appointment::create([
            'patient_id' => $patientId,
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'time' => $request->time,
            'note' => $request->note,
            'status' => $request->status,
            'token_number' => $tokenNumber,
        ]);

        return redirect('admin/appointments/index')->with('message', 'Appointment created successfully!');
    }





   public function edit($id)
{
    $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($id);

    return response()->json([
        'id'           => $appointment->id,
        'patient_id'   => $appointment->patient_id,
        'phone'        => $appointment->patient->phone ?? '',
        'name'         => $appointment->patient->name ?? '',
        'date'         => $appointment->date,
        'time'         => $appointment->time,
        'note'         => $appointment->note,
        'status'       => $appointment->status,
        // Nest doctor info inside 'doctor' key
        'doctor' => [
            'id'   => $appointment->doctor_id,
            'name' => $appointment->doctor->name ?? '',
            'type' => $appointment->doctor->doctor_type ?? '',
        ],
    ]);
}


    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id'  => 'nullable|exists:users,id',  // added doctor validation (nullable if optional)
            'date'       => 'required|date',
            'time'       => 'required',
            'note'       => 'nullable|string|max:255',
            'status'     => 'required|in:scheduled,arrived,taken,completed,missed,cancelled',
        ]);

        $appointment = Appointment::findOrFail($id);

        $requestedDateTime = Carbon::parse($request->date . ' ' . $request->time);
        $startRange = $requestedDateTime->copy()->subMinutes(30);
        $endRange = $requestedDateTime->copy()->addMinutes(30);

        $conflict = Appointment::whereDate('date', $request->date)
            ->whereTime('time', '>=', $startRange->format('H:i:s'))
            ->whereTime('time', '<', $endRange->format('H:i:s'))
            ->where('status', '!=', 'completed')
            ->where('id', '!=', $id)  // Exclude current appointment itself
            ->exists();

        if ($conflict) {
            return redirect()->back()->withErrors([
                'time' => 'Another appointment is already scheduled within 30 minutes of the selected time.'
            ])->withInput();
        }
            $dateChanged = $appointment->date != $request->date;

            // If date is changed, regenerate the token number
            if ($dateChanged) {
                $newTokenNumber = Appointment::whereDate('date', $request->date)->max('token_number') + 1;
                $appointment->token_number = $newTokenNumber;
            }


        $appointment->update([
            'patient_id' => $request->patient_id,
            'doctor_id'  => $request->doctor_id,  // updated doctor id
            'date'       => $request->date,
            'time'       => $request->time,
            'note'       => $request->note,
            'status'     => $request->status,
        ]);

        if ($dateChanged) {
            $appointment->save(); // to persist token_number change
        }

        return redirect()->back()->with('success', 'Appointment updated successfully.');
    }


    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->back()->with('success', 'Appointment deleted successfully.');

    }


    public function filter(Request $request)
    {
        $type = $request->get('type');
        $label = '';
        $appointments = collect();

        $isDoctor = Auth::check() && Auth::user()->role == 0;
        $doctorId = Auth::id();

        if ($type === 'today') {
            $date = Carbon::today();
            $appointments = Appointment::whereDate('date', $date)
                ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
                ->orderBy('token_number')
                ->get();
            $label = "Today's Appointments";
        } elseif ($type === 'tomorrow') {
            $date = Carbon::tomorrow();
            $appointments = Appointment::whereDate('date', $date)
                ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
                ->orderBy('token_number')
                ->get();
            $label = "Tomorrow's Appointments";
        } elseif ($type === 'week') {
            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWeek = Carbon::now()->endOfWeek();
            $appointments = Appointment::whereBetween('date', [$startOfWeek, $endOfWeek])
                ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
                ->orderBy('date')
                ->orderBy('token_number')
                ->get();
            $label = "This Week's Appointments";
        } elseif ($type === 'pending') {
            $appointments = Appointment::where('status', '!=', 'completed')
                ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
                ->orderBy('date')
                ->orderBy('token_number')
                ->get();
            $label = "Pending Appointments";
        } else {
            return redirect()->back()->with('error', 'Invalid filter type specified.');
        }

        $patients = Patient::all();

        return view('admin.appointment.filter', compact('appointments', 'label', 'patients'));
    }


    // public function checkConflict(Request $request)
    // {
    //     $request->validate([
    //         'date' => 'required|date',
    //         'time' => 'required|date_format:H:i',
    //     ]);

    //     $dateTime = Carbon::parse($request->date . ' ' . $request->time);
    //     $start = $dateTime->copy()->subMinutes(30);
    //     $end = $dateTime->copy()->addMinutes(30);

    //     $conflict = Appointment::whereDate('date', $request->date)
    //         ->whereTime('time', '>=', $start->format('H:i:s'))
    //         ->whereTime('time', '<', $end->format('H:i:s'))
    //         ->exists();

    //     return response()->json(['conflict' => $conflict]);
    // }

    public function searchPatients(Request $request)
    {
        $query = $request->input('query');

        $patients = Patient::when($query, function ($q) use ($query) {
                return $q->where('name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get();

        return response()->json($patients);
    }

    public function searchDoctors(Request $request)
    {
        $query = $request->query('query');

        $doctors = User::where('role', 0)
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
                });
            })
            ->select('id', 'name', 'doctor_type')
            ->limit(10)
            ->get();

        return response()->json($doctors);
    }

}
