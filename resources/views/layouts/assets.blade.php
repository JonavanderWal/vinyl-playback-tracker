{{--
    Tailwind CSS en Alpine.js worden via een CDN geladen. Zo is er geen build-stap (npm / Vite) nodig
    om de app te bekijken; wel een internetverbinding.
--}}
<script src="https://cdn.tailwindcss.com/3.4.17?plugins=forms"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                // Huisstijl: het blauw van het logo (#4a6fa5 = brand-600) in lichtere en donkerdere tinten.
                colors: {
                    brand: {
                        50: '#f2f5fa', 100: '#e3e9f3', 200: '#c7d3e7', 300: '#9fb3d3', 400: '#7391bd',
                        500: '#5578ad', 600: '#4a6fa5', 700: '#3d5b88', 800: '#344c70', 900: '#2d405c', 950: '#1d293b',
                    },
                },
                fontFamily: {
                    sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
            },
        },
    };
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
