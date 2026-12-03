<?php

namespace App\Services;

use App\Models\AdmissionEnquiry;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ScholarshipCrmLead
{
    public function send(AdmissionEnquiry $enquiry, string $state, string $city): void
    {
        $this->deliver('scholarship', [
            'student_name' => $enquiry->student_name,
            'parent_name' => $enquiry->parent_name,
            'phone' => $enquiry->phone,
            'class_applying' => $enquiry->class_applying,
            'state' => $state,
            'city' => $city,
        ]);
    }

    public function sendAdmission(AdmissionEnquiry $enquiry): void
    {
        $fields = [
            'student_name' => $enquiry->student_name,
            'parent_name' => $enquiry->parent_name,
            'phone' => $enquiry->phone,
            'class_applying' => $enquiry->class_applying,
        ];

        if (filled($enquiry->email)) {
            $fields['email'] = $enquiry->email;
        }

        if (filled($enquiry->message)) {
            $fields['message'] = $enquiry->message;
        }

        $this->deliver('admission', $fields);
    }

    /**
     * @return array{success: bool, message: string}
     */
    public function sendCode(string $phone): array
    {
        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(8)
                ->withoutRedirecting()
                ->post('https://horizon.taskbook.co.in/api/v1/forms/scholarship/otp', [
                    'phone' => $phone,
                ]);

            $message = $response->json('message');

            return [
                'success' => $response->successful(),
                'message' => is_string($message) && $message !== ''
                    ? $message
                    : 'Could not send the WhatsApp code. Please try again.',
            ];
        } catch (\Throwable) {
            return [
                'success' => false,
                'message' => 'Could not reach WhatsApp. Please try again.',
            ];
        }
    }

    public function codeMatches(string $phone, string $otp): bool
    {
        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(8)
                ->withoutRedirecting()
                ->post('https://horizon.taskbook.co.in/api/v1/forms/scholarship/otp/check', [
                    'phone' => $phone,
                    'otp' => $otp,
                ]);

            return $response->successful() && $response->json('success') === true;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @param  array<string, string>  $fields
     */
    protected function deliver(string $slug, array $fields): void
    {
        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(8)
                ->withoutRedirecting()
                ->post('https://horizon.taskbook.co.in/api/v1/forms/'.$slug.'/register', $fields);

            if ($response->successful()) {
                return;
            }

            Log::warning('CRM website form was not accepted.', [
                'form' => $slug,
                'status' => $response->status(),
                'message' => $response->json('message'),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('CRM website form could not be sent.', [
                'form' => $slug,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
