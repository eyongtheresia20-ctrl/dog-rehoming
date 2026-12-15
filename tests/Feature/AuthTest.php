<?php

namespace Tests\Feature;

use App\Models\AdoptionApplication;
use App\Models\Dog;
use App\Models\ProviderInvite;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Goldendoodle');
        $response->assertSee('WHY');
        $response->assertSee('CHOOSE US?');
        $response->assertSee('Live Interactive Dog Map');
        $response->assertSee('dog-search-input');
        $response->assertSee('Registered Users');
        $response->assertSee(route('login', ['intent' => 'adopt']), false);
        $response->assertDontSee('alert(');
        $response->assertDontSee('>New<');
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Create Account');
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'country_code' => '+1',
            'phone' => '5551234567',
            'city' => 'Austin, TX',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('client.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'role' => 'client',
            'city' => 'Austin, TX',
        ]);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Welcome Back');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'role' => 'client',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('client.dashboard'));
    }

    public function test_social_login_redirects_to_real_google_and_facebook_oauth_providers(): void
    {
        // Without OAuth keys configured, redirect cleanly back to login (never show fake demo accounts)
        $this->get(route('social.login', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->get(route('social.login', 'facebook'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        // With real OAuth client credentials configured, redirect straight to Google Accounts & Facebook OAuth
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-secret',
            'services.facebook.client_id' => 'test-fb-app-id',
            'services.facebook.client_secret' => 'test-fb-secret',
        ]);

        $googleResponse = $this->get(route('social.login', 'google'));
        $googleLocation = (string) $googleResponse->headers->get('Location');
        $googleResponse->assertRedirect();
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $googleLocation);
        $this->assertStringContainsString('prompt=select_account', $googleLocation);

        $state = session('oauth_state_google');
        $this->assertNotEmpty($state);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'google-access-token'], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'email' => 'real.adopter@gmail.com',
                'name' => 'Real Adopter',
            ], 200),
        ]);

        $this->get(route('social.callback', [
            'provider' => 'google',
            'state' => $state,
            'code' => 'auth-code-123',
        ]))->assertRedirect(route('client.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'real.adopter@gmail.com',
            'role' => 'client',
        ]);

        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        $fbResponse = $this->get(route('social.login', 'facebook'));
        $fbLocation = (string) $fbResponse->headers->get('Location');
        $fbResponse->assertRedirect();
        $this->assertStringStartsWith('https://www.facebook.com/v19.0/dialog/oauth?', $fbLocation);
    }

    public function test_password_eye_toggle_renders_on_login_and_register(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('togglePasswordVisibility');

        $this->get(route('register'))
            ->assertStatus(200)
            ->assertSee('togglePasswordVisibility');
    }

    public function test_client_dashboard_renders_for_clients(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $response = $this->actingAs($client)->get(route('client.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Goldendoodle');
        $response->assertDontSee('Dog Rehoming');
        $response->assertSee('GOOD MORNING');
        $response->assertSee('Total Applications');
        $response->assertSee('Pending');
        $response->assertSee('Under Review');
        $response->assertSee('Approved');
        $response->assertSee('Rejected');
        $response->assertSee('Adopted');
        $response->assertSee('Application Status Breakdown');
    }

    public function test_client_adoption_center_renders_for_clients(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $response = $this->actingAs($client)->get(route('client.adoption'));

        $response->assertStatus(200);
        $response->assertSee('My Applications');
        $response->assertDontSee('Your adoption requests');
        $response->assertDontSee('Track your adoption applications, complete approved payments, and review administrator feedback.');
        $response->assertDontSee('waiting for administrator review');

        $this->actingAs($client)->get(route('client.dogs'))
            ->assertStatus(200)
            ->assertDontSee('Browse all vetted companions ready for adoption.');

        $this->actingAs($client)->get(route('client.notifications'))
            ->assertStatus(200)
            ->assertSee('Back to Dashboard');
    }

    public function test_provider_dashboard_renders_for_providers(): void
    {
        $provider = User::factory()->create(['role' => 'provider']);

        $response = $this->actingAs($provider)->get(route('provider.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Goldendoodle');
        $response->assertSee('GOOD MORNING');
        $response->assertSee('Listed Dogs');
        $response->assertSee('Available');
        $response->assertSee('Pending');
        $response->assertSee('Under Review');
        $response->assertSee('Approved');
        $response->assertSee('Rehomed');
        $response->assertSee('Sanctuary Overview Breakdown');

        $this->actingAs($provider)->get(route('provider.notifications'))
            ->assertStatus(200)
            ->assertSee('Back to Dashboard');
    }

    public function test_provider_sub_pages_render_for_providers(): void
    {
        $provider = User::factory()->create(['role' => 'provider']);

        $this->actingAs($provider)->get(route('provider.dogs'))
            ->assertStatus(200)
            ->assertSee('Add a New Dog')
            ->assertDontSee('My Listed Dogs')
            ->assertDontSee('🐕 dog')
            ->assertDontSee(route('provider.dashboard').'/map');

        // Second request exercises cached stats and dogs hydration cleanly
        $this->actingAs($provider)->get(route('provider.dogs'))
            ->assertStatus(200)
            ->assertSee('Add a New Dog');

        $this->actingAs($provider)->get(route('provider.applications'))
            ->assertStatus(200)
            ->assertSee('Adoption Applications');

        $this->actingAs($provider)->get(route('provider.profile'))
            ->assertStatus(200)
            ->assertSee('Profile Settings')
            ->assertSee('Edit Profile');
    }

    public function test_provider_can_add_modify_and_delete_dogs(): void
    {
        $provider = User::factory()->create(['role' => 'provider']);

        $this->actingAs($provider)->post(route('provider.dogs.store'), [
            'name' => 'Rocky',
            'breed' => 'Goldendoodle',
            'age' => '2 Years',
            'category' => 'young',
            'city' => 'Austin, TX',
            'status' => 'available',
            'description' => 'Friendly and energetic companion.',
            'vaccinated' => true,
            'microchipped' => true,
        ])->assertRedirect(route('provider.dogs'));

        $dog = Dog::where('name', 'Rocky')->firstOrFail();

        $this->actingAs($provider)->put(route('provider.dogs.update', $dog), [
            'name' => 'Rocky Jr',
            'breed' => 'Goldendoodle',
            'age' => '3 Years',
            'category' => 'young',
            'city' => 'Dallas, TX',
            'status' => 'pending',
            'description' => 'Updated bio.',
        ])->assertRedirect(route('provider.dogs'));

        $this->assertDatabaseHas('dogs', [
            'id' => $dog->id,
            'name' => 'Rocky Jr',
            'city' => 'Dallas, TX',
            'status' => 'pending',
        ]);

        $this->actingAs($provider)->delete(route('provider.dogs.delete', $dog))
            ->assertRedirect(route('provider.dogs'));

        $this->assertSoftDeleted('dogs', ['id' => $dog->id]);
        $this->assertDatabaseHas('dogs', ['id' => $dog->id, 'name' => 'Rocky Jr']);
    }

    public function test_provider_can_create_dog_with_full_details_multiple_photos_and_video(): void
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $client = User::factory()->create(['role' => 'client']);

        $photo1 = UploadedFile::fake()->image('bella-1.jpg', 400, 400);
        $photo2 = UploadedFile::fake()->image('bella-2.png', 400, 400);

        $this->actingAs($provider)->post(route('provider.dogs.store'), [
            'name' => 'Bella',
            'breed' => 'Golden Retriever',
            'gender' => 'Female',
            'date_of_birth' => now()->subYears(2)->toDateString(),
            'size' => 'Medium',
            'color' => 'Golden',
            'weight' => '22',
            'city' => 'Douala',
            'address' => 'Bonapriso Shelter',
            'status' => 'available',
            'adoption_fee' => 35000,
            'description' => 'Playful, calm around children, loves morning walks.',
            'vaccinated' => '1',
            'dewormed' => '1',
            'neutered' => '0',
            'microchipped' => '1',
            'medical_conditions' => 'All annual shots completed.',
            'video_url' => 'https://example.com/bella-video.mp4',
            'photos' => [$photo1, $photo2],
        ])->assertRedirect(route('provider.dogs'));

        $dog = Dog::where('name', 'Bella')->firstOrFail();

        try {
            $this->assertSame('Female', $dog->gender);
            $this->assertSame('Medium', $dog->size);
            $this->assertSame('Golden', $dog->color);
            $this->assertSame('22', $dog->weight);
            $this->assertSame(35000, $dog->adoption_fee);
            $this->assertTrue($dog->dewormed);
            $this->assertSame('All annual shots completed.', $dog->medical_conditions);
            $this->assertSame('https://example.com/bella-video.mp4', $dog->video_url);
            $this->assertIsArray($dog->photos);
            $this->assertCount(2, $dog->photos);

            $this->assertSame('Douala', $dog->city);
            $this->assertEqualsWithDelta(4.0511, (float) $dog->latitude, 0.001);
            $this->assertEqualsWithDelta(9.7679, (float) $dog->longitude, 0.001);

            // Live map feed returns geocoded available dogs
            $this->getJson(route('dogs.map-feed'))
                ->assertStatus(200)
                ->assertJsonPath('dogs.0.name', 'Bella')
                ->assertJsonPath('dogs.0.city', 'Douala');

            // Provider dogs page: card has View More only (Modify & Delete live inside View More modal), carousel exists, no New listing or Date Available
            $this->actingAs($provider)->get(route('provider.dogs'))
                ->assertStatus(200)
                ->assertSee('Bella')
                ->assertSee('View More')
                ->assertSee('detail-modify-btn')
                ->assertSee('detail-delete-form')
                ->assertSee('detail-carousel-next')
                ->assertDontSee("openDogFormModal({$dog->id})")
                ->assertDontSee('New listing')
                ->assertDontSee('Date Available')
                ->assertDontSee('Adopt Me');

            // Client dogs page & notifications: immediately see new DB dog and notification without stale cache
            $this->actingAs($client)->get(route('client.dogs'))
                ->assertStatus(200)
                ->assertSee('Bella')
                ->assertSee('View More')
                ->assertSee('Adopt Me')
                ->assertDontSee('Date Available');

            $this->actingAs($client)->get(route('client.notifications'))
                ->assertStatus(200)
                ->assertSee('Bella')
                ->assertSee('New dog added: Bella');

            // Opening Notifications immediately marks notifications read so badge drops to 0
            $notif = UserNotification::where('user_id', $client->id)->where('dog_id', $dog->id)->firstOrFail();
            $this->assertNotNull($notif->read_at);

            $this->actingAs($client)->getJson(route('notifications.unread-count'))
                ->assertStatus(200)
                ->assertJson(['unread_count' => 0]);

            $this->actingAs($client)->postJson(route('notifications.read', $notif))
                ->assertStatus(200)
                ->assertJson(['unread_count' => 0]);

            // Pending dogs also remain visible on map endpoints & Places Where Dogs Are Found
            $pendingDog = Dog::create([
                'provider_id' => $provider->id,
                'provider_name' => $provider->name,
                'name' => 'ChampiTest',
                'breed' => 'German Shepherd',
                'age' => '2 Years',
                'city' => 'yaounde',
                'country' => 'Cameroon',
                'address' => 'simbock',
                'latitude' => 3.809,
                'longitude' => 11.466,
                'description' => 'Playful dog awaiting confirmation.',
                'status' => 'pending',
            ]);

            $this->getJson(route('dogs.map-feed'))
                ->assertStatus(200)
                ->assertJsonFragment(['name' => 'ChampiTest', 'city' => 'yaounde', 'country' => 'Cameroon', 'address' => 'simbock', 'status' => 'pending']);

            $this->actingAs($client)->get(route('client.map'))
                ->assertStatus(200)
                ->assertDontSee('Places Where Dogs Are Found')
                ->assertSee('ChampiTest');

            $pendingDog->delete();
        } finally {
            foreach ($dog->photos ?? [] as $photoPath) {
                $fullPath = public_path(ltrim($photoPath, '/'));
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
            }
        }
    }

    public function test_admin_dashboard_renders_for_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client', 'name' => 'Sample Adopter']);
        $dog = Dog::create([
            'name' => 'Copper',
            'breed' => 'Goldendoodle',
            'age' => '2 Years',
            'city' => 'Austin, TX',
            'description' => 'Friendly dog',
            'status' => 'available',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Platform Administration');
        $response->assertSee('1 clients &middot; 0 providers', false);
        $response->assertViewHas('totalUsers', 1);
        $response->assertSee('GOOD MORNING');
        $response->assertSee('data-greeting-name', false);
        $response->assertSee('Platform Activity Overview');
        $response->assertSee('Per Week');
        $response->assertSee('Per Month');
        $response->assertDontSee('admin-graph-metric-btn');
        $response->assertDontSee('admin-readout-events');
        $response->assertSee('id="notif-badge"', false);
        $response->assertSee(route('admin.notifications'), false);
        $response->assertDontSee('Tracked user events');
        $response->assertDontSee('Public Home');
        $response->assertDontSee('Recent User Activity');
        $response->assertDontSee('Database Engine:');

        $this->actingAs($admin)->get(route('admin.dogs'))
            ->assertStatus(200)
            ->assertSee('Copper')
            ->assertDontSee('+ Add a New Dog')
            ->assertDontSee('admin-detail-modify-btn')
            ->assertDontSee('admin-detail-delete-form')
            ->assertDontSee('data-status="deleted"', false)
            ->assertSee('Read-Only View');

        // Admin has read-only access to dogs (cannot modify, change status, or delete)
        $this->actingAs($admin)->put(route('admin.dogs.update', $dog), [
            'name' => 'Copper Modified',
            'breed' => 'Goldendoodle',
            'city' => 'Yaounde',
            'status' => 'rehomed',
            'description' => 'Updated by platform admin.',
        ])->assertStatus(403);

        $this->actingAs($admin)->post(route('admin.dogs.status', $dog), [
            'status' => 'rehomed',
        ])->assertStatus(403);

        $this->actingAs($admin)->delete(route('admin.dogs.delete', $dog))
            ->assertStatus(403);

        $this->assertDatabaseHas('dogs', [
            'id' => $dog->id,
            'name' => 'Copper',
            'status' => 'available',
            'deleted_at' => null,
        ]);

        $this->actingAs($admin)->get(route('admin.users'))
            ->assertStatus(200)
            ->assertSee('Sample Adopter')
            ->assertSee('+ Add User')
            ->assertViewHas('users', fn ($users) => $users->every(fn ($u) => $u->role !== 'admin' && $u->id !== $admin->id))
            ->assertDontSee('data-role="admin"', false)
            ->assertDontSee('data-role="deleted"', false)
            ->assertDontSee('Manage Platform Users')
            ->assertDontSee('Create an Adopter Client, Dog Provider, or Administrator account.');

        // Admin cannot manage their own administrator account
        $this->actingAs($admin)->post(route('admin.users.role', $admin), ['role' => 'client'])
            ->assertStatus(403);

        // Admin can add a new user directly with country phone code
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Created Provider',
            'email' => 'created.provider@example.com',
            'role' => 'provider',
            'password' => 'secret1234',
            'phone_country_code' => '+237',
            'phone' => '677 000 111',
            'city' => 'Douala',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', [
            'email' => 'created.provider@example.com',
            'role' => 'provider',
            'phone' => '+237 677 000 111',
        ]);

        $this->actingAs($admin)->get(route('admin.applications'))
            ->assertStatus(200)
            ->assertDontSee('Review full adopter applications, manage approvals, verify payments, and confirm handovers.');

        $this->actingAs($admin)->post(route('admin.users.role', $client), ['role' => 'provider'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $client->id, 'role' => 'provider']);

        $this->actingAs($admin)->delete(route('admin.users.delete', $client))
            ->assertRedirect();
        $this->assertSoftDeleted('users', ['id' => $client->id]);
        $this->assertDatabaseHas('users', ['id' => $client->id]);

        $this->actingAs($admin)->get(route('admin.logs'))
            ->assertStatus(200)
            ->assertSee('Activity Logs')
            ->assertSee('All Activities')
            ->assertSee('data-local-time', false)
            ->assertDontSee('Auth & Logins')
            ->assertSee('Sample Adopter')
            ->assertSee('Created Provider');

        $this->actingAs($admin)->get(route('admin.notifications'))
            ->assertStatus(200)
            ->assertSee('Adoption Alerts')
            ->assertSee('Platform Activity Alerts');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('home'));
    }

    public function test_instant_json_delete_and_status_actions_work_without_redirects(): void
    {
        $providerA = User::factory()->create(['role' => 'provider']);
        $providerB = User::factory()->create(['role' => 'provider']);
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);

        $dogA = Dog::create([
            'user_id' => $providerA->id,
            'provider_name' => $providerA->name,
            'name' => 'Rocky',
            'breed' => 'Goldendoodle',
            'age' => '2 Years',
            'city' => 'Austin, TX',
            'description' => 'Friendly dog',
            'status' => 'available',
        ]);
        $dogB = Dog::create([
            'user_id' => $providerB->id,
            'provider_name' => $providerB->name,
            'name' => 'Buddy',
            'breed' => 'Labrador',
            'age' => '3 Years',
            'city' => 'Dallas, TX',
            'description' => 'Playful dog',
            'status' => 'available',
        ]);

        $this->actingAs($providerA)
            ->deleteJson(route('provider.dogs.delete', $dogB))
            ->assertStatus(403);
        $this->assertDatabaseHas('dogs', ['id' => $dogB->id]);

        $this->actingAs($providerA)
            ->deleteJson(route('provider.dogs.delete', $dogA))
            ->assertOk()
            ->assertJson(['deleted' => true, 'id' => $dogA->id]);
        $this->assertSoftDeleted('dogs', ['id' => $dogA->id]);

        $application = AdoptionApplication::create([
            'user_id' => $client->id,
            'dog_id' => $dogB->id,
            'full_name' => $client->name,
            'email' => $client->email,
            'applicant_name' => $client->name,
            'applicant_email' => $client->email,
            'applicant_phone' => '+237 677 000 111',
            'status' => 'pending',
        ]);

        // Provider A cannot update Provider B's application
        $this->actingAs($providerA)
            ->postJson(route('provider.applications.update', $application), ['status' => 'under_review'])
            ->assertStatus(403);

        $this->actingAs($providerB)
            ->postJson(route('provider.applications.update', $application), ['status' => 'under_review'])
            ->assertOk()
            ->assertJson(['updated' => true, 'id' => $application->id, 'status' => 'under_review', 'status_label' => 'Under Review']);

        // Admin is strictly read-only on applications and dogs
        $this->actingAs($admin)
            ->postJson(route('admin.applications.update', $application), ['status' => 'approved'])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->postJson(route('admin.dogs.status', $dogB), ['status' => 'pending'])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->deleteJson(route('admin.dogs.delete', $dogB))
            ->assertStatus(403);
        $this->assertDatabaseHas('dogs', ['id' => $dogB->id, 'deleted_at' => null]);

        // Only owning provider can approve application or soft-delete their dog
        $this->actingAs($providerB)
            ->postJson(route('provider.applications.update', $application), ['status' => 'approved'])
            ->assertOk()
            ->assertJson(['updated' => true, 'id' => $application->id, 'status' => 'approved', 'status_label' => 'Approved']);

        $this->actingAs($providerB)
            ->deleteJson(route('provider.dogs.delete', $dogB))
            ->assertOk()
            ->assertJson(['deleted' => true, 'id' => $dogB->id]);
        $this->assertSoftDeleted('dogs', ['id' => $dogB->id]);

        $this->actingAs($admin)
            ->postJson(route('admin.users.role', $client), ['role' => 'provider'])
            ->assertOk()
            ->assertJson(['updated' => true, 'id' => $client->id, 'role' => 'provider']);

        $this->actingAs($admin)
            ->deleteJson(route('admin.users.delete', $client))
            ->assertOk()
            ->assertJson(['deleted' => true, 'id' => $client->id]);
        $this->assertSoftDeleted('users', ['id' => $client->id]);
    }

    public function test_user_actions_stay_scoped_to_own_space_while_deletions_remain_in_database_for_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $providerA = User::factory()->create(['role' => 'provider', 'name' => 'Shelter Alpha']);
        $providerB = User::factory()->create(['role' => 'provider', 'name' => 'Shelter Beta']);
        $client = User::factory()->create(['role' => 'client']);

        $dogA = Dog::create([
            'user_id' => $providerA->id,
            'provider_name' => $providerA->name,
            'name' => 'AlphaPup',
            'breed' => 'Goldendoodle',
            'age' => '1 Year',
            'city' => 'Douala',
            'description' => 'Owned by Shelter Alpha',
            'status' => 'available',
        ]);

        // Provider A deletes AlphaPup: gone from provider/client views, stays in DB, logged & visible to Admin
        $this->actingAs($providerA)
            ->deleteJson(route('provider.dogs.delete', $dogA))
            ->assertOk();

        $this->assertSoftDeleted('dogs', ['id' => $dogA->id]);
        $this->assertDatabaseHas('dogs', ['id' => $dogA->id, 'name' => 'AlphaPup']);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $providerA->id,
            'action' => 'dog_deleted',
            'subject_id' => $dogA->id,
        ]);
        // Admin receives a platform oversight notification that the provider deleted the dog
        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $admin->id,
            'type' => 'dog_deleted',
            'dog_id' => $dogA->id,
        ]);
        // Clients and other providers do NOT get notified about dog deletion
        $this->assertDatabaseMissing('user_notifications', [
            'user_id' => $client->id,
            'type' => 'dog_deleted',
        ]);

        // When a client opens notifications and dismisses one, Admin sees both actions in Activity Logs while the record stays in DB
        $clientNotif = UserNotification::create([
            'user_id' => $client->id,
            'type' => 'application_updated',
            'title' => 'Application Approved: AlphaPup',
            'message' => 'Your application was approved.',
        ]);

        $this->actingAs($client)->get(route('client.notifications'))
            ->assertStatus(200)
            ->assertSee('Application Approved: AlphaPup');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $client->id,
            'action' => 'notifications_viewed',
        ]);

        $this->actingAs($client)->postJson(route('notifications.read', $clientNotif))
            ->assertOk();

        $this->assertSoftDeleted('user_notifications', ['id' => $clientNotif->id]);
        $this->assertDatabaseHas('user_notifications', ['id' => $clientNotif->id, 'title' => 'Application Approved: AlphaPup']);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $client->id,
            'action' => 'notification_dismissed',
            'subject_id' => $clientNotif->id,
        ]);

        // Deleted dog disappears everywhere on the site (provider, client, landing, map, admin dogs)
        // while staying preserved in the database and recorded in Admin Activity Logs
        $this->actingAs($providerA)->get(route('provider.dogs'))
            ->assertStatus(200)
            ->assertDontSee('AlphaPup');

        $this->actingAs($client)->get(route('client.dogs'))
            ->assertStatus(200)
            ->assertDontSee('AlphaPup');

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertDontSee('AlphaPup');

        $this->getJson(route('dogs.map-feed'))
            ->assertStatus(200)
            ->assertJsonMissing(['name' => 'AlphaPup']);

        $this->actingAs($admin)->get(route('admin.dogs'))
            ->assertStatus(200)
            ->assertDontSee('AlphaPup')
            ->assertDontSee('Deleted (');

        $this->actingAs($admin)->get(route('admin.logs'))
            ->assertStatus(200)
            ->assertSee('AlphaPup')
            ->assertSee('Shelter Alpha');

        // Dismissing notifications only affects the acting user's space and preserves rows in DB
        $notifA = UserNotification::create([
            'user_id' => $providerA->id,
            'type' => 'client_chat',
            'title' => 'Chat for Alpha',
            'message' => 'Hello Alpha',
        ]);
        $notifB = UserNotification::create([
            'user_id' => $providerB->id,
            'type' => 'client_chat',
            'title' => 'Chat for Beta',
            'message' => 'Hello Beta',
        ]);

        // Provider A cannot dismiss Provider B's notification
        $this->actingAs($providerA)
            ->postJson(route('notifications.read', $notifB))
            ->assertStatus(403);

        // Provider A clears their own notifications: stays in DB (soft-deleted), Provider B unaffected
        $this->actingAs($providerA)
            ->postJson(route('notifications.read-all'))
            ->assertOk();

        $this->assertSoftDeleted('user_notifications', ['id' => $notifA->id]);
        $this->assertDatabaseHas('user_notifications', ['id' => $notifA->id, 'title' => 'Chat for Alpha']);
        $this->assertNull($notifB->fresh()->deleted_at);

        $this->actingAs($providerA)->get(route('provider.notifications'))
            ->assertStatus(200)
            ->assertDontSee('Chat for Alpha');

        $this->actingAs($providerB)->get(route('provider.notifications'))
            ->assertStatus(200)
            ->assertSee('Chat for Beta');
    }

    public function test_provider_can_store_dog_via_json_and_compressed_photo_data_urls(): void
    {
        $provider = User::factory()->create(['role' => 'provider']);
        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $pngDataUrl = 'data:image/png;base64,'.base64_encode($pngBinary);

        $tmpJpg = imagecreatetruecolor(2, 2);
        ob_start();
        imagejpeg($tmpJpg);
        $jpgBinary = (string) ob_get_clean();
        $jpgDataUrl = 'data:image/jpeg;base64,'.base64_encode($jpgBinary);

        $response = $this->actingAs($provider)->postJson(route('provider.dogs.store'), [
            'name' => 'Champi',
            'breed' => 'German Shepherd',
            'gender' => 'Female',
            'size' => 'Large',
            'country' => 'Cameroon',
            'city' => 'Yaounde',
            'adoption_fee' => 250,
            'description' => 'Loving companion ready for rehoming.',
            'video_url' => 'https://www.youtube.com/shorts/xVkFJxkvc2w',
            'main_photo_index' => 1,
            'photo_data_urls' => [$pngDataUrl, $jpgDataUrl],
        ]);

        $response->assertCreated()->assertJson(['saved' => true]);
        $dogData = $response->json('dog');
        $this->assertSame('Cameroon', $dogData['country']);
        $this->assertCount(2, $dogData['photos']);
        $this->assertStringEndsWith('.jpg', $dogData['image']);
        $this->assertSame($dogData['image'], $dogData['photos'][0]);

        foreach ($dogData['photos'] as $photoPath) {
            $savedPath = public_path(ltrim($photoPath, '/'));
            $this->assertFileExists($savedPath);
            if (File::exists($savedPath)) {
                File::delete($savedPath);
            }
        }
    }

    public function test_mongodb_cached_models_round_trip_through_file_cache_without_incomplete_class(): void
    {
        $provider = User::factory()->create(['role' => 'provider', 'name' => 'Cache Shelter']);
        $client = User::factory()->create(['role' => 'client', 'name' => 'Cache Adopter']);
        $dog = Dog::create([
            'user_id' => $provider->id,
            'provider_name' => $provider->name,
            'name' => 'CachePup',
            'breed' => 'Poodle',
            'age' => '2 Years',
            'city' => 'Kribi',
            'description' => 'Friendly dog',
            'status' => 'available',
        ]);
        AdoptionApplication::create([
            'user_id' => $client->id,
            'dog_id' => $dog->id,
            'applicant_name' => $client->name,
            'applicant_email' => $client->email,
            'applicant_phone' => '+237 677000111',
            'home_environment' => 'House',
            'care_plan' => 'Daily walks',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        config(['cache.default' => 'file']);
        Cache::store('file')->flush();

        // Hit twice: first populates file cache, second reads from file cache (verifying zero __PHP_Incomplete_Class)
        for ($i = 0; $i < 2; $i++) {
            $this->actingAs($provider)->get(route('provider.dogs'))
                ->assertStatus(200)
                ->assertSee('CachePup')
                ->assertSee('All (1)');

            $this->actingAs($provider)->get(route('provider.applications'))
                ->assertStatus(200)
                ->assertSee('CachePup')
                ->assertSee('Cache Adopter');
        }

        Cache::store('file')->flush();
    }

    public function test_users_can_delete_applications_from_own_space_while_preserving_db_and_logging_for_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $provider = User::factory()->create(['role' => 'provider', 'name' => 'Kribi Shelter']);
        $otherProvider = User::factory()->create(['role' => 'provider', 'name' => 'Other Shelter']);
        $client = User::factory()->create(['role' => 'client', 'name' => 'Client One', 'email' => 'client.one@gmail.com']);
        $otherClient = User::factory()->create(['role' => 'client', 'name' => 'Client Two']);

        $dog = Dog::create([
            'user_id' => $provider->id,
            'provider_name' => $provider->name,
            'name' => 'KribiPup',
            'breed' => 'Poodle',
            'age' => '2 Years',
            'city' => 'Kribi',
            'country' => 'Cameroon',
            'latitude' => 2.94341,
            'longitude' => 9.912699,
            'description' => 'Playful dog',
            'status' => 'available',
        ]);

        $app = AdoptionApplication::create([
            'user_id' => $client->id,
            'dog_id' => $dog->id,
            'applicant_name' => $client->name,
            'applicant_email' => $client->email,
            'applicant_phone' => '+237 677000111',
            'home_environment' => 'House',
            'care_plan' => 'Love and care',
            'status' => 'under_review',
            'submitted_at' => now(),
        ]);

        // Provider profile edit button function & dog location map are present
        $this->actingAs($provider)->get(route('provider.profile'))
            ->assertStatus(200)
            ->assertSee('function toggleProfileEdit', false);

        $this->actingAs($client)->get(route('client.dogs'))
            ->assertStatus(200)
            ->assertSee('Location on Map')
            ->assertSee('detail-location-map-iframe', false)
            ->assertSee('Message Us')
            ->assertSee('mail.google.com/mail/', false)
            ->assertSee('authuser='.rawurlencode($client->email), false)
            ->assertSee('data-mailto="mailto:tarakarkidoodlesrescueandrehom@gmail.com"', false)
            ->assertDontSee('floating-whatsapp-btn', false);

        // Other users cannot delete this application
        $this->actingAs($otherClient)->deleteJson(route('client.applications.delete', $app))
            ->assertStatus(403);
        $this->actingAs($otherProvider)->deleteJson(route('provider.applications.delete', $app))
            ->assertStatus(403);

        // Client deletes application from their page -> hidden for client, STILL visible for provider & admin & in DB
        $this->actingAs($client)->deleteJson(route('client.applications.delete', $app))
            ->assertOk()
            ->assertJson(['deleted' => true, 'id' => $app->id]);

        $this->assertDatabaseHas('adoption_applications', ['id' => $app->id]);
        $this->assertNotNull($app->fresh()->client_deleted_at);
        $this->assertNull($app->fresh()->provider_deleted_at);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $client->id,
            'action' => 'application_deleted',
            'subject_id' => $app->id,
        ]);

        $this->actingAs($client)->get(route('client.adoption'))
            ->assertStatus(200)
            ->assertViewHas('applications', fn ($apps): bool => $apps->isEmpty())
            ->assertDontSee('KribiPup');

        $this->actingAs($provider)->get(route('provider.applications'))
            ->assertStatus(200)
            ->assertSee($app->formattedCode());

        // Provider Home reflects under_review even if the dog is soft-deleted later
        $dog->delete();
        $this->actingAs($provider)->get(route('provider.dashboard'))
            ->assertStatus(200)
            ->assertViewHas('underReviewAppsCount', 1);

        // Provider deletes application from their page -> hidden for provider, STILL in DB & visible to Admin
        $this->actingAs($provider)->deleteJson(route('provider.applications.delete', $app))
            ->assertOk()
            ->assertJson(['deleted' => true, 'id' => $app->id]);

        $this->assertDatabaseHas('adoption_applications', ['id' => $app->id]);
        $this->assertNotNull($app->fresh()->provider_deleted_at);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $provider->id,
            'action' => 'application_deleted',
            'subject_id' => $app->id,
        ]);

        $this->actingAs($provider)->get(route('provider.applications'))
            ->assertStatus(200)
            ->assertDontSee($app->formattedCode());

        $this->actingAs($admin)->get(route('admin.applications'))
            ->assertStatus(200)
            ->assertSee($app->formattedCode());

        $this->actingAs($admin)->get(route('admin.logs'))
            ->assertStatus(200)
            ->assertSee($app->formattedCode())
            ->assertSee('application deleted');
    }

    public function test_private_provider_registration_requires_secret_token_and_is_unlisted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);
        $existingProvider = User::factory()->create(['role' => 'provider']);

        // Public pages never expose or link the private provider registration route
        $this->get(route('home'))->assertDontSee('/onboarding/provider');
        $this->get(route('register'))->assertDontSee('/onboarding/provider');
        $this->get(route('login'))->assertDontSee('/onboarding/provider');

        // Only admins can generate 1-time provider invite links
        $this->actingAs($client)->postJson(route('admin.provider-invites.store'))->assertForbidden();
        $this->actingAs($existingProvider)->postJson(route('admin.provider-invites.store'))->assertForbidden();

        // Admin generates a single-use invite link
        $inviteResponse = $this->actingAs($admin)->postJson(route('admin.provider-invites.store'))
            ->assertOk()
            ->assertJsonStructure(['url', 'expires_at']);

        $inviteUrl = (string) $inviteResponse->json('url');
        $token = basename((string) parse_url($inviteUrl, PHP_URL_PATH));

        // Unknown token returns 404
        $this->get(route('provider.register', ['token' => 'wrong-token']))
            ->assertNotFound();

        // Valid 1-time token renders the unlisted provider signup page
        $this->get(route('provider.register', ['token' => $token]))
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertSee('Create Provider Account');

        // Submitting with the valid 1-time token creates a provider account and immediately expires the link
        $response = $this->post(route('provider.register.store', ['token' => $token]), [
            'name' => 'Secret Shelter',
            'email' => 'secret.shelter@example.com',
            'country_code' => '+1',
            'phone' => '510 775 2317',
            'city' => 'Oakland',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('provider.dashboard'));
        $this->assertAuthenticated();
        $provider = User::where('email', 'secret.shelter@example.com')->first();
        $this->assertNotNull($provider);
        $this->assertSame('provider', $provider->role);
        $this->assertSame('+1 510 775 2317', $provider->phone);
        $this->assertSame('Oakland', $provider->city);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $provider->id,
            'action' => 'register',
        ]);

        // Reusing the exact same link immediately returns 404 (auto-expired after 1 use)
        $this->get(route('provider.register', ['token' => $token]))
            ->assertNotFound();
        $this->post(route('provider.register.store', ['token' => $token]), [
            'name' => 'Second Shelter',
            'email' => 'second.shelter@example.com',
            'country_code' => '+1',
            'phone' => '510 775 2318',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertNotFound();

        // Expired (>24h) invite also returns 404
        $expired = ProviderInvite::issueForAdmin($admin, 24);
        $expired['invite']->update(['expires_at' => now()->subMinute()]);
        $this->get(route('provider.register', ['token' => $expired['plain_token']]))
            ->assertNotFound();
    }
}
