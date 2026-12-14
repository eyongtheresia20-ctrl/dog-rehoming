<?php

namespace Tests\Feature;

use App\Mail\ClientChatMessageMail;
use App\Models\AdoptionApplication;
use App\Models\Dog;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdoptionTest extends TestCase
{
    public function test_guest_is_redirected_to_login_when_submitting_adoption(): void
    {
        $dog = Dog::create([
            'name' => 'Max',
            'breed' => 'Border Collie Mix',
            'age' => '9 Months',
            'city' => 'Denver, CO',
            'description' => 'Friendly dog',
            'status' => 'available',
        ]);

        $response = $this->post(route('adopt.submit'), [
            'dog_id' => $dog->id,
            'applicant_name' => 'John Guest',
            'applicant_email' => 'guest@example.com',
            'applicant_phone' => '+1555123456',
            'home_environment' => 'House with Yard',
            'care_plan' => 'Active routine',
        ]);

        $response->assertRedirect(route('login', ['intent' => 'adopt', 'dog_id' => $dog->id]));
    }

    public function test_authenticated_client_can_submit_adoption_application(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $dog = Dog::create([
            'name' => 'Bella',
            'breed' => 'Golden Retriever',
            'age' => '2 Years',
            'city' => 'Austin, TX',
            'description' => 'Gentle and affectionate.',
            'status' => 'available',
        ]);

        $response = $this->actingAs($client)->post(route('adopt.submit'), [
            'dog_id' => $dog->id,
            'applicant_name' => $client->name,
            'applicant_email' => $client->email,
            'applicant_phone' => '+1555987654',
            'home_environment' => 'House with Secure Fenced Yard',
            'care_plan' => 'Daily park walks and plenty of love.',
        ]);

        $response->assertRedirect(route('client.adoption'));

        $this->assertDatabaseHas('adoption_applications', [
            'user_id' => $client->id,
            'dog_id' => $dog->id,
            'status' => 'pending',
            'home_environment' => 'House with Secure Fenced Yard',
        ]);
    }

    public function test_full_four_step_adoption_lifecycle_and_separate_payment_handover(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $provider = User::factory()->create(['role' => 'provider']);
        $client = User::factory()->create(['role' => 'client']);
        $dog = Dog::create([
            'user_id' => $provider->id,
            'name' => 'Max',
            'breed' => 'Golden Retriever',
            'gender' => 'Male',
            'age' => '3 Years',
            'city' => 'Douala',
            'adoption_fee' => 250,
            'description' => 'Friendly family companion.',
            'status' => 'available',
        ]);

        // Guest visiting /adopt/{dog} is redirected to login with intent
        $this->get(route('adoption.create', $dog))
            ->assertRedirect(route('login', ['intent' => 'adopt', 'dog_id' => $dog->id]));

        // Authenticated client renders 4-step Adoption Application page with Age and Country Code selector
        $this->actingAs($client)->get(route('adoption.create', $dog))
            ->assertStatus(200)
            ->assertSee("Give {$dog->name} a loving home.")
            ->assertSee('Age (Years)')
            ->assertSee('+237')
            ->assertDontSee('Date of Birth')
            ->assertDontSee('bg-gradient-to-tr from-[#b4533c]')
            ->assertSee('$250')
            ->assertSee('Submit Adoption Application');

        // Submit full 4-step application
        $this->actingAs($client)->post(route('adopt.submit'), [
            'dog_id' => $dog->id,
            'full_name' => 'John Smith',
            'email' => 'john@example.com',
            'phone_country_code' => '+237',
            'phone' => '677 123 456',
            'age' => 28,
            'country' => 'Cameroon',
            'city' => 'Douala',
            'address' => 'Bonapriso Rue 12',
            'accommodation_type' => 'Independent house',
            'has_outdoor_space' => '1',
            'emergency_contact_name' => 'Marie Nguemo',
            'emergency_country_code' => '+237',
            'emergency_contact_phone' => '677 000 111',
            'previous_dog_experience' => '1',
            'has_other_pets' => '0',
            'care_responsibility' => 'Myself',
            'travel_care_plan' => 'Sister nearby',
            'household_members' => '2 adults',
            'household_agrees' => '1',
            'landlord_permission' => 'Own my home',
            'dog_alone_hours' => '2–4 hours',
            'financial_readiness' => '1',
            'adoption_reason' => 'Looking for an active loving companion.',
            'agreement_accepted' => '1',
        ])->assertRedirect(route('client.adoption'));

        $app = AdoptionApplication::where('dog_id', $dog->id)->firstOrFail();
        $this->assertSame('pending', $app->status);
        $this->assertSame('+237 677 123 456', $app->phone);
        $this->assertSame('28', $app->age);
        $this->assertSame('Marie Nguemo — +237 677 000 111', $app->emergency_contact);

        // Client cannot pay before approval, and payment page uses PayPal / Apple Pay / Chime / Cash App (not MoMo/OM)
        $this->actingAs($client)->get(route('client.adoption'))
            ->assertStatus(200)
            ->assertSee('PayPal')
            ->assertSee('Apple Pay')
            ->assertSee('Chime')
            ->assertSee('Cash App')
            ->assertDontSee('MTN Mobile Money')
            ->assertDontSee('Orange Money');

        $this->actingAs($client)->post(route('adoption.pay', $app), [
            'payment_method' => 'PayPal',
        ])->assertRedirect(route('client.adoption'));
        $this->assertDatabaseCount('payments', 0);

        // Provider sees streamlined card and modal on applications tab
        $this->actingAs($provider)->get(route('provider.applications'))
            ->assertStatus(200)
            ->assertSee('Adoption Applications')
            ->assertSee('View Full Application')
            ->assertSee('Approve Application')
            ->assertSee('Reject Application');

        // Admin views applications tab & moves application to Under Review, then Approved
        $this->actingAs($admin)->get(route('admin.applications'))
            ->assertStatus(200)
            ->assertSee('Adoption Applications')
            ->assertSee($app->formattedCode())
            ->assertSee('Not Paid')
            ->assertSee('View Full Application');

        $this->actingAs($provider)->post(route('provider.applications.update', $app), [
            'status' => 'approved',
        ])->assertRedirect();

        $dog->refresh();
        $app->refresh();
        $this->assertSame('approved', $app->status);
        // Critical rule: approving moves dog to pending, NEVER marks dog Rehomed until payment + handover
        $this->assertSame('pending', $dog->status);
        $this->assertNotSame('rehomed', $dog->status);

        // Provider denying an approved/pending application automatically restores dog to available
        $this->actingAs($provider)->post(route('provider.applications.update', $app), [
            'status' => 'rejected',
            'rejection_reason' => 'Testing auto state revert',
        ])->assertRedirect();
        $this->assertSame('rejected', $app->fresh()->status);
        $this->assertSame('available', $dog->fresh()->status);

        // Admin is read-only on adoption applications (403)
        $this->actingAs($admin)->post(route('admin.applications.update', $app), [
            'status' => 'approved',
        ])->assertStatus(403);

        // Provider re-approves -> client gets personal approval notification; admin gets oversight alert (not client's personal message)
        $this->actingAs($provider)->post(route('provider.applications.update', $app), [
            'status' => 'approved',
        ])->assertRedirect();
        $this->assertSame('pending', $dog->fresh()->status);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $client->id,
            'application_id' => $app->id,
            'type' => 'application_updated',
        ]);
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $admin->id,
            'application_id' => $app->id,
            'type' => 'application_updated',
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $admin->id,
            'application_id' => $app->id,
            'type' => 'admin_application_decision',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $provider->id,
            'action' => 'application_updated',
            'subject_id' => $app->id,
        ]);

        // Provider cannot mark handover Completed before payment
        $this->actingAs($provider)->post(route('provider.applications.update', $app), [
            'status' => 'completed',
        ])->assertRedirect();
        $this->assertSame('approved', $app->fresh()->status);

        // Legacy MoMo / Orange Money payment methods are rejected
        $this->actingAs($client)->post(route('adoption.pay', $app), [
            'payment_method' => 'MTN Mobile Money',
        ])->assertSessionHasErrors('payment_method');

        // Client selects Cash App after approval -> provider receives payment request, dog stays pending until provider confirms receipt
        $this->actingAs($client)->post(route('adoption.pay', $app), [
            'payment_method' => 'Cash App',
            'transaction_reference' => '$AdopterCashTag',
        ])->assertRedirect(route('client.adoption'));

        $this->assertDatabaseHas('payments', [
            'adoption_application_id' => $app->id,
            'amount' => 250,
            'payment_method' => 'Cash App',
            'transaction_reference' => '$AdopterCashTag',
            'status' => 'awaiting_account',
        ]);
        $this->assertSame('approved', $app->fresh()->status);
        $this->assertSame('pending', $dog->fresh()->status);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $provider->id,
            'application_id' => $app->id,
            'type' => 'payment_requested',
        ]);
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $admin->id,
            'application_id' => $app->id,
            'type' => 'payment_requested',
        ]);

        // Provider sees Cash App preference and sends payment account details to the client
        $this->actingAs($provider)->get(route('provider.applications'))
            ->assertStatus(200)
            ->assertSee('Cash App')
            ->assertSee('$AdopterCashTag');

        $this->actingAs($provider)->post(route('provider.applications.payment-account', $app), [
            'payment_method' => 'Cash App',
            'payment_account_details' => '$SanctuaryCashApp',
            'provider_instructions' => 'Include APP code in memo.',
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'adoption_application_id' => $app->id,
            'payment_account_details' => '$SanctuaryCashApp',
            'status' => 'account_sent',
        ]);

        $this->actingAs($client)->get(route('client.adoption'))
            ->assertStatus(200)
            ->assertSee('$SanctuaryCashApp')
            ->assertSee('I Have Sent Payment');

        // Client marks payment as sent -> provider sees Submitted status and confirms payment received
        $this->actingAs($client)->post(route('adoption.payment-sent', $app), [
            'transaction_reference' => 'CASH-TX-9988',
        ])->assertRedirect(route('client.adoption'));

        $this->assertDatabaseHas('payments', [
            'adoption_application_id' => $app->id,
            'transaction_reference' => 'CASH-TX-9988',
            'status' => 'submitted',
        ]);

        $this->actingAs($provider)->post(route('provider.applications.confirm-payment', $app))
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'adoption_application_id' => $app->id,
            'amount' => 250,
            'payment_method' => 'Cash App',
            'transaction_reference' => 'CASH-TX-9988',
            'status' => 'paid',
        ]);

        $this->assertSame('completed', $app->fresh()->status);
        $this->assertSame('rehomed', $dog->fresh()->status);

        // Provider and Admin both receive payment completion notification; Admin does not get provider-only payment verification prompts
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $provider->id,
            'application_id' => $app->id,
            'type' => 'payment_completed',
        ]);
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $admin->id,
            'application_id' => $app->id,
            'type' => 'payment_completed',
        ]);
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $admin->id,
            'type' => 'payment_submitted',
        ]);
    }

    public function test_client_chat_sends_email_to_rescue_inbox_and_stores_message(): void
    {
        Mail::fake();

        $provider = User::factory()->create(['role' => 'provider']);
        $client = User::factory()->create([
            'role' => 'client',
            'name' => 'Jamie Adopter',
            'email' => 'jamie@example.com',
        ]);

        $this->actingAs($client)->postJson(route('chat.send'), [
            'subject' => 'Cash App Question',
            'message' => 'Hello, please send the payment account details.',
        ])->assertStatus(200)
            ->assertJson(['sent' => true]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $client->id,
            'sender_name' => 'Jamie Adopter',
            'sender_email' => 'jamie@example.com',
            'recipient_email' => 'tarakarkidoodlesrescueandrehom@gmail.com',
            'subject' => 'Cash App Question',
        ]);

        Mail::assertSent(ClientChatMessageMail::class, function (ClientChatMessageMail $mail): bool {
            return $mail->hasTo('tarakarkidoodlesrescueandrehom@gmail.com')
                && $mail->chatMessage->sender_email === 'jamie@example.com';
        });

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $provider->id,
            'type' => 'client_chat',
        ]);
    }
}
