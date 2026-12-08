<!-- Icon on title bar on the web Browser -->
<link rel="shortcut icon" href="./assets/icon.png" type="image/x-icon">
<!-- TailwindCSS v4 CDN -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<!-- Flowbite
<link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" /> -->


<style type="text/tailwindcss">
  @theme {

    /* Overwrite */
    --radius: 8px;

    /* Custom */
    --color-primary: #F65A11;
    --color-secondary: #6A6D69;
    --color-body: #1C1C1C;   /* Nomral text color */
    --color-body-light: #ffffff; /* Light text color */
    --color-background: #F6F6F6; /* Background color */
    --color-border: #D9D9D9;
    --color-section-bg: #ffffff;
    --color-error: #D30000;
    --color-sucess-green: #08B10E;
    --color-mypink: #C7007E;
    --color-myLightBlue: #007994; 


    --font-sans: "Poppins", "Open Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI",
                 Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji",
                 "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
  }

  @layer base {
    body { @apply font-sans text-[14px] text-[--color-body] bg-[--color-background];}
    h2   { @apply text-4xl font-semibold; }
    h3   { @apply text-3xl font-semibold; }
    small { @apply text-xs; }
    /* Removed global div styling that was forcing small fonts */

    .pageBtn{
      @apply bg-white border border-primary text-primary rounded-[10px] flex justify-center items-center w-fit h-[40px] px-4 font-semibold cursor-pointer hover:bg-primary hover:text-white;
    }

    .pageBtnActive{
      @apply bg-primary border border-primary text-white rounded-[10px] flex justify-center items-center w-fit h-[40px] px-4 font-semibold cursor-pointer;
    }

    .cflexbox{
      @apply flex justify-center items-center
    }

    .icon-orange {
        filter: invert(49%) sepia(87%) saturate(2466%) hue-rotate(343deg) brightness(98%) contrast(96%);
    }
  }


  @utility text-input {
    @apply w-[350px] h-[45px] rounded-[8px] px-5 py-2.5 border-2 border-[#D9D9D9] bg-neutral-100 focus:border-primary outline-none placeholder-gray-500; 
  }

  @utility primary-btn{
    @apply flex w-full items-center justify-center rounded bg-primary text-white h-[45px] gap-3 font-semibold hover:bg-primary/75 hover:cursor-pointer shadow-lg transition-all duration-300 ease-in-out hover:scale-95;
  }
</style>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Include Database Connection -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' .'database/DBConnection.php' ?>

<!-- Include Email Sending Functionality -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' .'email/sending.php' ?>
