<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdmissionCrmLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admission_enquiry_stays_on_the_site_and_is_sent_to_its_own_crm_form(): void
    {
        Http::fake([
            'https://horizon.taskbook.co.in/*' => Http::response(['success' => true], 201),
        ]);

        $this->post(route('admission.enquiry.store'), [
            'student_name' => 'Aarav Sharma',
            'parent_name' => 'Rohit Sharma',
            'phone' => '9876543210',
            'email' => 'parent@example.com',
            'class_applying' => 'Class V',
            'message' => 'Please call after 4 pm.',
        ])->assertRedirect(route('admission.enquiry'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('admission_enquiries', [
            'student_name' => 'Aarav Sharma',
            'class_applying' => 'Class V',
        ]);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://horizon.taskbook.co.in/api/v1/forms/admission/register'
                && $request['student_name'] === 'Aarav Sharma'
                && $request['parent_name'] === 'Rohit Sharma'
                && $request['phone'] === '9876543210'
                && $request['email'] === 'parent@example.com'
                && $request['class_applying'] === 'Class V'
                && $request['message'] === 'Please call after 4 pm.';
        });
    }

    public function test_an_admission_enquiry_is_kept_when_the_crm_does_not_answer(): void
    {
        Http::fake([
            'https://horizon.taskbook.co.in/*' => Http::response(['success' => false], 404),
        ]);

        $this->post(route('admission.enquiry.store'), [
            'student_name' => 'Aarav Sharma',
            'parent_name' => 'Rohit Sharma',
            'phone' => '9876543210',
            'class_applying' => 'Class V',
        ])->assertRedirect(route('admission.enquiry'))
            ->assertSessionHas('success');

        $this->assertSame(1, AdmissionEnquiry::query()->count());
    }
}
