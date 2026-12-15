<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Dog Provider Registration - Goldendoodle Rehoming</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#fbf7f0] text-zinc-900 font-sans antialiased selection:bg-[#b4533c] selection:text-white flex flex-col justify-center py-6 sm:py-10">

    <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8">

        <!-- TOP NAVIGATION -->
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold text-zinc-900 bg-white border border-stone-300 shadow-sm hover:bg-[#b4533c] hover:text-white hover:border-[#b4533c] transition-all">
                <span>&larr;</span> Return to Home Page
            </a>
        </div>

        <!-- MAIN SPLIT CARD -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-stone-300/60 border border-stone-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[640px]">

            <!-- LEFT COLUMN: Dog Image -->
            <div class="lg:col-span-5 relative hidden lg:block bg-stone-100 overflow-hidden">
                <img src="/images/auth-dog-side.jpg?v=2"
                     alt="Adorable Goldendoodle puppy"
                     class="w-full h-full object-cover object-center scale-105 hover:scale-100 transition-transform duration-700">

                <div class="absolute inset-0 bg-gradient-to-t from-[#b4533c]/85 via-black/10 to-transparent flex flex-col justify-end p-8 text-white">
                    <span class="text-xs uppercase font-extrabold tracking-wider text-white bg-white/15 backdrop-blur-md px-3 py-1 rounded-full w-max mb-3">
                        One-Time Private Invitation
                    </span>
                    <h3 class="text-2xl font-black leading-snug">
                        Dog Provider &amp; Shelter Onboarding
                    </h3>
                    <p class="text-xs text-stone-200 mt-2 leading-relaxed">
                        Create your verified dog provider account to list companions and review adoption applications.
                    </p>
                </div>
            </div>

            <!-- RIGHT COLUMN: Provider Registration Form -->
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center">

                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#b4533c] to-[#cf6f57] text-white flex items-center justify-center text-sm font-bold shadow-sm">
                        🏡
                    </div>
                    <span class="text-sm font-black text-zinc-900">Goldendoodle &middot; Provider Portal</span>
                </div>

                <div class="mb-6">
                    <h1 class="text-3xl sm:text-4xl font-black text-zinc-900 tracking-tight">Create Provider Account</h1>
                    <p class="mt-2 text-sm text-zinc-600">
                        Register your shelter or rehoming provider profile to manage dog listings and adoption requests.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('provider.register.store', ['token' => $token]) }}" autocomplete="off" class="space-y-4">
                    @csrf

                    <!-- Provider / Shelter Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Provider / Shelter Name</label>
                        <input id="name" name="name" type="text" required autocomplete="off"
                               value="{{ old('name') }}" data-has-old="{{ old('name') ? '1' : '0' }}"
                               @if (! old('name')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                               placeholder="Tara Karki Doodles Rescue"
                               class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Email Address</label>
                        <input id="email" name="email" type="email" required autocomplete="off"
                               value="{{ old('email') }}" data-has-old="{{ old('email') ? '1' : '0' }}"
                               @if (! old('email')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                               placeholder="provider@example.com"
                               class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                    </div>

                    <!-- Phone Number with Country Code -->
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">
                            Phone Number <span class="text-red-500 font-bold">*</span>
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <div class="relative w-full sm:w-44 shrink-0">
                                <select id="country_code" name="country_code" required
                                        class="w-full text-xs font-semibold px-3 py-3 rounded-2xl border border-stone-300 bg-[#faf8f5]/60 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                    <optgroup label="African Countries">
                                        <option value="+237" {{ old('country_code', '+237') === '+237' ? 'selected' : '' }}>🇨🇲 Cameroon (+237)</option>
                                        <option value="+234" {{ old('country_code') === '+234' ? 'selected' : '' }}>🇳🇬 Nigeria (+234)</option>
                                        <option value="+27" {{ old('country_code') === '+27' ? 'selected' : '' }}>🇿🇦 South Africa (+27)</option>
                                        <option value="+254" {{ old('country_code') === '+254' ? 'selected' : '' }}>🇰🇪 Kenya (+254)</option>
                                        <option value="+233" {{ old('country_code') === '+233' ? 'selected' : '' }}>🇬🇭 Ghana (+233)</option>
                                        <option value="+20" {{ old('country_code') === '+20' ? 'selected' : '' }}>🇪🇬 Egypt (+20)</option>
                                        <option value="+212" {{ old('country_code') === '+212' ? 'selected' : '' }}>🇲🇦 Morocco (+212)</option>
                                        <option value="+251" {{ old('country_code') === '+251' ? 'selected' : '' }}>🇪🇹 Ethiopia (+251)</option>
                                        <option value="+255" {{ old('country_code') === '+255' ? 'selected' : '' }}>🇹🇿 Tanzania (+255)</option>
                                        <option value="+256" {{ old('country_code') === '+256' ? 'selected' : '' }}>🇺🇬 Uganda (+256)</option>
                                        <option value="+250" {{ old('country_code') === '+250' ? 'selected' : '' }}>🇷🇼 Rwanda (+250)</option>
                                        <option value="+221" {{ old('country_code') === '+221' ? 'selected' : '' }}>🇸🇳 Senegal (+221)</option>
                                        <option value="+225" {{ old('country_code') === '+225' ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire (+225)</option>
                                    </optgroup>
                                    <optgroup label="Other Countries">
                                        <option value="+1" {{ old('country_code') === '+1' ? 'selected' : '' }}>🇺🇸 United States (+1)</option>
                                        <option value="+1" {{ old('country_code') === '+1' ? 'selected' : '' }}>🇨🇦 Canada (+1)</option>
                                        <option value="+44" {{ old('country_code') === '+44' ? 'selected' : '' }}>🇬🇧 United Kingdom (+44)</option>
                                        <option value="+33" {{ old('country_code') === '+33' ? 'selected' : '' }}>🇫🇷 France (+33)</option>
                                        <option value="+49" {{ old('country_code') === '+49' ? 'selected' : '' }}>🇩🇪 Germany (+49)</option>
                                        <option value="+34" {{ old('country_code') === '+34' ? 'selected' : '' }}>🇪🇸 Spain (+34)</option>
                                        <option value="+61" {{ old('country_code') === '+61' ? 'selected' : '' }}>🇦🇺 Australia (+61)</option>
                                        <option value="+91" {{ old('country_code') === '+91' ? 'selected' : '' }}>🇮🇳 India (+91)</option>
                                    </optgroup>
                                </select>
                            </div>

                            <input id="phone" name="phone" type="tel" required autocomplete="off"
                                   value="{{ old('phone') }}" data-has-old="{{ old('phone') ? '1' : '0' }}"
                                   @if (! old('phone')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                                   placeholder="510 775 2317"
                                   class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                        </div>
                    </div>

                    <!-- City / Location (Optional) -->
                    <div>
                        <label for="city" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">City / Location</label>
                        <input id="city" name="city" type="text" autocomplete="off"
                               value="{{ old('city') }}" data-has-old="{{ old('city') ? '1' : '0' }}"
                               @if (! old('city')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                               placeholder="Oakland, CA"
                               class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                    </div>

                    <!-- Password & Confirmation -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" required autocomplete="one-time-code"
                                       data-lpignore="true" data-1p-ignore="true" data-form-type="other"
                                       value="" data-has-old="0" readonly
                                       onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')"
                                       placeholder="••••••••"
                                       class="w-full text-sm pl-4 pr-11 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                                @include('partials.password-toggle', ['inputId' => 'password'])
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Confirm</label>
                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="one-time-code"
                                       data-lpignore="true" data-1p-ignore="true" data-form-type="other"
                                       value="" data-has-old="0" readonly
                                       onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')"
                                       placeholder="••••••••"
                                       class="w-full text-sm pl-4 pr-11 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                                @include('partials.password-toggle', ['inputId' => 'password_confirmation'])
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3">
                        <button type="submit"
                                class="w-full py-4 px-6 rounded-full shadow-md text-sm font-black text-white bg-[#b4533c] hover:bg-[#923f2b] active:bg-[#b4533c] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#b4533c] transition-all hover:-translate-y-0.5">
                            Create Provider Account
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center text-xs text-zinc-600">
                    Already have a provider account?
                    <a href="{{ route('login') }}" class="font-bold text-zinc-900 hover:text-[#b4533c] underline underline-offset-4 ml-1">
                        Log In here &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            function clearAutofilledAuthFields() {
                document.querySelectorAll('form input[data-has-old="0"]').forEach(function (input) {
                    if (document.activeElement !== input) {
                        input.value = '';
                    }
                });
            }
            window.addEventListener('DOMContentLoaded', clearAutofilledAuthFields);
            window.addEventListener('pageshow', clearAutofilledAuthFields);
            setTimeout(clearAutofilledAuthFields, 150);
        })();
    </script>
    @include('partials.site-translator')
</body>
</html>
