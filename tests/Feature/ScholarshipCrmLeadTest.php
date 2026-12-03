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
        Http::fake(function ($request) {
            if (str_ends_with($request->url(), '/otp/check')) {
                return Http::response(['success' => true, 'message' => 'WhatsApp number verified.']);
            }

            return Http::response(['success' => true], 201);
        });

        $this->post(route('scholarship.store'), [
            'parent_name' => 'Rohit Sharma',
            'student_name' => 'Aarav Sharma',
            'phone' => '9876543210',
            'otp' => '1234',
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

    public function test_a_wrong_whatsapp_code_does_not_save_the_registration(): void
    {
        Http::fake([
            'https://horizon.taskbook.co.in/*' => Http::response(['success' => false, 'message' => 'That code is not correct.'], 422),
        ]);

        $this->from(route('scholarship'))
            ->post(route('scholarship.store'), [
                'parent_name' => 'Rohit Sharma',
                'student_name' => 'Aarav Sharma',
                'phone' => '9876543210',
                'otp' => '0000',
                'class_applying' => 'Class 5',
                'state' => 'Uttar Pradesh',
                'city' => 'Agra',
            ])->assertRedirect(route('scholarship'))
            ->assertSessionHasErrors('otp');

        $this->assertSame(0, AdmissionEnquiry::query()->count());
    }

    public function test_the_mobile_must_be_exactly_ten_digits(): void
    {
        $this->from(route('scholarship'))
            ->post(route('scholarship.store'), [
                'parent_name' => 'Rohit Sharma',
                'student_name' => 'Aarav Sharma',
                'phone' => '919876543210',
                'otp' => '1234',
                'class_applying' => 'Class 5',
                'state' => 'Uttar Pradesh',
                'city' => 'Agra',
            ])->assertRedirect(route('scholarship'))
            ->assertSessionHasErrors('phone');

        $this->get(route('scholarship'))
            ->assertOk()
            ->assertSee('+91', false)
            ->assertSee('maxlength="10"', false);

        $this->assertSame(0, AdmissionEnquiry::query()->count());
    }

    public function test_the_thank_you_page_opens_only_after_a_registration(): void
    {
        $this->get(route('scholarship.thanks'))
            ->assertRedirect(route('scholarship'));

        $this->withSession(['scholarship_registered' => true])
            ->get(route('scholarship.thanks'))
            ->assertOk()
            ->assertSee('The Horizon team will contact you soon')
            ->assertSee('15 December 2026');
    }
}
