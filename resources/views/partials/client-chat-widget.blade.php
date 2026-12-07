<!-- FLOATING CLIENT CHAT WIDGET (Emails tarakarkidoodlesrescueandrehom@gmail.com) -->
<div id="client-chat-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
    <div id="client-chat-panel" class="hidden w-[calc(100vw-2.5rem)] sm:w-96 bg-white rounded-3xl shadow-2xl border border-stone-200 overflow-hidden flex flex-col max-h-[82vh]">
        <!-- Chat Header -->
        <div class="bg-[#b4533c] text-white px-5 py-4 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-sm font-black leading-tight">Chat with Sanctuary</div>
                <div class="text-[11px] text-[#f3ddd1] truncate">Direct email support</div>
            </div>
            <button type="button"
                    onclick="toggleClientChatPanel(false)"
                    aria-label="Close chat"
                    class="w-7 h-7 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center shrink-0 transition cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Message Thread -->
        <div id="client-chat-messages" class="p-4 space-y-2.5 overflow-y-auto bg-[#fbf7f0] max-h-60 min-h-[140px] text-xs">
            <div class="p-3 rounded-2xl bg-white border border-stone-200 text-zinc-700 leading-relaxed shadow-2xs">
                Ask about adoption fees, payment accounts, or any dog! Your message is emailed directly to our rescue team.
            </div>
            @foreach ($clientChatMessages ?? collect() as $chatMsg)
                <div class="ml-auto max-w-[88%] p-3 rounded-2xl bg-[#b4533c] text-white shadow-xs space-y-1">
                    @if ($chatMsg->subject)
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#f3ddd1]">{{ $chatMsg->subject }}</div>
                    @endif
                    <div class="whitespace-pre-line leading-relaxed">{{ $chatMsg->message }}</div>
                    <div class="text-[10px] text-[#f3ddd1]/90 text-right">{{ ($chatMsg->created_at ?? now())->format('M d, H:i') }} · Emailed</div>
                </div>
            @endforeach
        </div>

        <!-- Inline Status Notice -->
        <div id="client-chat-feedback" class="hidden px-4 py-2 text-[11px] font-bold bg-emerald-50 text-emerald-700 border-t border-emerald-100"></div>

        <!-- Send Form -->
        <form id="client-chat-form" action="{{ route('chat.send') }}" method="POST" onsubmit="submitClientChatMessage(event)" class="p-4 bg-white border-t border-stone-200 space-y-2.5 text-xs">
            @csrf
            @guest
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="text" name="sender_name" required placeholder="Your full name"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    <input type="email" name="sender_email" required placeholder="Your email"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                </div>
            @endguest
            <input type="text" name="subject" placeholder="Subject (e.g. Payment account or dog question)"
                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
            <textarea name="message" id="client-chat-textarea" rows="3" required placeholder="Write your message..."
                      class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c] resize-none"></textarea>
            <button type="submit" id="client-chat-submit"
                    class="w-full py-2.5 px-4 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition cursor-pointer">
                Send Message
            </button>
        </form>
    </div>

    <!-- Toggle Launcher Button -->
    <button type="button"
            onclick="toggleClientChatPanel()"
            aria-label="Open support chat"
            class="px-4 py-3 rounded-full bg-[#b4533c] hover:bg-[#923f2b] text-white font-black text-xs shadow-xl flex items-center gap-2 transition hover:-translate-y-0.5 cursor-pointer">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 10h8M8 14h5m-9 6l1.4-4.2A8 8 0 1120 12a8 8 0 01-8 8c-1.5 0-2.9-.4-4.1-1.1L4 20z" />
        </svg>
        <span>Chat with Us</span>
    </button>
</div>

<script>
    function toggleClientChatPanel(forceOpen = null) {
        const panel = document.getElementById('client-chat-panel');
        if (!panel) return;
        const shouldShow = forceOpen === null ? panel.classList.contains('hidden') : Boolean(forceOpen);
        panel.classList.toggle('hidden', !shouldShow);
        if (shouldShow) {
            const box = document.getElementById('client-chat-messages');
            if (box) box.scrollTop = box.scrollHeight;
            document.getElementById('client-chat-textarea')?.focus();
        }
    }

    function escapeClientChatHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(ch) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
        });
    }

    async function submitClientChatMessage(event) {
        event.preventDefault();
        const form = event.target;
        const btn = document.getElementById('client-chat-submit');
        const feedback = document.getElementById('client-chat-feedback');
        const box = document.getElementById('client-chat-messages');
        const formData = new FormData(form);

        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Sending...';
        }
        if (feedback) {
            feedback.classList.add('hidden');
        }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (!res.ok) {
                throw new Error('Request failed');
            }

            const data = await res.json();
            if (data.sent && box && data.message) {
                const subjHtml = data.message.subject
                    ? `<div class="text-[10px] font-bold uppercase tracking-wider text-[#f3ddd1]">${escapeClientChatHtml(data.message.subject)}</div>`
                    : '';
                box.insertAdjacentHTML('beforeend', `
                    <div class="ml-auto max-w-[88%] p-3 rounded-2xl bg-[#b4533c] text-white shadow-xs space-y-1">
                        ${subjHtml}
                        <div class="whitespace-pre-line leading-relaxed">${escapeClientChatHtml(data.message.message)}</div>
                        <div class="text-[10px] text-[#f3ddd1]/90 text-right">${escapeClientChatHtml(data.message.created_at_label)} · Emailed</div>
                    </div>
                `);
                box.scrollTop = box.scrollHeight;
            }

            if (feedback) {
                feedback.className = 'px-4 py-2 text-[11px] font-bold bg-emerald-50 text-emerald-700 border-t border-emerald-100';
                feedback.textContent = data.notice || 'Message emailed to rescue support!';
                feedback.classList.remove('hidden');
            }

            const textarea = document.getElementById('client-chat-textarea');
            if (textarea) textarea.value = '';
        } catch (err) {
            if (feedback) {
                feedback.className = 'px-4 py-2 text-[11px] font-bold bg-red-50 text-red-700 border-t border-red-100';
                feedback.textContent = 'Could not send message. Please check all fields and try again.';
                feedback.classList.remove('hidden');
            }
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Send Message';
            }
        }
    }
</script>
