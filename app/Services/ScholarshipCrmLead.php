<?php

namespace App\Services;

use App\Models\AdmissionEnquiry;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ScholarshipCrmLead
{
    public function send(AdmissionEnquiry $enquiry, string $area): void
    {
        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(8)
                ->withoutRedirecting()
                ->post('https://horizon.taskbook.co.in/api/v1/forms/scholarship/register', [
                    'student_name' => $enquiry->student_name,
                    'parent_name' => $enquiry->parent_name,
                    'phone' => $enquiry->phone,
                    'class_applying' => $enquiry->class_applying,
                    'area' => $area,
                ]);

            if ($response->successful()) {
                return;
            }

            Log::warning('Scholarship CRM lead was not accepted.', [
                'status' => $response->status(),
                'message' => $response->json('message'),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Scholarship CRM lead could not be sent.', [
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
