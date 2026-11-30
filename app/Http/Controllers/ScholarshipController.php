<?php

namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use App\Models\SiteSetting;
use App\Services\ScholarshipCrmLead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function show(): View
    {
        return view('scholarship.show', [
            'classes' => $this->classes(),
        ]);
    }

    public function store(Request $request, ScholarshipCrmLead $crm): RedirectResponse
    {
        if ($request->filled('website')) {
            return $this->registered();
        }

        $digits = preg_replace('/\D+/', '', (string) $request->input('phone'));
        if (str_starts_with($digits, '91') && strlen($digits) === 12) {
            $digits = substr($digits, 2);
        }
        $request->merge(['phone' => $digits]);

        $validated = $request->validate([
            'parent_name' => ['required', 'string', 'max:120'],
            'student_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'class_applying' => ['required', 'in:'.implode(',', $this->classes())],
            'area' => ['required', 'string', 'max:80'],
        ], [
            'phone.regex' => 'Enter a 10-digit mobile number.',
            'area.required' => 'Enter your area or PIN code.',
        ], [
            'parent_name' => "parent's name",
            'student_name' => "student's name",
            'class_applying' => 'current class',
            'area' => 'area or PIN code',
        ]);

        $enquiry = AdmissionEnquiry::query()->create([
            'student_name' => $validated['student_name'],
            'parent_name' => $validated['parent_name'],
            'phone' => $validated['phone'],
            'email' => null,
            'class_applying' => $validated['class_applying'],
            'message' => "Horizon Super 30 scholarship test.\nArea / PIN: {$validated['area']}",
        ]);

        $crm->send($enquiry, $validated['area']);

        $schoolEmail = SiteSetting::current()->email;
        if ($schoolEmail) {
            try {
                Mail::raw(
                    "New Super 30 scholarship registration\n\nStudent: {$enquiry->student_name}\nParent: {$enquiry->parent_name}\nPhone: {$enquiry->phone}\nClass: {$enquiry->class_applying}\nArea / PIN: {$validated['area']}\n\nView in admin → Admission Enquiries.",
                    fn ($message) => $message->to($schoolEmail)->subject('Super 30 registration — '.SiteSetting::current()->school_name)
                );
            } catch (\Throwable) {
                // Saved in the database even when mail is not configured.
            }
        }

        return $this->registered();
    }

    /** @return list<string> */
    private function classes(): array
    {
        return array_map(fn (int $class) => 'Class '.$class, range(1, 12));
    }

    private function registered(): RedirectResponse
    {
        return redirect()
            ->to(route('scholarship').'#register')
            ->with('registered', true);
    }
}
