<?php
    // Include Database Connection and the helper functions (only once per page)
    include_once dirname(__DIR__) . '/' . 'database/DBConnection.php';
    include_once dirname(__DIR__) . '/' . 'include/helpers.php';
?>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Icon on title bar on the web Browser -->
<link rel="icon" href="<?php echo BASE_URL; ?>assets/brand/mark.svg" type="image/svg+xml">
<link rel="icon" href="<?php echo BASE_URL; ?>favicon.ico" sizes="any">
<link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>assets/brand/apple-touch-icon.png">
<!-- TailwindCSS v4 CDN -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<!-- Google Fonts: Inter is the font of the v2 design -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style type="text/tailwindcss">
  @theme {
    /* Brand orange. 500 is the logo colour, 600 is used for buttons (better contrast with white text) */
    --color-primary-50: #FFF5EB;
    --color-primary-100: #FFE7D1;
    --color-primary-200: #FFCDA3;
    --color-primary-300: #FDAE6B;
    --color-primary-400: #FA9441;
    --color-primary-500: #F58220;
    --color-primary-600: #C2570A;
    --color-primary-700: #A3490C;
    --color-primary-800: #833A0E;
    --color-primary-900: #6B300F;
    --color-primary: #F58220;

    /* Warm greys for text, borders and backgrounds */
    --color-neutral-0: #FFFFFF;
    --color-neutral-25: #FCFCFB;
    --color-neutral-50: #F7F6F3;
    --color-neutral-100: #EFEEEA;
    --color-neutral-200: #E2E0DB;
    --color-neutral-300: #CBC8C1;
    --color-neutral-400: #A19D94;
    --color-neutral-500: #77736B;
    --color-neutral-600: #57544D;
    --color-neutral-700: #3D3B36;
    --color-neutral-800: #2A2926;
    --color-neutral-900: #232220;

    /* Status colours */
    --color-success-50: #ECFDF3;
    --color-success-100: #D1FADF;
    --color-success-500: #12B76A;
    --color-success-600: #039855;
    --color-success-700: #067647;
    --color-warning-50: #FFFAEB;
    --color-warning-100: #FEF0C7;
    --color-warning-500: #F79009;
    --color-warning-700: #B54708;
    --color-danger-50: #FEF3F2;
    --color-danger-100: #FEE4E2;
    --color-danger-500: #F04438;
    --color-danger-600: #D92D20;
    --color-danger-700: #B42318;
    --color-info-50: #EFF8FF;
    --color-info-100: #D1E9FF;
    --color-info-500: #2E90FA;
    --color-info-700: #175CD3;

    /* Old names kept so the pages that are not rebuilt yet still look right */
    --color-secondary: #77736B;
    --color-body: #232220;
    --color-body-light: #FFFFFF;
    --color-background: #F7F6F3;
    --color-border: #E2E0DB;
    --color-section-bg: #FFFFFF;
    --color-error: #D92D20;
    --color-sucess-green: #039855;

    --font-sans: "Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;

    --radius-sm: 6px;
    --radius-md: 10px;
    --radius-lg: 14px;
    --radius-xl: 20px;

    --shadow-xs: 0 1px 2px rgba(16, 24, 40, 0.05);
    --shadow-sm: 0 1px 3px rgba(16, 24, 40, 0.08), 0 1px 2px rgba(16, 24, 40, 0.04);
    --shadow-md: 0 4px 8px -2px rgba(16, 24, 40, 0.08), 0 2px 4px -2px rgba(16, 24, 40, 0.04);
    --shadow-lg: 0 12px 16px -4px rgba(16, 24, 40, 0.08), 0 4px 6px -2px rgba(16, 24, 40, 0.03);
    --shadow-xl: 0 24px 48px -12px rgba(16, 24, 40, 0.18);
  }

  @layer base {
    body { @apply font-sans text-[14px] text-neutral-900 bg-neutral-50 antialiased; }
    h1 { @apply text-4xl font-bold tracking-tight; }
    h2 { @apply text-[28px] leading-9 font-semibold tracking-tight; }
    h3 { @apply text-[22px] leading-[30px] font-semibold; }
    h4 { @apply text-lg font-semibold; }
    small { @apply text-xs; }
  }

  /* ---------- Buttons ---------- */
  @utility btn {
    @apply inline-flex items-center justify-center gap-2 h-11 px-[18px] rounded-[10px] text-sm font-semibold cursor-pointer transition-colors whitespace-nowrap disabled:bg-neutral-100 disabled:text-neutral-400 disabled:cursor-not-allowed disabled:shadow-none;
  }
  @utility btn-sm {
    @apply h-9 px-3.5 text-xs;
  }
  @utility btn-primary {
    @apply bg-primary-600 text-white shadow-xs hover:bg-primary-700;
  }
  @utility btn-secondary {
    @apply bg-primary-50 text-primary-700 hover:bg-primary-100;
  }
  @utility btn-outline {
    @apply bg-white text-neutral-800 border border-neutral-200 hover:bg-neutral-50;
  }
  @utility btn-ghost {
    @apply text-neutral-700 hover:bg-neutral-100;
  }
  @utility btn-danger {
    @apply bg-danger-500 text-white hover:bg-danger-600;
  }
  @utility btn-success {
    @apply bg-success-500 text-white hover:bg-success-600;
  }
  /* Square 36px button that holds only an icon (table rows, toolbars) */
  @utility icon-btn {
    @apply inline-flex items-center justify-center w-9 h-9 rounded-[10px] text-neutral-600 cursor-pointer hover:bg-neutral-100;
  }

  /* ---------- Form fields ---------- */
  @utility field-label {
    @apply block mb-1.5 text-sm font-medium text-neutral-700;
  }
  @utility input {
    @apply w-full h-11 px-3.5 rounded-[10px] border border-neutral-200 bg-white text-sm text-neutral-900 placeholder-neutral-400 outline-none transition focus:border-primary-500 focus:ring-4 focus:ring-primary-500/20;
  }
  @utility input-error {
    @apply border-danger-500 focus:border-danger-500 focus:ring-danger-500/20;
  }
  @utility field-error {
    @apply mt-1.5 text-xs text-danger-600;
  }

  /* ---------- Cards and badges ---------- */
  @utility card {
    @apply bg-white border border-neutral-100 rounded-2xl shadow-xs;
  }
  @utility badge {
    @apply inline-flex items-center gap-1.5 py-[3px] pl-2 pr-2.5 rounded-full text-xs font-medium whitespace-nowrap;
  }
  .badge-dot { @apply w-1.5 h-1.5 rounded-full bg-current opacity-70; }
  .badge-success { @apply bg-success-50 text-success-700; }
  .badge-warning { @apply bg-warning-50 text-warning-700; }
  .badge-danger { @apply bg-danger-50 text-danger-700; }
  .badge-info { @apply bg-info-50 text-info-700; }
  .badge-brand { @apply bg-primary-50 text-primary-700; }
  .badge-neutral { @apply bg-neutral-100 text-neutral-600; }

  /* Small uppercase label above titles */
  @utility eyebrow {
    @apply text-[11px] font-semibold uppercase tracking-[0.06em];
  }

  /* ---------- Old classes still used by pages that are not rebuilt yet ---------- */
  @utility text-input {
    @apply w-[350px] h-[45px] rounded-[8px] px-5 py-2.5 border-2 border-neutral-200 bg-neutral-100 focus:border-primary outline-none placeholder-gray-500;
  }
  @utility primary-btn {
    @apply flex w-full items-center justify-center rounded bg-primary-600 text-white h-[45px] gap-3 font-semibold hover:bg-primary-700 hover:cursor-pointer shadow-lg transition-all duration-300 ease-in-out;
  }
  .pageBtn { @apply bg-white border border-primary text-primary rounded-[10px] flex justify-center items-center w-fit h-[40px] px-4 font-semibold cursor-pointer hover:bg-primary hover:text-white; }
  .pageBtnActive { @apply bg-primary border border-primary text-white rounded-[10px] flex justify-center items-center w-fit h-[40px] px-4 font-semibold cursor-pointer; }
  .cflexbox { @apply flex justify-center items-center; }
  .icon-orange { filter: invert(49%) sepia(87%) saturate(2466%) hue-rotate(343deg) brightness(98%) contrast(96%); }
</style>
