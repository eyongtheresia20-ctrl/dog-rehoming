<!DOCTYPE html>
<html lang="en" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adoption Application for {{ $dog->name }} - Goldendoodle Rehoming</title>
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.scrollTo(0, 0);
        window.addEventListener('DOMContentLoaded', function() {
            window.scrollTo({ top: 0, behavior: 'instant' });
        });
        window.addEventListener('pageshow', function() {
            window.scrollTo({ top: 0, behavior: 'instant' });
        });
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#fbf7f0] text-zinc-900 font-sans antialiased">

    @php
        $photos = is_array($dog->photos) && count($dog->photos) > 0
            ? $dog->photos
            : [$dog->image ?: '/images/auth-dog-side.jpg'];
        $dogPhoto = $photos[0] ?? '/images/auth-dog-side.jpg';
        $fee = (int) ($dog->adoption_fee ?? 250);
    @endphp

    <!-- Top Portal Bar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-stone-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('client.dogs') }}" class="inline-flex items-center gap-2 text-xs font-bold text-zinc-600 hover:text-[#b4533c] transition">
                <span>&larr;</span>
                <span>Back to Dogs</span>
            </a>

            <a href="{{ route('client.adoption') }}" class="text-xs font-bold text-zinc-900 hover:text-[#b4533c] transition">
                My Applications
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">

        <!-- Portal Intro + Step Progress Card -->
        <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-[#f3ddd1]/55 text-zinc-900">
                        Adoption Application
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-zinc-900 mt-2 tracking-tight">
                        Give {{ $dog->name }} a loving home.
                    </h1>
                    <p class="text-sm text-zinc-500 mt-1">
                        A few thoughtful steps help our team ensure the right match for your household and your new companion.
                    </p>
                </div>

                <div class="sm:text-right shrink-0">
                    <div id="step-counter-label" class="text-xs font-black uppercase tracking-wider text-[#b4533c]">Step 1 of 4</div>
                    <div id="step-percent-label" class="text-2xl font-black text-zinc-900">25%</div>
                </div>
            </div>

            <!-- 4-Step Progress Track -->
            <div class="space-y-3">
                <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
                    <div id="wizard-progress-bar" class="h-full bg-gradient-to-r from-[#b4533c] to-[#cf6f57] rounded-full transition-all duration-300" style="width: 25%"></div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs font-bold">
                    <button type="button" onclick="goToWizardStep(1)" data-step-tab="1" class="step-tab-btn px-3 py-2 rounded-xl text-left bg-[#b4533c] text-white transition">
                        1. Personal Info
                    </button>
                    <button type="button" onclick="goToWizardStep(2)" data-step-tab="2" class="step-tab-btn px-3 py-2 rounded-xl text-left bg-stone-100 text-zinc-500 transition">
                        2. Pet Experience
                    </button>
                    <button type="button" onclick="goToWizardStep(3)" data-step-tab="3" class="step-tab-btn px-3 py-2 rounded-xl text-left bg-stone-100 text-zinc-500 transition">
                        3. Home &amp; Care
                    </button>
                    <button type="button" onclick="goToWizardStep(4)" data-step-tab="4" class="step-tab-btn px-3 py-2 rounded-xl text-left bg-stone-100 text-zinc-500 transition">
                        4. Review &amp; Submit
                    </button>
                </div>
            </div>
        </div>

        @if (!empty($existingApplication))
            <div class="p-5 rounded-2xl bg-stone-100 border border-stone-200 text-zinc-900 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <strong>You already have an active application ({{ $existingApplication->formattedCode() }}) for {{ $dog->name }}.</strong>
                    <p class="text-xs text-zinc-700 mt-0.5">Current status: {{ ucfirst(str_replace('_', ' ', $existingApplication->status)) }}. You can track progress or complete payment from My Applications.</p>
                </div>
                <a href="{{ route('client.adoption') }}" class="px-5 py-2 rounded-xl text-xs font-black bg-[#b4533c] text-white shrink-0 text-center">
                    Go to My Applications
                </a>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Dog Summary Card -->
            <aside class="lg:col-span-4 bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden lg:sticky lg:top-24">
                <img src="{{ $dogPhoto }}" alt="{{ $dog->name }}" class="w-full h-56 object-cover">
                <div class="p-6 space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">You're applying to adopt</span>
                        <h2 class="text-2xl font-black text-zinc-900 mt-0.5">{{ $dog->name }}</h2>
                        <p class="text-xs font-semibold text-zinc-500 mt-1">
                            {{ $dog->formattedCode() }} · {{ $dog->breed }} · {{ $dog->gender ?? 'Male' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 text-xs">
                        <div class="p-3 rounded-2xl bg-stone-50 border border-stone-100">
                            <span class="text-[10px] font-bold uppercase text-zinc-400 block">Age</span>
                            <span class="font-bold text-zinc-800">{{ $dog->age }}</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-stone-50 border border-stone-100">
                            <span class="text-[10px] font-bold uppercase text-zinc-400 block">Location</span>
                            <span class="font-bold text-zinc-800">{{ $dog->city }}</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#fbf7f0] border border-stone-200 flex items-center justify-between">
                        <span class="text-xs font-bold text-zinc-600">Adoption fee</span>
                        <span class="text-lg font-black text-zinc-900">
                            {{ $fee > 0 ? '$'.number_format($fee) : 'Free' }}
                        </span>
                    </div>

                    <p class="text-[11px] text-zinc-500 leading-relaxed">
                        Payment only becomes available after your adoption application is approved by the dog provider.
                    </p>
                </div>
            </aside>

            <!-- Right Column: Multi-Step Wizard Form -->
            <div class="lg:col-span-8">
                @php
                    $rawSavedPhone = trim((string) old('phone', $user->phone ?? ''));
                    $selectedCode = old('phone_country_code', '+237');
                    $localPhoneValue = $rawSavedPhone;
                    if (preg_match('/^(\+\d{1,4})\s*(.*)$/', $rawSavedPhone, $phoneMatches)) {
                        $selectedCode = old('phone_country_code', $phoneMatches[1]);
                        $localPhoneValue = $phoneMatches[2];
                    }
                    $phoneCodes = [
                        '+237' => '🇨🇲 Cameroon (+237)',
                        '+234' => '🇳🇬 Nigeria (+234)',
                        '+254' => '🇰🇪 Kenya (+254)',
                        '+233' => '🇬🇭 Ghana (+233)',
                        '+27' => '🇿🇦 South Africa (+27)',
                        '+225' => '🇨🇮 Côte d\'Ivoire (+225)',
                        '+221' => '🇸🇳 Senegal (+221)',
                        '+228' => '🇹🇬 Togo (+228)',
                        '+229' => '🇧🇯 Benin (+229)',
                        '+241' => '🇬🇦 Gabon (+241)',
                        '+242' => '🇨🇬 Congo (+242)',
                        '+243' => '🇨🇩 DR Congo (+243)',
                        '+235' => '🇹🇩 Chad (+235)',
                        '+236' => '🇨🇫 CAR (+236)',
                        '+226' => '🇧🇫 Burkina Faso (+226)',
                        '+223' => '🇲🇱 Mali (+223)',
                        '+227' => '🇳🇪 Niger (+227)',
                        '+224' => '🇬🇳 Guinea (+224)',
                        '+251' => '🇪🇹 Ethiopia (+251)',
                        '+255' => '🇹🇿 Tanzania (+255)',
                        '+256' => '🇺🇬 Uganda (+256)',
                        '+250' => '🇷🇼 Rwanda (+250)',
                        '+20' => '🇪🇬 Egypt (+20)',
                        '+212' => '🇲🇦 Morocco (+212)',
                        '+213' => '🇩🇿 Algeria (+213)',
                        '+216' => '🇹🇳 Tunisia (+216)',
                        '+1' => '🇺🇸 USA / Canada (+1)',
                        '+44' => '🇬🇧 United Kingdom (+44)',
                        '+33' => '🇫🇷 France (+33)',
                        '+49' => '🇩🇪 Germany (+49)',
                        '+32' => '🇧🇪 Belgium (+32)',
                        '+41' => '🇨🇭 Switzerland (+41)',
                        '+34' => '🇪🇸 Spain (+34)',
                        '+39' => '🇮🇹 Italy (+39)',
                        '+91' => '🇮🇳 India (+91)',
                        '+971' => '🇦🇪 UAE (+971)',
                    ];
                @endphp
                <form id="adoption-wizard-form" method="POST" action="{{ route('adopt.submit') }}" novalidate class="scroll-mt-20 bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8 space-y-6">
                    @csrf
                    <input type="hidden" name="dog_id" value="{{ $dog->id }}">

                    <div id="wizard-error-banner" class="hidden p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs font-bold text-red-700"></div>

                    <!-- STEP 1: PERSONAL INFORMATION -->
                    <section data-wizard-step="1" class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <span class="text-xs font-black uppercase tracking-wider text-[#b4533c]">Step 1 · About You</span>
                            <h2 class="text-xl sm:text-2xl font-black text-zinc-900 mt-1">Personal &amp; Residential Information</h2>
                            <p class="text-xs text-zinc-500 mt-1">Tell us how to reach you and where {{ $dog->name }} will be living.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="app-full-name" class="block text-xs font-bold text-zinc-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="full_name" id="app-full-name" required value="{{ old('full_name', $user->name) }}" placeholder="Your full name"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div>
                                <label for="app-email" class="block text-xs font-bold text-zinc-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" id="app-email" required value="{{ old('email', $user->email) }}" placeholder="you@example.com"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="app-phone" class="block text-xs font-bold text-zinc-700 mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                                <div class="flex flex-col sm:flex-row gap-2.5">
                                    <select name="phone_country_code" id="app-phone-code" aria-label="Country code"
                                            class="w-full sm:w-52 shrink-0 text-xs font-bold px-3 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                        @foreach ($phoneCodes as $code => $codeLabel)
                                            <option value="{{ $code }}" {{ $selectedCode === $code ? 'selected' : '' }}>{{ $codeLabel }}</option>
                                        @endforeach
                                    </select>
                                    <input type="tel" name="phone" id="app-phone" required value="{{ $localPhoneValue }}" placeholder="6XX XXX XXX"
                                           class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                </div>
                            </div>

                            <div>
                                <label for="app-age" class="block text-xs font-bold text-zinc-700 mb-1.5">Age (Years) <span class="text-red-500">*</span></label>
                                <input type="number" name="age" id="app-age" required min="18" max="100" value="{{ old('age') }}" placeholder="e.g. 28"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div>
                                <label for="app-country" class="block text-xs font-bold text-zinc-700 mb-1.5">Country <span class="text-red-500">*</span></label>
                                <input type="text" name="country" id="app-country" required value="{{ old('country', 'Cameroon') }}" placeholder="Select or enter country"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div>
                                <label for="app-city" class="block text-xs font-bold text-zinc-700 mb-1.5">City <span class="text-red-500">*</span></label>
                                <input type="text" name="city" id="app-city" required value="{{ old('city', $user->city) }}" placeholder="Enter your city"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="app-address" class="block text-xs font-bold text-zinc-700 mb-1.5">Full Residential Address <span class="text-red-500">*</span></label>
                                <input type="text" name="address" id="app-address" required value="{{ old('address') }}" placeholder="Street, neighbourhood, landmark..."
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div class="sm:col-span-2">
                                <span class="block text-xs font-bold text-zinc-700 mb-2">Type of Accommodation <span class="text-red-500">*</span></span>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    @foreach (['Independent house', 'Apartment', 'Shared accommodation', 'Other'] as $idx => $homeType)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="accommodation_type" value="{{ $homeType }}" {{ old('accommodation_type', 'Independent house') === $homeType ? 'checked' : '' }} class="peer sr-only">
                                            <span class="block text-center text-xs font-bold py-2.5 px-3 rounded-xl border border-stone-200 bg-stone-50/60 text-zinc-700 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">
                                                {{ $homeType }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label for="app-emergency-name" class="block text-xs font-bold text-zinc-700 mb-1.5">Emergency Contact Name <span class="text-red-500">*</span></label>
                                <input type="text" name="emergency_contact_name" id="app-emergency-name" required value="{{ old('emergency_contact_name') }}" placeholder="e.g. Marie Nguemo"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div>
                                <label for="app-emergency-phone" class="block text-xs font-bold text-zinc-700 mb-1.5">Emergency Contact Phone <span class="text-red-500">*</span></label>
                                <div class="flex gap-2">
                                    <select name="emergency_country_code" id="app-emergency-code" aria-label="Emergency country code"
                                            class="w-40 shrink-0 text-xs font-bold px-2.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                        @foreach ($phoneCodes as $code => $codeLabel)
                                            <option value="{{ $code }}" {{ old('emergency_country_code', '+237') === $code ? 'selected' : '' }}>{{ $codeLabel }}</option>
                                        @endforeach
                                    </select>
                                    <input type="tel" name="emergency_contact_phone" id="app-emergency-phone" required value="{{ old('emergency_contact_phone') }}" placeholder="677 000 111"
                                           class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-stone-100">
                            <button type="button" onclick="nextWizardStep(1)" class="px-7 py-3 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                                Continue to Pet Experience &rarr;
                            </button>
                        </div>
                    </section>

                    <!-- STEP 2: PET EXPERIENCE -->
                    <section data-wizard-step="2" class="hidden space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <span class="text-xs font-black uppercase tracking-wider text-[#b4533c]">Step 2 · Experience</span>
                            <h2 class="text-xl sm:text-2xl font-black text-zinc-900 mt-1">Pet Ownership &amp; Daily Care</h2>
                            <p class="text-xs text-zinc-500 mt-1">Help us understand your familiarity with dogs and daily caregiving arrangements.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-4 rounded-2xl bg-stone-50/70 border border-stone-200/80">
                                <span class="block text-xs font-bold text-zinc-700 mb-2">Have you owned a dog before? <span class="text-red-500">*</span></span>
                                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="previous_dog_experience" value="1" {{ old('previous_dog_experience', '1') == '1' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="previous_dog_experience" value="0" {{ old('previous_dog_experience') === '0' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                                    </label>
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-stone-50/70 border border-stone-200/80">
                                <span class="block text-xs font-bold text-zinc-700 mb-2">Do you currently have other pets? <span class="text-red-500">*</span></span>
                                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="has_other_pets" value="1" {{ old('has_other_pets') == '1' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="has_other_pets" value="0" {{ old('has_other_pets', '0') === '0' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label for="app-care-resp" class="block text-xs font-bold text-zinc-700 mb-1.5">Who will be responsible for caring for the dog? <span class="text-red-500">*</span></label>
                                <input type="text" name="care_responsibility" id="app-care-resp" required value="{{ old('care_responsibility') }}" placeholder="e.g. Myself and my spouse"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div>
                                <label for="app-travel-care" class="block text-xs font-bold text-zinc-700 mb-1.5">Who will look after the dog when you travel? <span class="text-red-500">*</span></label>
                                <input type="text" name="travel_care_plan" id="app-travel-care" required value="{{ old('travel_care_plan') }}" placeholder="e.g. Trusted family member / boarding"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-stone-100">
                            <button type="button" onclick="goToWizardStep(1)" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-stone-100 hover:bg-stone-200 text-zinc-700 transition">
                                &larr; Back
                            </button>
                            <button type="button" onclick="nextWizardStep(2)" class="px-7 py-3 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                                Continue to Home &amp; Commitment &rarr;
                            </button>
                        </div>
                    </section>

                    <!-- STEP 3: YOUR HOME AND COMMITMENT -->
                    <section data-wizard-step="3" class="hidden space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <span class="text-xs font-black uppercase tracking-wider text-[#b4533c]">Step 3 · Home &amp; Commitment</span>
                            <h2 class="text-xl sm:text-2xl font-black text-zinc-900 mt-1">Living Environment &amp; Readiness</h2>
                            <p class="text-xs text-zinc-500 mt-1">Let us know about your household, outdoor space, time available, and veterinary readiness.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-4 rounded-2xl bg-stone-50/70 border border-stone-200/80">
                                <span class="block text-xs font-bold text-zinc-700 mb-2">Do you have a secure outdoor space? <span class="text-red-500">*</span></span>
                                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="has_outdoor_space" value="1" {{ old('has_outdoor_space', '1') == '1' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="has_outdoor_space" value="0" {{ old('has_outdoor_space') === '0' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                                    </label>
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-stone-50/70 border border-stone-200/80">
                                <span class="block text-xs font-bold text-zinc-700 mb-2">Does everyone at home agree to having a dog? <span class="text-red-500">*</span></span>
                                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="household_agrees" value="1" {{ old('household_agrees', '1') == '1' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="household_agrees" value="0" {{ old('household_agrees') === '0' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label for="app-household-members" class="block text-xs font-bold text-zinc-700 mb-1.5">How many people live in your home? <span class="text-red-500">*</span></label>
                                <input type="text" name="household_members" id="app-household-members" required value="{{ old('household_members') }}" placeholder="e.g. 3 adults, 1 child"
                                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <div>
                                <label for="app-landlord" class="block text-xs font-bold text-zinc-700 mb-1.5">If renting, do you have landlord permission? <span class="text-red-500">*</span></label>
                                <select name="landlord_permission" id="app-landlord" required class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                    <option value="Own my home" {{ old('landlord_permission') === 'Own my home' ? 'selected' : '' }}>I own my home</option>
                                    <option value="Yes" {{ old('landlord_permission') === 'Yes' ? 'selected' : '' }}>Yes, landlord gave written permission</option>
                                    <option value="No" {{ old('landlord_permission') === 'No' ? 'selected' : '' }}>No / Not yet</option>
                                </select>
                            </div>

                            <div>
                                <label for="app-alone-hours" class="block text-xs font-bold text-zinc-700 mb-1.5">How many hours will the dog be alone each day? <span class="text-red-500">*</span></label>
                                <select name="dog_alone_hours" id="app-alone-hours" required class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                    <option value="">Select hours</option>
                                    <option value="Less than 2 hours" {{ old('dog_alone_hours') === 'Less than 2 hours' ? 'selected' : '' }}>Less than 2 hours</option>
                                    <option value="2–4 hours" {{ old('dog_alone_hours') === '2–4 hours' ? 'selected' : '' }}>2–4 hours</option>
                                    <option value="4–6 hours" {{ old('dog_alone_hours') === '4–6 hours' ? 'selected' : '' }}>4–6 hours</option>
                                    <option value="6–8 hours" {{ old('dog_alone_hours') === '6–8 hours' ? 'selected' : '' }}>6–8 hours</option>
                                    <option value="More than 8 hours" {{ old('dog_alone_hours') === 'More than 8 hours' ? 'selected' : '' }}>More than 8 hours</option>
                                </select>
                            </div>

                            <div class="p-4 rounded-2xl bg-stone-50/70 border border-stone-200/80">
                                <span class="block text-xs font-bold text-zinc-700 mb-2">Can you afford food, grooming &amp; veterinary expenses? <span class="text-red-500">*</span></span>
                                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="financial_readiness" value="1" {{ old('financial_readiness', '1') == '1' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-[#b4533c] peer-checked:text-white peer-checked:border-[#b4533c] transition">Yes</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="financial_readiness" value="0" {{ old('financial_readiness') === '0' ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block text-center py-2 rounded-xl border border-stone-200 bg-white text-zinc-600 peer-checked:bg-zinc-700 peer-checked:text-white peer-checked:border-zinc-700 transition">No</span>
                                    </label>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="app-reason" class="block text-xs font-bold text-zinc-700 mb-1.5">Why do you want to adopt {{ $dog->name }}? <span class="text-red-500">*</span></label>
                                <textarea name="adoption_reason" id="app-reason" rows="3" required placeholder="Tell us about your motivation, daily walk routine, and plans for veterinary care..."
                                          class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">{{ old('adoption_reason') }}</textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="app-comments" class="block text-xs font-bold text-zinc-700 mb-1.5">Additional Comments (Optional)</label>
                                <textarea name="additional_comments" id="app-comments" rows="2" placeholder="Anything else you'd like the shelter team to know..."
                                          class="w-full text-sm px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">{{ old('additional_comments') }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-stone-100">
                            <button type="button" onclick="goToWizardStep(2)" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-stone-100 hover:bg-stone-200 text-zinc-700 transition">
                                &larr; Back
                            </button>
                            <button type="button" onclick="nextWizardStep(3)" class="px-7 py-3 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                                Review &amp; Confirm &rarr;
                            </button>
                        </div>
                    </section>

                    <!-- STEP 4: REVIEW & SUBMIT -->
                    <section data-wizard-step="4" class="hidden space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <span class="text-xs font-black uppercase tracking-wider text-[#b4533c]">Step 4 · Review &amp; Agreement</span>
                            <h2 class="text-xl sm:text-2xl font-black text-zinc-900 mt-1">Review Your Application</h2>
                            <p class="text-xs text-zinc-500 mt-1">Double-check your answers and accept the adoption responsibility agreement.</p>
                        </div>

                        <!-- Live Summary Box -->
                        <div id="wizard-review-summary" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs"></div>

                        <!-- Adoption Agreement -->
                        <div class="rounded-2xl bg-[#fbf7f0] border border-stone-200 p-5 space-y-3">
                            <h3 class="text-sm font-black text-zinc-900">Adoption Agreement</h3>
                            <p class="text-xs text-zinc-500">Please confirm that you understand your responsibilities as a dog owner.</p>

                            <label class="flex items-start gap-2.5 text-xs text-zinc-800 cursor-pointer">
                                <input type="checkbox" id="agree-care" required class="mt-0.5 rounded text-zinc-900 focus:ring-[#b4533c]">
                                <span>I agree to provide proper food, shelter and veterinary care.</span>
                            </label>

                            <label class="flex items-start gap-2.5 text-xs text-zinc-800 cursor-pointer">
                                <input type="checkbox" id="agree-longterm" required class="mt-0.5 rounded text-zinc-900 focus:ring-[#b4533c]">
                                <span>I understand that adopting a dog is a long-term responsibility.</span>
                            </label>

                            <label class="flex items-start gap-2.5 text-xs text-zinc-800 cursor-pointer">
                                <input type="checkbox" name="agreement_accepted" id="agree-accurate" value="1" required class="mt-0.5 rounded text-zinc-900 focus:ring-[#b4533c]">
                                <span>I confirm that the information provided is accurate.</span>
                            </label>
                        </div>

                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200 text-[11px] text-zinc-500">
                            Submitting this form does not automatically guarantee adoption or charge your account. Payment only unlocks after approval.
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-stone-100">
                            <button type="button" onclick="goToWizardStep(3)" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-stone-100 hover:bg-stone-200 text-zinc-700 transition">
                                &larr; Back
                            </button>
                            <button type="submit" class="px-8 py-3.5 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-md transition">
                                Submit Adoption Application
                            </button>
                        </div>
                    </section>
                </form>
            </div>
        </div>
    </main>

    <script>
        let currentWizardStep = 1;

        function showWizardError(message) {
            const box = document.getElementById('wizard-error-banner');
            if (!message) {
                box.classList.add('hidden');
                box.textContent = '';
                return;
            }
            box.textContent = message;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function validateStepFields(step) {
            const section = document.querySelector(`[data-wizard-step="${step}"]`);
            if (!section) return true;

            // Clear previous highlights
            section.querySelectorAll('.border-red-400').forEach(el => {
                el.classList.remove('border-red-400', 'ring-2', 'ring-red-200');
            });

            const requiredInputs = section.querySelectorAll('input[required], select[required], textarea[required]');
            for (const field of requiredInputs) {
                if (field.type === 'checkbox') {
                    if (!field.checked) {
                        field.focus();
                        showWizardError('Please accept all adoption agreement checkboxes before submitting.');
                        return false;
                    }
                    continue;
                }

                const val = String(field.value || '').trim();
                if (!val) {
                    field.classList.add('border-red-400', 'ring-2', 'ring-red-200');
                    field.focus();
                    const labelEl = field.closest('div')?.querySelector('label');
                    const labelText = labelEl ? labelEl.textContent.replace('*', '').trim() : 'required field';
                    showWizardError(`Please fill in: ${labelText}.`);
                    return false;
                }

                if (field.type === 'number') {
                    const num = Number(val);
                    const min = field.min ? Number(field.min) : null;
                    const max = field.max ? Number(field.max) : null;
                    if (Number.isNaN(num) || (min !== null && num < min) || (max !== null && num > max)) {
                        field.classList.add('border-red-400', 'ring-2', 'ring-red-200');
                        field.focus();
                        showWizardError(`Please enter a valid age (${min ?? 18}–${max ?? 100}).`);
                        return false;
                    }
                }

                if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    field.classList.add('border-red-400', 'ring-2', 'ring-red-200');
                    field.focus();
                    showWizardError('Please enter a valid email address.');
                    return false;
                }
            }

            showWizardError(null);
            return true;
        }

        function buildReviewSummary() {
            const form = document.getElementById('adoption-wizard-form');
            const data = new FormData(form);
            const yesNo = val => (val === '1' ? 'Yes' : 'No');
            const fullPhone = `${data.get('phone_country_code') || ''} ${data.get('phone') || ''}`.trim();

            const blocks = [
                {
                    title: 'Personal & Home',
                    step: 1,
                    rows: [
                        ['Full Name', data.get('full_name')],
                        ['Email', data.get('email')],
                        ['Phone', fullPhone],
                        ['Age', data.get('age') ? `${data.get('age')} years` : '—'],
                        ['Location', `${data.get('address') || ''}, ${data.get('city') || ''}, ${data.get('country') || ''}`],
                        ['Home Type', data.get('accommodation_type')],
                        ['Emergency Contact', `${data.get('emergency_contact_name') || ''} (${data.get('emergency_country_code') || ''} ${data.get('emergency_contact_phone') || ''})`.trim()],
                    ]
                },
                {
                    title: 'Experience & Commitment',
                    step: 2,
                    rows: [
                        ['Owned Dog Before', yesNo(data.get('previous_dog_experience'))],
                        ['Other Pets', yesNo(data.get('has_other_pets'))],
                        ['Primary Caregiver', data.get('care_responsibility')],
                        ['Travel Care Plan', data.get('travel_care_plan')],
                        ['Secure Outdoor Space', yesNo(data.get('has_outdoor_space'))],
                        ['Household Agrees', yesNo(data.get('household_agrees'))],
                        ['Household Members', data.get('household_members')],
                        ['Landlord Permission', data.get('landlord_permission')],
                        ['Hours Alone Daily', data.get('dog_alone_hours')],
                        ['Financial Readiness', yesNo(data.get('financial_readiness'))],
                    ]
                }
            ];

            const container = document.getElementById('wizard-review-summary');
            container.innerHTML = blocks.map(block => `
                <div class="rounded-2xl border border-stone-200 bg-stone-50/60 p-4 space-y-2.5">
                    <div class="flex items-center justify-between border-b border-stone-200 pb-2">
                        <h4 class="font-black text-zinc-900">${block.title}</h4>
                        <button type="button" onclick="goToWizardStep(${block.step})" class="text-[11px] font-bold text-[#b4533c] hover:underline">Edit</button>
                    </div>
                    <dl class="space-y-1.5">
                        ${block.rows.map(([k, v]) => `
                            <div class="flex justify-between gap-2">
                                <dt class="text-zinc-500">${k}:</dt>
                                <dd class="font-bold text-zinc-900 text-right">${String(v || '—')}</dd>
                            </div>
                        `).join('')}
                    </dl>
                </div>
            `).join('') + `
                <div class="sm:col-span-2 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <h4 class="font-black text-zinc-900">Reason for Adopting {{ addslashes($dog->name) }}</h4>
                        <button type="button" onclick="goToWizardStep(3)" class="text-[11px] font-bold text-[#b4533c] hover:underline">Edit</button>
                    </div>
                    <p class="text-zinc-700 leading-relaxed">${String(data.get('adoption_reason') || '—')}</p>
                </div>
            `;
        }

        function goToWizardStep(step) {
            if (step > currentWizardStep) {
                for (let s = currentWizardStep; s < step; s++) {
                    if (!validateStepFields(s)) {
                        return;
                    }
                }
            }

            currentWizardStep = step;
            showWizardError(null);

            document.querySelectorAll('[data-wizard-step]').forEach(sec => {
                sec.classList.toggle('hidden', Number(sec.dataset.wizardStep) !== step);
            });

            document.querySelectorAll('.step-tab-btn').forEach(btn => {
                const s = Number(btn.dataset.stepTab);
                if (s === step) {
                    btn.className = 'step-tab-btn px-3 py-2 rounded-xl text-left bg-[#b4533c] text-white transition';
                } else if (s < step) {
                    btn.className = 'step-tab-btn px-3 py-2 rounded-xl text-left bg-[#f3ddd1]/70 text-zinc-900 transition';
                } else {
                    btn.className = 'step-tab-btn px-3 py-2 rounded-xl text-left bg-stone-100 text-zinc-500 transition';
                }
            });

            const pct = step * 25;
            document.getElementById('wizard-progress-bar').style.width = pct + '%';
            document.getElementById('step-counter-label').textContent = `Step ${step} of 4`;
            document.getElementById('step-percent-label').textContent = `${pct}%`;

            if (step === 4) {
                buildReviewSummary();
            }

            const formEl = document.getElementById('adoption-wizard-form');
            if (formEl) {
                formEl.scrollIntoView({ behavior: 'instant', block: 'start' });
            } else {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }
        }

        function nextWizardStep(fromStep) {
            if (validateStepFields(fromStep)) {
                goToWizardStep(fromStep + 1);
            }
        }

        document.getElementById('adoption-wizard-form').addEventListener('submit', function(e) {
            for (let s = 1; s <= 4; s++) {
                if (!validateStepFields(s)) {
                    e.preventDefault();
                    if (s !== currentWizardStep) {
                        currentWizardStep = s;
                        document.querySelectorAll('[data-wizard-step]').forEach(sec => {
                            sec.classList.toggle('hidden', Number(sec.dataset.wizardStep) !== s);
                        });
                    }
                    return;
                }
            }
        });
    </script>
    @include('partials.site-translator')
</body>
</html>
