@props(['title' => null, 'option' => null])

<div class="card shadow mb-4">
    @if($title || $option)
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            @if($title)
                <div class="card-title">
                    {{ $title }}
                </div>
            @endif
            @if($option)
                <div class="card-option">
                    {{ $option }}
                </div>
            @endif
        </div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
</div>

<style>
.card {
    transition: all 0.3s ease;
    border: none;
    border-radius: 0.75rem;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card-header {
    background: linear-gradient(135deg, #f8f9fc 0%, #eaecf4 100%);
    border-bottom: 1px solid #e3e6f0;
    border-radius: 0.75rem 0.75rem 0 0 !important;
}

.card-title {
    font-weight: 700;
    color: #5a5c69;
    margin: 0;
}

.card-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-body {
    padding: 1.5rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}
</style>