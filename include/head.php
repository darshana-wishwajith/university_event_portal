<!-- TailwindCSS v4 CDN -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<style type="text/tailwindcss">
  @theme {

    /* Overwrite */
    --radius: 8px;

    /* Custom */
    --color-primary: #F65A11;
    --color-secondary: #6A6D69;
    --color-body: #1C1C1C;

    --font-sans: "Open Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI",
                 Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji",
                 "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
  }

  @layer base {
    body { @apply font-sans text-[15px] text-[--color-body]; }
    h2   { @apply text-4xl font-semibold; }
    h3   { @apply text-3xl font-semibold; }
  }


  @utility text-input {
    @apply w-[350px] h-[45px] rounded-[8px] px-5 py-2.5 border-2
           border-[#D9D9D9] bg-neutral-100 focus:border-primary outline-none;
  }

  @utility primary-btn{
    @apply flex items-center justify-center rounded bg-primary text-white w-[350px] h-[45px] gap-3 font-semibold hover:bg-primary/50 hover:cursor-pointer;
  }


</style>
