<button type="button"
        id="scroll-to-top-btn"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
        class="fixed bottom-20 right-4 sm:bottom-24 sm:right-6 z-40 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#5B21B6] border border-[#CBD5E1] shadow-md hover:bg-[#EDE9FE] hover:border-[#5B21B6] transition-all duration-200 opacity-0 pointer-events-none translate-y-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
    </svg>
</button>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const scrollBtn = document.getElementById('scroll-to-top-btn');
    if (!scrollBtn) {
        return;
    }

    const toggleVisibility = () => {
        const shouldShow = window.scrollY > 300;
        scrollBtn.classList.toggle('opacity-0', !shouldShow);
        scrollBtn.classList.toggle('pointer-events-none', !shouldShow);
        scrollBtn.classList.toggle('translate-y-2', !shouldShow);
        scrollBtn.classList.toggle('opacity-100', shouldShow);
        scrollBtn.classList.toggle('translate-y-0', shouldShow);
    };

    window.addEventListener('scroll', toggleVisibility, { passive: true });
    toggleVisibility();

    scrollBtn.addEventListener('click', () => {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: 0,
            behavior: reducedMotion ? 'auto' : 'smooth',
        });
    });
});
</script>
@endpush
