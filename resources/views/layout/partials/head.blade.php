<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>@yield('title', 'RoomBook') - Booking System</title>
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Config (Design System Tokens) -->
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "tertiary-container": "#bc4800",
                    "error-container": "#ffdad6",
                    "on-tertiary-container": "#ffede6",
                    "primary-container": "#2563eb",
                    "on-error": "#ffffff",
                    "surface-container": "#ededf9",
                    "on-surface": "#191b23",
                    "error": "#ba1a1a",
                    "secondary-fixed-dim": "#b7c8e1",
                    "primary": "#004ac6",
                    "surface-bright": "#faf8ff",
                    "on-surface-variant": "#434655",
                    "on-primary": "#ffffff",
                    "on-primary-container": "#eeefff",
                    "on-primary-fixed": "#00174b",
                    "background": "#faf8ff",
                    "surface-tint": "#0053db",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary": "#ffffff",
                    "on-error-container": "#93000a",
                    "surface": "#faf8ff",
                    "surface-container-low": "#f3f3fe",
                    "surface-container-highest": "#e1e2ed",
                    "on-tertiary-fixed-variant": "#7d2d00",
                    "surface-variant": "#e1e2ed",
                    "on-secondary-container": "#54647a",
                    "tertiary-fixed": "#ffdbcd",
                    "surface-dim": "#d9d9e5",
                    "outline": "#737686",
                    "secondary-container": "#d0e1fb",
                    "on-tertiary-fixed": "#360f00",
                    "on-secondary-fixed": "#0b1c30",
                    "inverse-on-surface": "#f0f0fb",
                    "on-background": "#191b23",
                    "surface-container-high": "#e7e7f3",
                    "secondary": "#505f76",
                    "secondary-fixed": "#d3e4fe",
                    "on-secondary-fixed-variant": "#38485d",
                    "tertiary": "#943700",
                    "on-secondary": "#ffffff",
                    "on-primary-fixed-variant": "#003ea8",
                    "inverse-surface": "#2e3039",
                    "primary-fixed": "#dbe1ff",
                    "inverse-primary": "#b4c5ff",
                    "tertiary-fixed-dim": "#ffb596",
                    "primary-fixed-dim": "#b4c5ff",
                    "outline-variant": "#c3c6d7"
                },
                borderRadius: {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
                },
                spacing: {
                    "container-padding": "2rem",
                    "unit": "4px",
                    "md": "1rem",
                    "xl": "2rem",
                    "sidebar-width": "260px",
                    "xs": "0.25rem",
                    "lg": "1.5rem",
                    "gutter": "1.5rem",
                    "sm": "0.5rem"
                },
                fontFamily: {
                    "label-caps": ["Inter"],
                    "label-md": ["Inter"],
                    "body-base": ["Inter"],
                    "h3": ["Inter"],
                    "h1": ["Inter"],
                    "h2": ["Inter"],
                    "body-sm": ["Inter"]
                },
                fontSize: {
                    "label-caps": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "600" }],
                    "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }],
                    "body-base": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                    "h3": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
                    "h1": ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }],
                    "h2": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "600" }],
                    "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }]
                }
            }
        }
    }
</script>
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #c3c6d7; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #737686; }
</style>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<!-- DataTables Buttons CSS for editable/export features -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<!-- DataTables Select CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">

@stack('styles')
