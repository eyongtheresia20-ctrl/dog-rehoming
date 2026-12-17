<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\Concerns\HasAutoIncrementId;
use App\Models\Dog;
use App\Models\Payment;
use App\Models\StoredMedia;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdoptionController extends Controller
{
    /**
     * Show the dedicated 4-step Adoption Application portal for a specific dog.
     */
    public function create(int|string $dog): View|RedirectResponse
    {
        $dogId = (int) $dog;
        $verDogs = (int) Cache::get('ver_dogs', Cache::get('app_data_version', 1));
        $dogAttributes = Cache::remember(
            "dog_detail_v{$verDogs}_{$dogId}",
            600,
            static function () use ($dogId): ?array {
                $found = Dog::find($dogId);

                return $found ? HasAutoIncrementId::cacheableAttributes($found) : null;
            }
        );

        if ($dogAttributes === null) {
            abort(404);
        }

        $dogModel = (new Dog)->newFromBuilder($dogAttributes);

        if (! Auth::check()) {
            return redirect()->route('login', [
                'intent' => 'adopt',
                'dog_id' => $dogModel->id,
            ])->with('info', 'Please sign in to proceed with your adoption application.');
        }

        $user = Auth::user();

        if ($dogModel->status === 'rehomed') {
            return redirect()->route('client.dogs')
                ->with('info', "{$dogModel->name} has already been rehomed with a loving family.");
        }

        $verApps = (int) Cache::get('ver_apps', Cache::get('app_data_version', 1));
        $existingAppAttrs = Cache::remember(
            "user_dog_app_v{$verApps}_u{$user->id}_d{$dogModel->id}",
            600,
            static function () use ($user, $dogModel): ?array {
                $found = AdoptionApplication::where('user_id', $user->id)
                    ->where('dog_id', $dogModel->id)
                    ->whereIn('status', ['pending', 'under_review', 'approved', 'completed'])
                    ->first();

                return $found ? HasAutoIncrementId::cacheableAttributes($found) : null;
            }
        );

        $existingApplication = $existingAppAttrs !== null
            ? (new AdoptionApplication)->newFromBuilder($existingAppAttrs)
            : null;

        return view('adoption.apply', [
            'user' => $user,
            'dog' => $dogModel,
            'existingApplication' => $existingApplication,
        ]);
    }

    /**
     * Submit an adoption application for a dog.
     */
    public function submit(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login', [
                'intent' => 'adopt',
                'dog_id' => $request->input('dog_id'),
            ])->with('info', 'Please sign in to proceed with your adoption request.');
        }

        $validated = $request->validate([
            'dog_id' => ['required', 'integer', static function (string $attribute, mixed $value, \Closure $fail): void {
                if (! Dog::find((int) $value)) {
                    $fail('The selected dog is no longer available.');
                }
            }],
            'full_name' => ['required_without:applicant_name', 'nullable', 'string', 'max:255'],
            'applicant_name' => ['required_without:full_name', 'nullable', 'string', 'max:255'],
            'email' => ['required_without:applicant_email', 'nullable', 'string', 'email', 'max:255'],
            'applicant_email' => ['required_without:email', 'nullable', 'string', 'email', 'max:255'],
            'phone' => ['required_without:applicant_phone', 'nullable', 'string', 'max:50'],
            'phone_country_code' => ['nullable', 'string', 'max:10'],
            'applicant_phone' => ['required_without:phone', 'nullable', 'string', 'max:50'],
            'age' => ['nullable', 'integer', 'min:18', 'max:100'],
            'date_of_birth' => ['nullable', 'date'],
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'accommodation_type' => ['nullable', 'string', 'max:100'],
            'home_environment' => ['nullable', 'string', 'max:255'],
            'has_outdoor_space' => ['nullable', 'boolean'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_country_code' => ['nullable', 'string', 'max:10'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:50'],
            'household_members' => ['nullable', 'string', 'max:100'],
            'household_agrees' => ['nullable', 'boolean'],
            'landlord_permission' => ['nullable', 'string', 'max:100'],
            'previous_dog_experience' => ['nullable', 'boolean'],
            'has_other_pets' => ['nullable', 'boolean'],
            'care_responsibility' => ['nullable', 'string', 'max:255'],
            'travel_care_plan' => ['nullable', 'string', 'max:255'],
            'financial_readiness' => ['nullable', 'boolean'],
            'adoption_reason' => ['nullable', 'string', 'max:2000'],
            'care_plan' => ['nullable', 'string', 'max:2000'],
            'dog_alone_hours' => ['nullable', 'string', 'max:100'],
            'additional_comments' => ['nullable', 'string', 'max:2000'],
            'agreement_accepted' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $dog = Dog::findOrFail((int) $validated['dog_id']);

        $fullName = $validated['full_name'] ?? $validated['applicant_name'] ?? $user->name;
        $email = $validated['email'] ?? $validated['applicant_email'] ?? $user->email;
        $rawPhone = trim((string) ($validated['phone'] ?? $validated['applicant_phone'] ?? ($user->phone ?? '')));
        $countryCode = trim((string) ($validated['phone_country_code'] ?? ''));
        $phone = ($countryCode !== '' && ! str_starts_with($rawPhone, '+'))
            ? trim($countryCode.' '.$rawPhone)
            : $rawPhone;

        $emergencyName = trim((string) ($validated['emergency_contact_name'] ?? ''));
        $emergencyCode = trim((string) ($validated['emergency_country_code'] ?? ''));
        $emergencyRawPhone = trim((string) ($validated['emergency_contact_phone'] ?? ''));
        $emergencyPhone = ($emergencyCode !== '' && $emergencyRawPhone !== '' && ! str_starts_with($emergencyRawPhone, '+'))
            ? trim($emergencyCode.' '.$emergencyRawPhone)
            : $emergencyRawPhone;
        $emergencyContact = $validated['emergency_contact']
            ?? trim(implode(' — ', array_filter([$emergencyName, $emergencyPhone])));
        $accommodation = $validated['accommodation_type'] ?? $validated['home_environment'] ?? 'Independent house';
        $homeEnvironment = $validated['home_environment'] ?? trim(implode(', ', array_filter([
            $accommodation,
            $validated['city'] ?? null,
            $validated['country'] ?? null,
        ])));
        $reason = $validated['adoption_reason'] ?? $validated['care_plan'] ?? '';

        $application = AdoptionApplication::create([
            'user_id' => $user->id,
            'dog_id' => $dog->id,
            'applicant_name' => $fullName,
            'applicant_email' => $email,
            'applicant_phone' => $phone,
            'home_environment' => $homeEnvironment !== '' ? $homeEnvironment : 'Independent house',
            'care_plan' => $reason,
            'full_name' => $fullName,
            'phone' => $phone,
            'email' => $email,
            'age' => isset($validated['age']) ? (string) $validated['age'] : null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'country' => $validated['country'] ?? null,
            'city' => $validated['city'] ?? $user->city,
            'address' => $validated['address'] ?? null,
            'accommodation_type' => $accommodation,
            'has_outdoor_space' => $request->boolean('has_outdoor_space'),
            'emergency_contact' => $emergencyContact !== '' ? $emergencyContact : null,
            'household_members' => $validated['household_members'] ?? null,
            'household_agrees' => $request->has('household_agrees') ? $request->boolean('household_agrees') : true,
            'landlord_permission' => $validated['landlord_permission'] ?? null,
            'previous_dog_experience' => $request->boolean('previous_dog_experience'),
            'has_other_pets' => $request->boolean('has_other_pets'),
            'care_responsibility' => $validated['care_responsibility'] ?? null,
            'travel_care_plan' => $validated['travel_care_plan'] ?? null,
            'financial_readiness' => $request->has('financial_readiness') ? $request->boolean('financial_readiness') : true,
            'adoption_reason' => $reason,
            'dog_alone_hours' => $validated['dog_alone_hours'] ?? null,
            'additional_comments' => $validated['additional_comments'] ?? null,
            'agreement_accepted' => $request->has('agreement_accepted') ? $request->boolean('agreement_accepted') : true,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $ipAddress = $request->ip();
        $application->setRelation('dog', $dog);
        defer(static function () use ($user, $application, $dog, $ipAddress): void {
            ActivityLog::record(
                $user,
                'application_submitted',
                'applications',
                "{$user->name} submitted application {$application->formattedCode()} for {$dog->name}.",
                AdoptionApplication::class,
                $application->id,
                [],
                $ipAddress
            );
            UserNotification::notifyApplicationSubmitted($application);
        });

        return redirect()->route('client.adoption')
            ->with('success', "Application {$application->formattedCode()} for {$dog->name} submitted! Our team will review your home and contact details.");
    }

    /**
     * Submit preferred payment method so the provider can send payment account details.
     */
    public function pay(Request $request, AdoptionApplication $application): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || $application->user_id !== $user->id) {
            abort(403);
        }

        if ($application->status !== 'approved') {
            return redirect()->route('client.adoption')
                ->with('error', 'Payment only becomes available after your adoption application is approved.');
        }

        if ($application->isPaid()) {
            return redirect()->route('client.adoption')
                ->with('info', "Payment for {$application->formattedCode()} has already been confirmed.");
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:PayPal,Apple Pay,Chime,Cash App'],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
        ]);

        $fee = (int) ($application->dog->adoption_fee ?? 250);
        $clientNote = trim((string) ($validated['transaction_reference'] ?? ''));
        $reference = $clientNote !== '' ? $clientNote : 'REQ-'.strtoupper(Str::random(6));

        Payment::updateOrCreate(
            ['adoption_application_id' => $application->id],
            [
                'user_id' => $user->id,
                'dog_id' => $application->dog_id,
                'amount' => $fee,
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $reference,
                'payment_account_details' => null,
                'provider_instructions' => null,
                'account_sent_at' => null,
                'client_submitted_at' => null,
                'status' => 'awaiting_account',
                'paid_at' => null,
            ]
        );

        $ipAddress = $request->ip();
        $method = $validated['payment_method'];
        defer(static function () use ($user, $application, $fee, $method, $clientNote, $ipAddress): void {
            ActivityLog::record(
                $user,
                'payment_requested',
                'payments',
                "{$user->name} selected {$method} to pay $".number_format($fee)." for {$application->formattedCode()} and requested payment account details.",
                AdoptionApplication::class,
                $application->id,
                [],
                $ipAddress
            );
            UserNotification::notifyPaymentRequested($application, $fee, $method, $clientNote !== '' ? $clientNote : null);
        });
        $this->clearPaymentCaches();

        return redirect()->route('client.adoption')
            ->with('success', "You selected {$validated['payment_method']}. The dog provider has been notified and will send you the payment account details shortly.");
    }

    /**
     * Client marks payment as sent after paying to the provider's supplied account.
     */
    public function markPaymentSent(Request $request, AdoptionApplication $application): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || $application->user_id !== $user->id) {
            abort(403);
        }

        $application->loadMissing(['dog', 'payment']);
        $payment = $application->payment;

        if (! $payment || $application->isPaid()) {
            return redirect()->route('client.adoption')
                ->with('info', 'No pending payment instruction found to mark as sent.');
        }

        $validated = $request->validate([
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'proof_screenshot' => ['nullable', 'image', 'max:10240'],
            'proof_screenshot_data_url' => ['nullable', 'string', 'max:3500000'],
        ]);

        $proofImageUrl = $payment->proof_image;
        if ($request->hasFile('proof_screenshot')) {
            $stored = StoredMedia::storeUploadedImage($request->file('proof_screenshot'));
            if ($stored !== null) {
                $proofImageUrl = $stored;
            }
        } elseif (! empty($validated['proof_screenshot_data_url'])) {
            $stored = StoredMedia::storeImageDataUrl((string) $validated['proof_screenshot_data_url']);
            if ($stored !== null) {
                $proofImageUrl = $stored;
            }
        }

        $clientRef = trim((string) ($validated['transaction_reference'] ?? ''));

        $payment->update([
            'transaction_reference' => $clientRef !== '' ? $clientRef : ($payment->transaction_reference ?: 'Screenshot uploaded'),
            'proof_image' => $proofImageUrl,
            'status' => 'submitted',
            'client_submitted_at' => now(),
        ]);

        $ipAddress = $request->ip();
        defer(static function () use ($user, $application, $payment, $ipAddress): void {
            ActivityLog::record(
                $user,
                'payment_submitted',
                'payments',
                "{$user->name} marked payment for {$application->formattedCode()} via {$payment->payment_method} ({$payment->transaction_reference}) as sent.",
                Payment::class,
                $payment->id,
                [],
                $ipAddress
            );
            UserNotification::notifyPaymentSubmittedByClient($application, $payment);
        });
        $this->clearPaymentCaches();

        return redirect()->route('client.adoption')
            ->with('success', 'Payment marked as sent! The provider will verify receipt and finalize your adoption.');
    }

    /**
     * Bust application & activity caches after payment state transitions (without evicting user/dog caches).
     */
    private function clearPaymentCaches(): void
    {
        foreach (['ver_apps', 'ver_activity', 'app_data_version'] as $key) {
            Cache::put($key, ((int) Cache::get($key, 1)) + 1, 86400);
        }
    }
}
