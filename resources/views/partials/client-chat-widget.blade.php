<!-- FLOATING DIRECT CONTACT BUTTON: Gmail (Opens Gmail app on phone, Gmail web on laptop) -->
@php
    $supportEmail = (string) config('services.support.email', 'tarakarkidoodlesrescueandrehom@gmail.com');
    $authUserEmail = Auth::check() ? trim((string) Auth::user()->email) : '';
    $isGmailAddress = $authUserEmail !== '' && (bool) preg_match('/@(gmail|googlemail)\.com$/i', $authUserEmail);
    $gmailParams = ['view' => 'cm', 'to' => $supportEmail];
    if ($isGmailAddress) {
        $gmailParams = array_merge(['authuser' => $authUserEmail], $gmailParams);
    }
    $gmailComposeUrl = 'https://mail.google.com/mail/?'.http_build_query($gmailParams, '', '&', PHP_QUERY_RFC3986);
    $mailtoUrl = 'mailto:'.$supportEmail;
@endphp
<div id="client-chat-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-2.5">
    <!-- Floating Gmail Button (Opens native Gmail/Mail app on phone, Gmail Compose on laptop) -->
    <a id="floating-gmail-btn"
       href="{{ $gmailComposeUrl }}"
       data-mailto="{{ $mailtoUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       title="Send email to {{ $supportEmail }}"
       aria-label="Message us on Gmail"
       class="px-5 py-3 rounded-full bg-[#b4533c] hover:bg-[#923f2b] text-white font-black text-xs shadow-xl border border-white/20 inline-flex items-center gap-2 transition hover:-translate-y-0.5 cursor-pointer">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
        <span>Message Us</span>
    </a>
</div>
<script>
    (function () {
        if (!/Android|iPhone|iPad|iPod|IEMobile|Opera Mini/i.test(navigator.userAgent || '')) {
            return;
        }
        var gmailBtn = document.getElementById('floating-gmail-btn');
        if (gmailBtn && gmailBtn.dataset.mailto) {
            gmailBtn.setAttribute('href', gmailBtn.dataset.mailto);
            gmailBtn.removeAttribute('target');
            gmailBtn.removeAttribute('rel');
        }
        document.querySelectorAll('a[data-mobile-href]').forEach(function (link) {
            if (link.dataset.mobileHref) {
                link.setAttribute('href', link.dataset.mobileHref);
                link.removeAttribute('target');
                link.removeAttribute('rel');
            }
        });
    })();
</script>
