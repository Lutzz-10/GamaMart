@php
    $chatbotTemplates = collect(config('chatbot.templates', []))
        ->filter(fn ($item) => is_array($item) && ! empty($item['id']) && ! empty($item['question']))
        ->values();
@endphp

<div id="gamamart-chatbot" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50">
    <!-- Floating Trigger Button -->
    <button type="button"
            id="chatbot-toggle"
            aria-expanded="false"
            aria-controls="chatbot-panel"
            aria-label="Buka asisten chat GAMA MART"
            class="flex items-center gap-2.5 rounded-full bg-[#5B21B6] px-4 py-3 text-sm font-semibold text-white shadow-lg border border-[#4C1D95] hover:bg-[#4C1D95] transition focus:outline-none">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <span class="hidden sm:inline">Tanya GAMA MART</span>
    </button>

    <!-- Chat Panel -->
    <section id="chatbot-panel"
             role="dialog"
             aria-label="Asisten Virtual GAMA MART"
             class="hidden mt-3 w-[calc(100vw-2rem)] sm:w-96 max-h-[75vh] flex flex-col rounded-2xl bg-white border border-[#E2E8F0] shadow-xl overflow-hidden">
        <!-- Header -->
        <header class="flex items-center justify-between gap-3 bg-[#1E1035] px-4 py-3.5 text-white shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#5B21B6] text-xs font-bold text-[#F59E0B] shrink-0">
                    GM
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold leading-tight truncate">Asisten GAMA MART</h2>
                    <p class="text-[11px] text-slate-300 truncate">Tanya produk, pesanan &amp; panduan cepat</p>
                </div>
            </div>
            <div class="flex items-center gap-1 shrink-0">
                <button type="button"
                        id="chatbot-reset"
                        title="Mulai ulang percakapan"
                        aria-label="Mulai ulang percakapan"
                        class="p-1.5 rounded-lg text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>
                <button type="button"
                        id="chatbot-close"
                        aria-label="Tutup chat"
                        class="p-1.5 rounded-lg text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </header>

        <!-- Messages -->
        <div id="chatbot-messages"
             class="flex-1 overflow-y-auto bg-[#F8FAFC] p-4 space-y-3 text-sm leading-relaxed min-h-[240px]">
            <div class="flex justify-start">
                <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white border border-[#E2E8F0] px-3.5 py-2.5 text-[#18181B]">
                    Halo! Ada yang bisa dibantu seputar belanja di <strong>GAMA MART</strong>? Anda bisa ketik pertanyaan atau pilih topik cepat di bawah.
                </div>
            </div>
        </div>

        <!-- Quick Template Chips -->
        @if ($chatbotTemplates->isNotEmpty())
            <div class="border-t border-[#E2E8F0] bg-white px-3 py-2 shrink-0">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-medium text-slate-500">Pertanyaan Cepat</span>
                </div>
                <div id="chatbot-suggestions" class="flex gap-1.5 overflow-x-auto pb-1">
                    @foreach ($chatbotTemplates as $template)
                        <button type="button"
                                data-template-id="{{ $template['id'] }}"
                                data-template-question="{{ $template['question'] }}"
                                class="chatbot-chip shrink-0 rounded-full border border-[#CBD5E1] bg-[#F8FAFC] px-3 py-1 text-xs font-medium text-[#18181B] hover:border-[#5B21B6] hover:bg-[#EDE9FE] hover:text-[#5B21B6] transition">
                            {{ $template['question'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Input Form -->
        <form id="chatbot-form" class="flex items-center gap-2 border-t border-[#E2E8F0] bg-white p-3 shrink-0">
            <label for="chatbot-input" class="sr-only">Tulis pertanyaan Anda</label>
            <input type="text"
                   id="chatbot-input"
                   name="message"
                   maxlength="500"
                   autocomplete="off"
                   placeholder="Tulis pertanyaan Anda..."
                   class="flex-1 rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-3.5 py-2 text-sm text-[#18181B] placeholder:text-slate-400 focus:bg-white focus:border-[#5B21B6] focus:outline-none transition">
            <button type="submit"
                    id="chatbot-send"
                    aria-label="Kirim pesan"
                    class="inline-flex items-center justify-center rounded-xl bg-[#5B21B6] px-3.5 py-2 text-sm font-semibold text-white hover:bg-[#4C1D95] disabled:opacity-50 transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </form>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('chatbot-toggle');
    const panel = document.getElementById('chatbot-panel');
    const closeBtn = document.getElementById('chatbot-close');
    const resetBtn = document.getElementById('chatbot-reset');
    const messagesEl = document.getElementById('chatbot-messages');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send');
    const suggestionsEl = document.getElementById('chatbot-suggestions');
    const endpoint = @json(route('chatbot.message'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (!toggleBtn || !panel || !form || !input || !messagesEl) {
        return;
    }

    let history = [];
    let isLoading = false;

    const setPanelOpen = (open) => {
        panel.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            input.focus();
        }
    };

    const scrollToBottom = () => {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const appendMessage = (role, text, badge = null) => {
        const wrapper = document.createElement('div');
        wrapper.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className = role === 'user'
            ? 'max-w-[85%] rounded-2xl rounded-tr-sm bg-[#5B21B6] px-3.5 py-2.5 text-white whitespace-pre-line'
            : 'max-w-[85%] rounded-2xl rounded-tl-sm bg-white border border-[#E2E8F0] px-3.5 py-2.5 text-[#18181B] whitespace-pre-line';

        bubble.textContent = text;

        if (badge && role !== 'user') {
            const tag = document.createElement('span');
            tag.className = 'mt-1.5 inline-block rounded bg-[#EDE9FE] px-1.5 py-0.5 text-[10px] font-medium text-[#5B21B6]';
            tag.textContent = badge;
            bubble.appendChild(document.createElement('br'));
            bubble.appendChild(tag);
        }

        wrapper.appendChild(bubble);
        messagesEl.appendChild(wrapper);
        scrollToBottom();
    };

    const showTyping = () => {
        const wrapper = document.createElement('div');
        wrapper.id = 'chatbot-typing';
        wrapper.className = 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className = 'rounded-2xl rounded-tl-sm bg-white border border-[#E2E8F0] px-3.5 py-2 text-xs text-slate-500';
        bubble.textContent = 'Sedang menyiapkan jawaban...';

        wrapper.appendChild(bubble);
        messagesEl.appendChild(wrapper);
        scrollToBottom();
    };

    const hideTyping = () => {
        document.getElementById('chatbot-typing')?.remove();
    };

    const setBusy = (busy) => {
        isLoading = busy;
        input.disabled = busy;
        sendBtn.disabled = busy;
    };

    const sendPayload = async ({ message = '', templateId = null, displayLabel = null }) => {
        if (isLoading) {
            return;
        }

        const userText = displayLabel || message;
        if (!userText) {
            return;
        }

        appendMessage('user', userText);
        setBusy(true);
        showTyping();

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: message || null,
                    template_id: templateId,
                    history: history.slice(-6),
                }),
            });

            hideTyping();

            if (!response.ok) {
                const errMsg = response.status === 429
                    ? 'Terlalu banyak permintaan dalam waktu singkat. Silakan tunggu sebentar atau pilih pertanyaan cepat di bawah.'
                    : 'Maaf, layanan sedang sibuk. Silakan pilih pertanyaan cepat di bawah ini.';
                appendMessage('assistant', errMsg);
                return;
            }

            const data = await response.json();
            const replyText = data.reply || 'Maaf, belum ada jawaban untuk saat ini.';
            const badge = data.source === 'template' ? 'Jawaban Template' : null;

            appendMessage('assistant', replyText, badge);

            history.push({ role: 'user', content: userText });
            history.push({ role: 'assistant', content: replyText });
        } catch (error) {
            hideTyping();
            appendMessage('assistant', 'Koneksi terganggu. Silakan periksa internet Anda atau klik pertanyaan cepat di bawah.');
        } finally {
            setBusy(false);
            input.focus();
        }
    };

    toggleBtn.addEventListener('click', () => {
        const isHidden = panel.classList.contains('hidden');
        setPanelOpen(isHidden);
    });

    closeBtn?.addEventListener('click', () => setPanelOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.classList.contains('hidden')) {
            setPanelOpen(false);
            toggleBtn.focus();
        }
    });

    resetBtn?.addEventListener('click', () => {
        history = [];
        messagesEl.innerHTML = '';
        appendMessage('assistant', 'Percakapan dimulai ulang. Silakan ketik pertanyaan atau pilih topik cepat di bawah.');
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const text = input.value.trim();
        if (!text || isLoading) {
            return;
        }
        input.value = '';
        sendPayload({ message: text });
    });

    suggestionsEl?.addEventListener('click', (event) => {
        const chip = event.target.closest('.chatbot-chip');
        if (!chip || isLoading) {
            return;
        }
        const templateId = chip.getAttribute('data-template-id');
        const question = chip.getAttribute('data-template-question');
        if (templateId && question) {
            sendPayload({ templateId, displayLabel: question });
        }
    });
});
</script>
@endpush
