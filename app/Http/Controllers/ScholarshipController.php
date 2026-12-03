<?php

namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use App\Models\SiteSetting;
use App\Services\ScholarshipCrmLead;
use App\Support\IndianPlaces;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function show(): View
    {
        return view('scholarship.show', [
            'classes' => $this->classes(),
            'places' => IndianPlaces::all(),
        ]);
    }

    public function thanks(): View|RedirectResponse
    {
        if (! session('scholarship_registered')) {
            return redirect()->route('scholarship');
        }

        return view('scholarship.thanks');
    }

    public function otp(Request $request, ScholarshipCrmLead $crm): JsonResponse
    {
        $digits = preg_replace('/\D+/', '', (string) $request->input('phone')) ?? '';

        if (preg_match('/^[6-9]\d{9}$/', $digits) !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Enter a 10-digit WhatsApp number.',
            ], 422);
        }

        $result = $crm->sendCode($digits);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function store(Request $request, ScholarshipCrmLead $crm): RedirectResponse
    {
        if ($request->filled('website')) {
            return $this->registered();
        }

        $digits = preg_replace('/\D+/', '', (string) $request->input('phone')) ?? '';
        $request->merge([
            'phone' => $digits,
            'otp' => preg_replace('/\D+/', '', (string) $request->input('otp')) ?? '',
        ]);

        $validated = $request->validate([
            'parent_name' => ['required', 'string', 'max:120'],
            'student_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'otp' => ['required', 'regex:/^\d{4}$/'],
            'class_applying' => ['required', 'in:'.implode(',', $this->classes())],
            'state' => ['required', 'string', Rule::in(array_keys(IndianPlaces::all()))],
            'city' => ['required', 'string', Rule::in(IndianPlaces::all()[$request->input('state')] ?? [])],
        ], [
            'phone.regex' => 'Enter a 10-digit WhatsApp number.',
            'otp.required' => 'Enter the 4-digit WhatsApp code.',
            'otp.regex' => 'Enter the 4-digit WhatsApp code.',
            'state.required' => 'Select your state.',
            'city.required' => 'Select your city.',
            'city.in' => 'Select a city in the chosen state.',
        ], [
            'parent_name' => "parent's name",
            'student_name' => "student's name",
            'class_applying' => 'current class',
            'state' => 'state',
            'city' => 'city',
            'otp' => 'WhatsApp code',
        ]);

        if (! $crm->codeMatches($validated['phone'], $validated['otp'])) {
            return back()
                ->withInput()
                ->withErrors(['otp' => 'That code is not correct, or it has expired. Send a new WhatsApp code.']);
        }

        $enquiry = AdmissionEnquiry::query()->create([
            'student_name' => $validated['student_name'],
            'parent_name' => $validated['parent_name'],
            'phone' => $validated['phone'],
            'email' => null,
            'class_applying' => $validated['class_applying'],
            'message' => "Horizon Super 30 scholarship test.\nState: {$validated['state']}\nCity: {$validated['city']}",
        ]);

        $crm->send($enquiry, $validated['state'], $validated['city']);

        $schoolEmail = SiteSetting::current()->email;
        if ($schoolEmail) {
            try {
                Mail::raw(
                    "New Super 30 scholarship registration\n\nStudent: {$enquiry->student_name}\nParent: {$enquiry->parent_name}\nPhone: {$enquiry->phone}\nClass: {$enquiry->class_applying}\nState: {$validated['state']}\nCity: {$validated['city']}\n\nView in admin → Admission Enquiries.",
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
            ->route('scholarship.thanks')
            ->with('scholarship_registered', true);
    }
}
