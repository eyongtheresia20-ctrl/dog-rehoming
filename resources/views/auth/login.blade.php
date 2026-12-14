<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In - Goldendoodle Rehoming</title>
    <meta name="description" content="Log in to your Goldendoodle account as an Adopter, Dog Provider, or Administrator.">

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

        <!-- MAIN SPLIT CARD: Left Image, Right Clean Form -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-stone-300/60 border border-stone-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">
            
            <!-- LEFT COLUMN: High Quality Real Dog Image (Goldendoodle Puppy requested by user) -->
            <div class="lg:col-span-5 relative hidden lg:block bg-stone-100 overflow-hidden">
                <img src="/images/auth-dog-side.jpg?v=2" 
                     alt="Adorable Goldendoodle puppy" 
                     class="w-full h-full object-cover object-center scale-105 hover:scale-100 transition-transform duration-700">
                
                <div class="absolute inset-0 bg-gradient-to-t from-[#b4533c]/85 via-black/10 to-transparent flex flex-col justify-end p-8 text-white">
                    <span class="text-xs uppercase font-extrabold tracking-wider text-[#b4533c] bg-white/10 backdrop-blur-md px-3 py-1 rounded-full w-max mb-3">
                        Welcome Back
                    </span>
                    <h3 class="text-2xl font-black leading-snug">
                        "A dog is the only thing on earth that loves you more than he loves himself."
                    </h3>
                    <p class="text-xs text-stone-200 mt-2 leading-relaxed">
                        Log in to check your applications, manage listed dogs, or review rehoming messages.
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

                <!-- Clean Header -->
                <div class="mb-6">
                    <h1 class="text-3xl sm:text-4xl font-black text-zinc-900 tracking-tight">Login</h1>
                    <p class="mt-2 text-sm text-zinc-600">
                        Sign in to access your adoption applications and explore dogs.
                    </p>
                </div>

                @if (request('intent') === 'adopt')
                    <div class="mb-5 p-4 rounded-2xl bg-[#f3ddd1]/55 border border-[#b4533c]/20 text-xs text-zinc-900 font-bold flex items-center gap-2.5 shadow-sm">
                        <span class="text-lg">🐾</span>
                        <div>
                            <div>Sign in to adopt {{ request('dog_name', 'your new dog companion') }}!</div>
                            <div class="text-[11px] font-normal text-[#b4533c] mt-0.5">New here? Create a free account using the link below to submit your adoption request.</div>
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

                <!-- Form Fields -->
                <form method="POST" action="{{ route('login') }}" autocomplete="off" class="space-y-4">
                    @csrf
                    @if (request('dog_id'))
                        <input type="hidden" name="dog_id" value="{{ request('dog_id') }}">
                    @endif

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-900 mb-1.5">Email Address</label>
                        <input id="email" name="email" type="email" required autocomplete="off"
                               value="{{ old('email') }}" data-has-old="{{ old('email') ? '1' : '0' }}"
                               @if (! old('email')) readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" @endif
                               placeholder="you@example.com"
                               class="w-full text-sm px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-[#faf8f5]/60 transition-all cursor-text">
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-zinc-900">Password</label>
                        </div>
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

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox"
                                   class="h-4 w-4 text-zinc-900 focus:ring-[#b4533c] border-stone-300 rounded">
                            <label for="remember" class="ml-2 block text-xs text-zinc-700 font-semibold">Remember me</label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-4 px-6 rounded-full shadow-md text-sm font-black text-white bg-[#b4533c] hover:bg-[#923f2b] active:bg-[#b4533c] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#b4533c] transition-all hover:-translate-y-0.5">
                            Login
                        </button>
                    </div>

                </form>

                <!-- Divider: Or Continue with -->
                <div class="relative flex items-center justify-center my-6">
                    <div class="border-t border-stone-200 w-full"></div>
                    <span class="bg-white px-3 text-[11px] font-bold text-zinc-400 uppercase tracking-wider shrink-0">Or continue with</span>
                    <div class="border-t border-stone-200 w-full"></div>
                </div>

                <!-- SOCIAL LOGINS DOWN HERE (Google & Facebook) -->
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

                <!-- Footer link to Register -->
                <div class="mt-6 text-center text-xs text-zinc-600">
                    Don't have an account? 
                    <a href="{{ route('register', array_filter(['intent' => request('intent'), 'dog_name' => request('dog_name'), 'dog_id' => request('dog_id')])) }}" class="font-bold text-zinc-900 hover:text-[#b4533c] underline underline-offset-4 ml-1">
                        Create one here &rarr;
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
