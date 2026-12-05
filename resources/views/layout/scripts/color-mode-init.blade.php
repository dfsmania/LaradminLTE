{{-- Resolve theme before loading styles to avoid a flash of the wrong theme --}}
<script>
    (() => {
        // Check if AdminLTE Color Mode is enabled.

        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off')
            return;

        // Get the stored color mode from localStorage.

        let stored = null;

        try {
            stored = localStorage.getItem('lte-theme');
        } catch (error) {
            console.warn('Unable to read the saved color mode.', error);
        }

        // Determine preferred color mode based on stored and authored values.

        let authored = root.getAttribute('data-bs-theme');
        authored = ['light', 'dark', 'auto'].includes(authored)
            ? authored
            : 'auto';

        const preferred = ['light', 'dark', 'auto'].includes(stored)
            ? stored
            : authored;

        // Resolve the final color mode based on preferred and system settings.

        const auto = matchMedia('(prefers-color-scheme: dark)').matches
            ? 'dark'
            : 'light';

        const resolved = preferred === 'auto' ? auto : preferred;

        // Apply the resolved color mode to the document.

        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;

        if (resolved !== authored)
            root.setAttribute('data-lte-theme-resolved', '');
    })();
</script>
