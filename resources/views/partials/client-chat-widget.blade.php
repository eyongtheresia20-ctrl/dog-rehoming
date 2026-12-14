<!-- FLOATING DIRECT CONTACT BUTTONS: WhatsApp (+1 (510) 775-2317) + Gmail (Opens Gmail app on phone, Gmail web on laptop) -->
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
    $whatsappWebUrl = 'https://web.whatsapp.com/send?phone=15107752317&text=%20';
    $whatsappMobileUrl = 'https://wa.me/15107752317';
@endphp
<div id="client-chat-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-2.5">
    <!-- Floating WhatsApp Button (Opens WhatsApp Web chat directly on laptop with no popup, WhatsApp app on phone) -->
    <a id="floating-whatsapp-btn"
       href="{{ $whatsappWebUrl }}"
       data-mobile-href="{{ $whatsappMobileUrl }}"
       target="whatsapp_chat"
       title="Chat on WhatsApp: +1 (510) 775-2317"
       aria-label="Chat on WhatsApp +1 (510) 775-2317"
       class="px-4 py-3 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-black text-xs shadow-xl border border-white/20 inline-flex items-center gap-2 transition hover:-translate-y-0.5 cursor-pointer">
        <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.8h-.01a9.88 9.88 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.82 9.82 0 0 1 2.9 7c0 5.46-4.44 9.89-9.88 9.89zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
        </svg>
        <span>+1 (510) 775-2317</span>
    </a>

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
