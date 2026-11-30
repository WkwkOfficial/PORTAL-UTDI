<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>{{ $title ?? 'Portal Layanan Mahasiswa UTDI' }}</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230b1326'/%3E%3Cg fill='none' stroke='%23ffb95f' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' transform='translate(4,4)'%3E%3Cpath d='M22 10v6M2 10l10-5 10 5-10 5z'/%3E%3Cpath d='M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5'/%3E%3C/g%3E%3C/svg%3E" />
@if (!empty($description))
  <meta name="description" content="{{ $description }}" />
@endif

<!-- Google Fonts: Outfit, IBM Plex Sans & Material Symbols Outlined -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

<!-- Tailwind CSS via CDN (Vibrant Edition Design Tokens) -->
<script src="https://cdn.tailwindcss.com"></script>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
        colors: {
          'tertiary-fixed': '#ffddb8',
          'surface-container-highest': '#2d3449',
          'on-primary-fixed': '#001945',
          'background': '#0b1326',
          'on-tertiary-fixed-variant': '#653e00',
          'primary-container': '#0a224e',
          'on-surface-variant': '#c5c6d0',
          'secondary-fixed': '#d9e2ff',
          'on-error': '#690005',
          'on-primary': '#1a2f5b',
          'tertiary-container': '#361f00',
          'surface-container-lowest': '#060e20',
          'inverse-surface': '#dae2fd',
          'on-tertiary': '#472a00',
          'surface-dim': '#0b1326',
          'inverse-primary': '#4a5d8c',
          'error-container': '#93000a',
          'on-secondary-fixed': '#001a43',
          'on-background': '#dae2fd',
          'outline': '#8f909a',
          'primary-fixed-dim': '#b2c6fb',
          'on-primary-fixed-variant': '#324673',
          'on-secondary': '#002d6c',
          'surface-container': '#171f33',
          'surface-container-high': '#222a3d',
          'on-secondary-fixed-variant': '#004398',
          'surface': '#0b1326',
          'secondary-fixed-dim': '#afc6ff',
          'on-surface': '#dae2fd',
          'secondary-container': '#04459b',
          'surface-tint': '#b2c6fb',
          'on-tertiary-container': '#c27c00',
          'secondary': '#afc6ff',
          'error': '#ffb4ab',
          'on-primary-container': '#778abc',
          'primary': '#b2c6fb',
          'inverse-on-surface': '#283044',
          'surface-variant': '#2d3449',
          'tertiary': '#ffb95f',
          'tertiary-fixed-dim': '#ffb95f',
          'surface-bright': '#31394d',
          'primary-fixed': '#d9e2ff',
          'on-secondary-container': '#99b8ff',
          'on-tertiary-fixed': '#2a1700',
          'outline-variant': '#44464f',
          'surface-container-low': '#131b2e',
          'on-error-container': '#ffdad6',
        },
        fontFamily: {
          display: ['"Outfit"', 'sans-serif'],
          headline: ['"Outfit"', 'sans-serif'],
          sans: ['"IBM Plex Sans"', 'system-ui', '-apple-system', 'sans-serif'],
        },
        boxShadow: {
          'vibrant-card': '0 12px 32px rgba(4, 12, 30, 0.45)',
          'vibrant-glow': '0 12px 40px rgba(0, 0, 0, 0.45)',
        },
      },
    },
  };
</script>

<style>
  html.dark {
    color-scheme: dark;
  }

  @layer base {
    html, body {
      margin: 0;
      padding: 0;
    }
    body {
      overscroll-behavior: none;
    }
  }

  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }
  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
</style>
