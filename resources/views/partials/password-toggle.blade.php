<button type="button"
        onclick="window.togglePasswordVisibility(this, @js($inputId))"
        aria-label="Show password"
        aria-pressed="false"
        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-zinc-400 hover:text-[#b4533c] transition-colors cursor-pointer focus:outline-none">
    <svg data-eye-open class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
    <svg data-eye-closed class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
        <line x1="2" x2="22" y1="2" y2="22"/>
    </svg>
</button>
@once
<script>
    window.togglePasswordVisibility = window.togglePasswordVisibility || function (btn, inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        const openIcon = btn.querySelector('[data-eye-open]');
        const closedIcon = btn.querySelector('[data-eye-closed]');
        if (openIcon) openIcon.classList.toggle('hidden', show);
        if (closedIcon) closedIcon.classList.toggle('hidden', !show);
    };
</script>
@endonce
