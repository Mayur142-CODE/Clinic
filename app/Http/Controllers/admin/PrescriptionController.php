<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Patient;

class PrescriptionController extends Controller
{

    public function index($id)
    {
        $appointment = Appointment::with(['patient.prescriptions.appointment'])->findOrFail($id); // find the appointment by id
        if (!$appointment) {
            return redirect()->back()->with('error', 'Appointment not found.');
        }

        // Fetch all medicines for the dropdown

        $medicines = Medicine::all(); // for dropdown
        return view('admin.prescriptions.index', compact('appointment', 'medicines'));

    }

    public function create($id)
    {
        $appointment = Appointment::with(['patient.prescriptions.appointment'])->findOrFail($id); // find the appointment by id
        if (!$appointment) {
            return redirect()->back()->with('error', 'Appointment not found.');
        }

        // Fetch all medicines for the dropdown

        $medicines = Medicine::all(); // for dropdown
        return view('admin.prescriptions.create', compact('appointment', 'medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'required|exists:appointments,id',
            'diagnosis' => 'required|string',
            'notes' => 'nullable|string',
            'medicines' => 'required|array|min:1',
            'medicines.*.medicine_id' => 'required|exists:medicines,id',
            'medicines.*.dosage' => 'required|string',
            'medicines.*.duration' => 'required|string',
            'medicines.*.instruction' => 'nullable|string',
        ]);

        // Create the prescription
        $prescription = Prescription::create([
            'patient_id' => $request->patient_id,
            'appointment_id' => $request->appointment_id,
            'diagnosis' => $request->diagnosis,
            'notes' => $request->notes,
            'prescribed_at' => Carbon::now(), // optional timestamp
        ]);

        // Add associated medicines
        foreach ($request->medicines as $med) {
            $prescription->medicines()->create([
                'medicine_id' => $med['medicine_id'],
                'dosage' => $med['dosage'],
                'duration' => $med['duration'],
                'instruction' => $med['instruction'] ?? null,
            ]);
        }
           $appointment = Appointment::find($request->appointment_id);
            if ($appointment) {
                $appointment->status = 'completed';  // or whatever your status value is
                $appointment->save();
            }

        return redirect()->route('admin.dashboard') // or your actual dashboard route
    ->with('open_in_new_tab', true)
    ->with('prescription_url', route('admin.prescriptions.show', $prescription->id))
    ->with('success', 'Prescription created successfully.');
    }

    public function createWA()
    {
        $medicines = Medicine::all();
        return view('admin.prescriptions.createWA', compact('medicines'));
    }

    public function storeWA(Request $request)
    {
        // Base validation rules
        $rules = [
            'patient_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'joining_date' => 'nullable|date',
            'diagnosis' => 'required|string',
            'notes' => 'nullable|string',
            'medicines' => 'required|array|min:1',
            'medicines.*.medicine_id' => 'required|exists:medicines,id',
            'medicines.*.dosage' => 'required|string',
            'medicines.*.duration' => 'required|string',
            'medicines.*.instruction' => 'nullable|string',
        ];

        // Conditionally add unique phone validation
        if (!$request->filled('patient_id')) {
            $rules['patient_phone'] = 'required|string|max:15|unique:patients,phone';
        } else {
            $rules['patient_phone'] = 'required|string|max:15';
        }

        // Validate the request
        $request->validate($rules);

        // Check if patient_id is provided
        $patientId = $request->input('patient_id');

        if (!$patientId || !Patient::find($patientId)) {
            // Create new patient
            $newPatient = Patient::create([
                'name' => $request->input('patient_name'),
                'phone' => $request->input('patient_phone'),
                'date_of_birth' => $request->input('date_of_birth'),
                'joining_date' => $request->input('joining_date') ?? now(),
            ]);

            $patientId = $newPatient->id;
        }

        // 1. Create appointment
        $appointment = Appointment::create([
            'patient_id' => $patientId,
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i:s'),
            'status' => 'completed',
        ]);

        // 2. Create prescription
        $prescription = Prescription::create([
            'patient_id' => $patientId,
            'appointment_id' => $appointment->id,
            'diagnosis' => $request->diagnosis,
            'notes' => $request->notes,
            'prescribed_at' => now(),
        ]);

        // 3. Attach medicines
        foreach ($request->medicines as $med) {
            $prescription->medicines()->create([
                'medicine_id' => $med['medicine_id'],
                'dosage' => $med['dosage'],
                'duration' => $med['duration'],
                'instruction' => $med['instruction'] ?? null,
            ]);
        }

        return redirect()->route('admin.dashboard')
            ->with('open_in_new_tab', true)
            ->with('prescription_url', route('admin.prescriptions.show', $prescription->id))
            ->with('success', 'Prescription created successfully.');
    }





    public function show($id)
    {
        $prescription = Prescription::with(['patient', 'appointment', 'medicines'])->findOrFail($id);

        // Assuming you have the authenticated doctor or set it via relation
        $doctor = auth()->user(); // or $prescription->doctor

        // Example: Hospital name from config or setting
        $hospitalName = config('app.name', 'Hospital Care');

        return view('admin.prescriptions.show', compact('prescription', 'doctor', 'hospitalName'));
    }

    public function sendWhatsapp($id)
    {
        $prescription = Prescription::with(['patient', 'medicines.medicine'])->findOrFail($id);

        $patient = $prescription->patient;
        $doctorName = User::where('role', 0)->value('name');
        $date = $prescription->created_at->format('d-m-Y');
        $time = $prescription->created_at->format('h:i A');

        // Build medicine list
        $medicinesText = '';
        foreach ($prescription->medicines as $index => $med) {
            $medicinesText .= ($index + 1) . ". " . $med->medicine->name . " (" . $med->medicine->type . ")\n";
            $medicinesText .= "   Dosage: " . $med->dosage . "\n";
            $medicinesText .= "   Duration: " . $med->duration . "\n";
            $medicinesText .= "   Instructions: " . (isset($med->instructions) ? $med->instructions : 'N/A') . "\n\n";
        }

            $message = "
            *PRESCRIPTION DETAILS*

            *Doctor:* {$doctorName}
            *Patient:* {$patient->name}
            *Phone:* {$patient->phone}
            *Date:* {$date}
            *Time:* {$time}

            *Diagnosis:*
            {$prescription->diagnosis}

            *Notes:*
            " . ($prescription->notes ?? 'No additional notes') . "

            *Medicines Prescribed:*
            {$medicinesText}

            Thank you for choosing our clinic. Please follow the medication instructions carefully.
            ";


        $encodedMessage = urlencode($message);
        $whatsappUrl = "https://wa.me/91{$patient->phone}?text={$encodedMessage}";

        return redirect()->away($whatsappUrl);
    }

    public function searchMedicine(Request $request)
    {
        $search = $request->get('query');

        $medicines = Medicine::where('name', 'LIKE', "%{$search}%")
                        ->orWhere('type', 'LIKE', "%{$search}%")
                        ->limit(10)
                        ->get()
                        ->map(function($medicine) {
                            return [
                                'id' => $medicine->id,
                                'name' => $medicine->name,
                                'type' => $medicine->type,
                                'label' => "{$medicine->name} ({$medicine->type})"
                            ];
                        });

        return response()->json($medicines);
    }






}
