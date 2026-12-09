@php
    $reEnabledRaw = get_setting('returns_exchange_enabled');
    $reEnabled = $reEnabledRaw === null ? true : ($reEnabledRaw == '1');
@endphp

@if($reEnabled)
@php
    $reUid = $uid ?? ('re-box-' . uniqid());
    $reTitle = get_setting('returns_exchange_title') ?: 'Easy Returns & Exchange';

    $rawHighlights = get_setting('returns_exchange_highlights');
    $reHighlights = is_string($rawHighlights) ? json_decode($rawHighlights, true) : $rawHighlights;
    if (!is_array($reHighlights) || empty($reHighlights)) {
        $reHighlights = [
            'Tell us within 7 days',
            'Free return shipping*',
            'Instant refund on receipt',
        ];
    }
    $reHighlights = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $reHighlights), fn ($v) => $v !== ''));

    $defaultReContent = '<p>Your satisfaction is our priority. If something isn\'t right with your order, returning it is simple.</p>'
        . '<p><strong>Return Window</strong><br>Request a return within <strong>7 days</strong> of receiving your order.</p>'
        . '<p><strong>Free Return Shipping</strong><br>We cover return shipping for defective products, size/color mismatch, print issues, or wrong item sent.</p>'
        . '<p><strong>How to Return</strong></p>'
        . '<ul>'
        . '<li>Call our hotline, email support, or message us on Facebook</li>'
        . '<li>Items must be unused, unwashed, with original tags and packaging</li>'
        . '<li>We\'ll arrange pickup for eligible returns</li>'
        . '</ul>'
        . '<p><strong>Refunds</strong><br>Once we receive your return, refunds are processed within <strong>1 business day</strong> to your original payment method.</p>'
        . '<p><strong>Our Promise</strong><br>We stand behind our products. In rare cases, we may issue a refund without requiring return &mdash; because your trust matters most.</p>';

    $reContent = get_setting('returns_exchange_content') ?: $defaultReContent;
@endphp

<style>
    .re-card-box {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        background: #ffffff;
        margin-top: 16px;
        margin-bottom: 16px;
        overflow: hidden;
    }
    .re-card-header {
        padding: 14px 16px;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease;
    }
    .re-card-header:hover {
        background-color: #fafafa;
    }
    .re-card-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .re-card-title-left {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #141414;
    }
    .re-green-icon {
        color: #2f8f46;
    }
    .re-card-chevron {
        font-size: 14px;
        color: #555;
        transition: transform 0.2s ease;
    }
    .re-card-box.re-open .re-card-chevron {
        transform: rotate(90deg);
    }
    .re-highlights-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 18px;
        margin-top: 10px;
    }
    .re-highlight-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #444;
    }
    .re-card-body {
        display: none;
        padding: 14px 16px 16px;
        border-top: 1px solid #ececec;
        font-size: 13px;
        line-height: 1.6;
        color: #333;
    }
    .re-card-box.re-open .re-card-body {
        display: block;
    }
    .re-card-body p {
        margin-bottom: 10px;
    }
    .re-card-body ul {
        padding-left: 18px;
        margin-bottom: 10px;
    }
    .re-policy-footer {
        text-align: center;
        margin-top: 14px;
        padding-top: 6px;
    }
    .re-policy-link {
        font-size: 13px;
        color: #1a73e8;
        text-decoration: underline;
        font-weight: 500;
    }
    .re-policy-link:hover {
        color: #0d47a1;
        text-decoration: underline;
    }
</style>

<div class="re-card-box" id="{{ $reUid }}">
    <div class="re-card-header" role="button" tabindex="0" aria-expanded="false" onclick="toggleReturnsExchangeBox('{{ $reUid }}')">
        <div class="re-card-title-row">
            <span class="re-card-title-left">
                <i class="las la-check re-green-icon fs-16"></i>
                <span>{{ $reTitle }}</span>
            </span>
            <i class="las la-angle-right re-card-chevron"></i>
        </div>
        @if(!empty($reHighlights))
            <div class="re-highlights-row">
                @foreach($reHighlights as $hl)
                    <span class="re-highlight-item">
                        <i class="las la-check-circle re-green-icon fs-14"></i>
                        <span>{{ $hl }}</span>
                    </span>
                @endforeach
            </div>
        @endif
    </div>
    <div class="re-card-body">
        <div class="re-rich-content">
            {!! $reContent !!}
        </div>
        <div class="re-policy-footer">
            <a href="{{ route('returnpolicy') }}" target="_blank" class="re-policy-link">
                {{ translate('View Full Return & Refund Policy') }}
            </a>
        </div>
    </div>
</div>

<script>
    if (typeof window.toggleReturnsExchangeBox !== 'function') {
        window.toggleReturnsExchangeBox = function (id) {
            var box = document.getElementById(id);
            if (!box) return;
            var isOpen = box.classList.toggle('re-open');
            var header = box.querySelector('.re-card-header');
            if (header) {
                header.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        };
    }
</script>
@endif
