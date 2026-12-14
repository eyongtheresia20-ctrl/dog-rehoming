<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account - Goldendoodle Rehoming</title>
    <meta name="description" content="Register as an Adopter Client on Goldendoodle Rehoming.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#fbf7f0] text-zinc-900 font-sans antialiased selection:bg-[#b4533c] selection:text-white flex flex-col justify-center py-6 sm:py-10">

    <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- TOP NAVIGATION: Return to Home (Clean top bar) -->
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold text-zinc-900 bg-white border border-stone-300 shadow-sm hover:bg-[#b4533c] hover:text-white hover:border-[#b4533c] transition-all">
                <span>&larr;</span> Return to Home Page
            </a>
        </div>

        <!-- MAIN SPLIT CARD (Left: Real Dog Image | Right: Spacious Form - Inspired by Image 3) -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-stone-300/60 border border-stone-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[640px]">
            
            <!-- LEFT COLUMN: Beautiful Dog Image (Goldendoodle Puppy) -->
            <div class="lg:col-span-5 relative hidden lg:block bg-stone-100 overflow-hidden">
                <img src="/images/auth-dog-side.jpg?v=2" 
                     alt="Adorable Goldendoodle puppy" 
                     class="w-full h-full object-cover object-center scale-105 hover:scale-100 transition-transform duration-700">
                
                <div class="absolute inset-0 bg-gradient-to-t from-[#b4533c]/85 via-black/10 to-transparent flex flex-col justify-end p-8 text-white">
                    <span class="text-xs uppercase font-extrabold tracking-wider text-[#b4533c] bg-white/10 backdrop-blur-md px-3 py-1 rounded-full w-max mb-3">
                        Forever Companions
                    </span>
                    <h3 class="text-2xl font-black leading-snug">
                        "The love of a dog is a pure blessing."
                    </h3>
                    <p class="text-xs text-stone-200 mt-2 leading-relaxed">
                        Join thousands of verified adopters giving wonderful dogs the loving homes they deserve.
                    </p>
                </div>
            </div>

            <!-- RIGHT COLUMN: Spacious, Clean Form -->
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center">
                
                <!-- Logo Down inside Form -->
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#b4533c] to-[#cf6f57] text-white flex items-center justify-center text-sm font-bold shadow-sm">
                        🐶
                    </div>
                    <span class="text-sm font-black text-zinc-900">Goldendoodle</span>
                </div>

                <!-- Header: Clean Title & Little Text as requested -->
                <div class="mb-6">
                    <h1 class="text-3xl sm:text-4xl font-black text-zinc-900 tracking-tight">Create Account</h1>
                    <p class="mt-2 text-sm text-zinc-600">
                        Join our dog-loving community to find or rehome dogs safely.
                    </p>
                </div>

                @if (request('intent') === 'adopt')
                    <div class="mb-5 p-4 rounded-2xl bg-stone-100 border border-stone-200 text-xs text-zinc-800 font-bold flex items-center gap-2.5 shadow-sm">
                        <span class="text-lg">🐾</span>
                        <div>
                            <div>Create your free account to adopt {{ request('dog_name', 'this dog') }}!</div>
                            <div class="text-[11px] font-normal text-zinc-700 mt-0.5">Your Adopter Client Dashboard will be activated immediately upon registration.</div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Registration Form -->
                <form method="POST" action="{{ route('register') }}" autocomplete="off" class="space-y-4">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Full Name</label>
                        <input id="name" name="name" type="text" required autocomplete="off"
                               value="{{ old('name') }}" data-has-old="{{ old('name') ? '1' : '0' }}"
                               @if (! old('name')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                               placeholder="Sarah Jenkins"
                               class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Email Address</label>
                        <input id="email" name="email" type="email" required autocomplete="off"
                               value="{{ old('email') }}" data-has-old="{{ old('email') ? '1' : '0' }}"
                               @if (! old('email')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                               placeholder="sarah@example.com"
                               class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                    </div>

                    <!-- Phone Number with Country Code & Flag (Extensive African & Global Countries) -->
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">
                            Phone Number <span class="text-red-500 font-bold">*</span>
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <!-- Country Code Dropdown -->
                            <div class="relative w-full sm:w-44 shrink-0">
                                <select id="country_code" name="country_code" required
                                        class="w-full text-xs font-semibold px-3 py-3 rounded-2xl border border-stone-300 bg-[#faf8f5]/60 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                    <optgroup label="African Countries">
                                        <option value="+234" {{ old('country_code', '+234') === '+234' ? 'selected' : '' }}>🇳🇬 Nigeria (+234)</option>
                                        <option value="+27" {{ old('country_code') === '+27' ? 'selected' : '' }}>🇿🇦 South Africa (+27)</option>
                                        <option value="+254" {{ old('country_code') === '+254' ? 'selected' : '' }}>🇰🇪 Kenya (+254)</option>
                                        <option value="+233" {{ old('country_code') === '+233' ? 'selected' : '' }}>🇬🇭 Ghana (+233)</option>
                                        <option value="+20" {{ old('country_code') === '+20' ? 'selected' : '' }}>🇪🇬 Egypt (+20)</option>
                                        <option value="+212" {{ old('country_code') === '+212' ? 'selected' : '' }}>🇲🇦 Morocco (+212)</option>
                                        <option value="+251" {{ old('country_code') === '+251' ? 'selected' : '' }}>🇪🇹 Ethiopia (+251)</option>
                                        <option value="+255" {{ old('country_code') === '+255' ? 'selected' : '' }}>🇹🇿 Tanzania (+255)</option>
                                        <option value="+256" {{ old('country_code') === '+256' ? 'selected' : '' }}>🇺🇬 Uganda (+256)</option>
                                        <option value="+250" {{ old('country_code') === '+250' ? 'selected' : '' }}>🇷🇼 Rwanda (+250)</option>
                                        <option value="+237" {{ old('country_code') === '+237' ? 'selected' : '' }}>🇨🇲 Cameroon (+237)</option>
                                        <option value="+221" {{ old('country_code') === '+221' ? 'selected' : '' }}>🇸🇳 Senegal (+221)</option>
                                        <option value="+225" {{ old('country_code') === '+225' ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire (+225)</option>
                                        <option value="+213" {{ old('country_code') === '+213' ? 'selected' : '' }}>🇩🇿 Algeria (+213)</option>
                                        <option value="+244" {{ old('country_code') === '+244' ? 'selected' : '' }}>🇦🇴 Angola (+244)</option>
                                        <option value="+263" {{ old('country_code') === '+263' ? 'selected' : '' }}>🇿🇼 Zimbabwe (+263)</option>
                                        <option value="+260" {{ old('country_code') === '+260' ? 'selected' : '' }}>🇿🇲 Zambia (+260)</option>
                                        <option value="+267" {{ old('country_code') === '+267' ? 'selected' : '' }}>🇧🇼 Botswana (+267)</option>
                                        <option value="+264" {{ old('country_code') === '+264' ? 'selected' : '' }}>🇳🇦 Namibia (+264)</option>
                                        <option value="+258" {{ old('country_code') === '+258' ? 'selected' : '' }}>🇲🇿 Mozambique (+258)</option>
                                        <option value="+243" {{ old('country_code') === '+243' ? 'selected' : '' }}>🇨🇩 DR Congo (+243)</option>
                                        <option value="+216" {{ old('country_code') === '+216' ? 'selected' : '' }}>🇹🇳 Tunisia (+216)</option>
                                        <option value="+265" {{ old('country_code') === '+265' ? 'selected' : '' }}>🇲🇼 Malawi (+265)</option>
                                        <option value="+223" {{ old('country_code') === '+223' ? 'selected' : '' }}>🇲🇱 Mali (+223)</option>
                                        <option value="+232" {{ old('country_code') === '+232' ? 'selected' : '' }}>🇸🇱 Sierra Leone (+232)</option>
                                        <option value="+231" {{ old('country_code') === '+231' ? 'selected' : '' }}>🇱🇷 Liberia (+231)</option>
                                        <option value="+220" {{ old('country_code') === '+220' ? 'selected' : '' }}>🇬🇲 Gambia (+220)</option>
                                        <option value="+229" {{ old('country_code') === '+229' ? 'selected' : '' }}>🇧🇯 Benin (+229)</option>
                                        <option value="+228" {{ old('country_code') === '+228' ? 'selected' : '' }}>🇹🇬 Togo (+228)</option>
                                        <option value="+224" {{ old('country_code') === '+224' ? 'selected' : '' }}>🇬🇳 Guinea (+224)</option>
                                        <option value="+230" {{ old('country_code') === '+230' ? 'selected' : '' }}>🇲🇺 Mauritius (+230)</option>
                                        <option value="+252" {{ old('country_code') === '+252' ? 'selected' : '' }}>🇸🇴 Somalia (+252)</option>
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
                            
                            <!-- Phone Input -->
                            <input id="phone" name="phone" type="tel" required autocomplete="off"
                                   value="{{ old('phone') }}" data-has-old="{{ old('phone') ? '1' : '0' }}"
                                   @if (! old('phone')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                                   placeholder="801 234 5678"
                                   class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                        </div>
                    </div>

                    <!-- Password & Confirmation (Spacious) -->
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
                            Create Account
                        </button>
                    </div>

                </form>

                <!-- Divider: Or Continue with -->
                <div class="relative flex items-center justify-center my-6">
                    <div class="border-t border-stone-200 w-full"></div>
                    <span class="bg-white px-3 text-[11px] font-bold text-zinc-400 uppercase tracking-wider shrink-0">Or continue with</span>
                    <div class="border-t border-stone-200 w-full"></div>
                </div>

                <!-- SOCIAL LOGIN BUTTONS DOWN HERE: Google & Facebook -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Google Button -->
                    <a href="{{ route('social.login', 'google') }}" 
                       class="flex items-center justify-center gap-2.5 px-4 py-3 rounded-full border border-stone-300 hover:border-stone-400 bg-white hover:bg-stone-50 text-xs font-bold text-zinc-800 transition-all shadow-sm">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.14-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                        </svg>
                        <span>Login with Google</span>
                    </a>

                    <!-- Facebook Button -->
                    <a href="{{ route('social.login', 'facebook') }}" 
                       class="flex items-center justify-center gap-2.5 px-4 py-3 rounded-full border border-stone-300 hover:border-stone-400 bg-white hover:bg-stone-50 text-xs font-bold text-zinc-800 transition-all shadow-sm">
                        <svg class="w-4 h-4 fill-[#1877F2] shrink-0" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span>Login with Facebook</span>
                    </a>
                </div>

                <!-- Footer link to Login -->
                <div class="mt-6 text-center text-xs text-zinc-600">
                    Already have an account? 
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
