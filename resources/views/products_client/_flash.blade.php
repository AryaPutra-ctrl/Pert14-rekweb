@if (session('success'))
    <div class="ui-toast" role="status">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span>{{ session('success') }}</span>
        <button type="button" data-close aria-label="Tutup">&times;</button>
    </div>
@endif

@if (session('error'))
    <div role="alert" style="margin-bottom:1rem;padding:.75rem 1rem;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;border-radius:.75rem;">
        {{ session('error') }}
    </div>
@endif
