{{--
    Tailwind CSS en Alpine.js worden via een CDN geladen. Zo is er geen build-stap (npm / Vite) nodig
    om de app te bekijken; wel een internetverbinding.
--}}
<script src="https://cdn.tailwindcss.com/3.4.17?plugins=forms"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
            },
        },
    };
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
