<!DOCTYPE html>
<html lang="en" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Goldendoodle</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#fbf7f0] text-zinc-900 font-sans antialiased">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-14 space-y-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#b4533c] hover:underline">
            &larr; Back to Goldendoodle
        </a>

        <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-10 space-y-5">
            <h1 class="text-2xl sm:text-3xl font-black text-zinc-900">{{ $title }}</h1>
            <p class="text-xs text-zinc-400 font-semibold">Last updated: {{ now()->format('F Y') }}</p>

            @if ($type === 'privacy')
                <div class="space-y-4 text-sm text-zinc-700 leading-relaxed">
                    <p>Goldendoodle respects your privacy. When you create an account or sign in with Google, we only collect your name, email address, and optional contact details you provide to process dog adoption inquiries and communicate with verified dog providers.</p>
                    <p>We never sell your personal information to third parties. Adoption applications, payment proof screenshots, and messages are stored securely in our database solely to verify adoptions and protect the welfare of rehomed dogs.</p>
                    <p>If you would like to update or delete your account data, please contact our support team at <a href="mailto:tarakarkidoodlesrescueandrehom@gmail.com" class="font-bold text-[#b4533c] underline">tarakarkidoodlesrescueandrehom@gmail.com</a>.</p>
                </div>
            @else
                <div class="space-y-4 text-sm text-zinc-700 leading-relaxed">
                    <p>By creating an account or using Goldendoodle, you agree to provide accurate contact and household information when submitting dog adoption applications and to treat all dogs and rehoming providers ethically and respectfully.</p>
                    <p>Dog providers are responsible for ensuring all dog listings, health details, and adoption terms are truthful. Administrators reserve the right to remove accounts or listings that violate platform safety standards.</p>
                    <p>For questions about these terms, contact <a href="mailto:tarakarkidoodlesrescueandrehom@gmail.com" class="font-bold text-[#b4533c] underline">tarakarkidoodlesrescueandrehom@gmail.com</a>.</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
