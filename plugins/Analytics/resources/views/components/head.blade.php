@php
    $analyticsEnabled = (bool) setting('analytics_enabled', false);
    $analyticsGa4Id   = (string) setting('analytics_ga4_id', '');
    $analyticsGtmId   = (string) setting('analytics_gtm_id', '');
@endphp
@if ($analyticsEnabled)
    @if ($analyticsGa4Id !== '')
    <!-- Google Analytics (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analyticsGa4Id }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $analyticsGa4Id }}');
    </script>
    @endif
    @if ($analyticsGtmId !== '')
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ $analyticsGtmId }}');</script>
    <!-- End Google Tag Manager -->
    @endif
@endif
