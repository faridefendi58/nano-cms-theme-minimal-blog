@php
    $analyticsEnabled = (bool) setting('analytics_enabled', false);
    $analyticsGtmId   = (string) setting('analytics_gtm_id', '');
@endphp
@if ($analyticsEnabled && $analyticsGtmId !== '')
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $analyticsGtmId }}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@endif
