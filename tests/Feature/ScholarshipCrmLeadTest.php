<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ScholarshipCrmLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_scholarship_form_stays_on_the_page_and_sends_the_lead_to_the_crm(): void
    {
        Http::fake([
            'https://horizon.taskbook.co.in/*' => Http::response(['success' => true], 201),
        ]);

        $this->post(route('scholarship.store'), [
            'parent_name' => 'Rohit Sharma',
            'student_name' => 'Aarav Sharma',
            'phone' => '9876543210',
            'class_applying' => 'Class 5',
            'state' => 'Uttar Pradesh',
            'city' => 'Agra',
        ])->assertRedirect(route('scholarship.thanks'))
            ->assertSessionHas('scholarship_registered', true);

        $this->assertDatabaseHas('admission_enquiries', [
            'student_name' => 'Aarav Sharma',
            'phone' => '9876543210',
        ]);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://horizon.taskbook.co.in/api/v1/forms/scholarship/register'
                && $request['student_name'] === 'Aarav Sharma'
                && $request['parent_name'] === 'Rohit Sharma'
                && $request['phone'] === '9876543210'
                && $request['class_applying'] === 'Class 5'
                && $request['state'] === 'Uttar Pradesh'
                && $request['city'] === 'Agra'
                && ! $request->hasHeader('X-Api-Key');
        });

        $this->assertSame(1, AdmissionEnquiry::query()->count());
    }

    public function test_the_registration_is_kept_when_the_crm_does_not_answer(): void
    {
        Http::fake([
            'https://horizon.taskbook.co.in/*' => Http::response(['success' => false], 500),
        ]);

        $this->post(route('scholarship.store'), [
            'parent_name' => 'Rohit Sharma',
            'student_name' => 'Aarav Sharma',
            'phone' => '9876543210',
            'class_applying' => 'Class 5',
            'state' => 'Uttar Pradesh',
            'city' => 'Agra',
        ])->assertRedirect(route('scholarship.thanks'))
            ->assertSessionHas('scholarship_registered', true);

        $this->assertSame(1, AdmissionEnquiry::query()->count());
    }

    public function test_the_thank_you_page_opens_only_after_a_registration(): void
    {
        $this->get(route('scholarship.thanks'))
            ->assertRedirect(route('scholarship'));

        $this->withSession(['scholarship_registered' => true])
            ->get(route('scholarship.thanks'))
            ->assertOk()
            ->assertSee('The Horizon team will contact you soon');
    }
}
