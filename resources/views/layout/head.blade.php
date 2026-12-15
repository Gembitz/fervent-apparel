<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', 'FERVENT APPAREL — Contemporary Luxury Fashion')</title>

<!-- Google Fonts: Inter & Playfair Display -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

<!-- Leaflet.js (Interactive Maps for Address Pinpoint) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<!-- Alpine.js -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Vite Styles & Scripts / Fallback Tailwind -->
@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <!-- Tailwind CSS Fallback (Ensures visual perfection in Laragon without active npm run dev) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        navy: {
                            DEFAULT: '#1B2A4A',
                            50: '#F0F4F8',
                            100: '#D9E2EC',
                            700: '#243B66',
                            800: '#1B2A4A',
                            900: '#101B30',
                        },
                        accent: {
                            DEFAULT: '#2563EB',
                            hover: '#1D4ED8',
                        },
                        sale: {
                            DEFAULT: '#DC2626',
                        },
                        brandGreen: {
                            DEFAULT: '#059669',
                        }
                    },
                    aspectRatio: {
                        '3/4': '3 / 4',
                        '4/3': '4 / 3',
                    },
                    boxShadow: {
                        'xs': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
                        '2xs': '0 1px 1px 0 rgba(0, 0, 0, 0.05)',
                    }
                }
            }
        }
    </script>
@endif

<style>
    body {
        font-family: 'Inter', sans-serif;
        -webkit-font-smoothing: antialiased;
    }
    [x-cloak] { display: none !important; }
    
    /* Custom range slider styling */
    input[type=range]::-webkit-slider-thumb {
        -webkit-appearance: none;
        height: 16px;
        width: 16px;
        border-radius: 50%;
        background: #1B2A4A;
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }
    input[type=range]::-moz-range-thumb {
        height: 16px;
        width: 16px;
        border-radius: 50%;
        background: #1B2A4A;
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }
    /* Cegah tombol ekstensi browser Try-On eksternal menumpuk di kartu katalog */
    anywear-button,
    [data-anywear],
    [class*="anywear-btn"],
    [class*="anywear-tryon"],
    [id*="anywear"]:not(#anywear-local-widget):not(#anywear-local-widget *) {
        display: none !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }
</style>
<script>
    (function () {
        function hideExtensionTryOnButtons() {
            document.querySelectorAll('button, a, div, span').forEach(function (el) {
                if (el.closest('#anywear-local-widget') || el.hasAttribute('data-fervent-tryon')) return;
                if (el.children.length <= 2) {
                    const txt = (el.textContent || '').replace(/\s+/g, ' ').trim();
                    if (txt === 'Try On' || txt === '✨ Try On') {
                        el.style.setProperty('display', 'none', 'important');
                    }
                }
            });
        }
        document.addEventListener('DOMContentLoaded', function () {
            hideExtensionTryOnButtons();
            if (typeof MutationObserver !== 'undefined' && document.body) {
                new MutationObserver(hideExtensionTryOnButtons).observe(document.body, {
                    childList: true,
                    subtree: true
                });
            }
        });
    })();
</script>
@stack('styles')
@stack('head')
