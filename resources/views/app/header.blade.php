<!doctype html>
<html lang="fa" dir="rtl"
    class="scroll-smooth motion-reduce:!scroll-auto lg:[font-size:clamp(16px,1.5625vw,22px)]">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Gold Smile | کلینیک دندانپزشکی گلد اسمایل</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css" />
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <style>
        .soft {
            box-shadow: 0 .25rem 1.25rem rgba(190, 140, 70, .14);
        }

        .btnShadow {
            box-shadow: 0 .25rem .8rem rgba(238, 155, 22, .4);
        }
    </style>
    <script>
        let storage = "{{ asset('storage') }}/"
        let imgPath = "{{ asset('image/') }}/"
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
    </script>
</head>

<body
    class="bg-[#fefbf8] text-[#17256b] overflow-x-hidden [&_:focus-visible]:outline [&_:focus-visible]:outline-2 [&_:focus-visible]:outline-offset-2 [&_:focus-visible]:outline-[#c96f04]">
    <div class="relative bg-[radial-gradient(ellipse_at_50%_25%,#fff_0%,#fff4e3_55%,#fdf8f2_100%)] pb-7">
        <i aria-hidden="true"
            class="absolute pointer-events-none rounded-full bg-[radial-gradient(circle_at_35%_30%,#fff,#fbeedd_65%,transparent_72%)] -right-20 top-10 h-44 w-44"></i>
        <i aria-hidden="true"
            class="absolute pointer-events-none rounded-full bg-[radial-gradient(circle_at_35%_30%,#fff,#fbeedd_65%,transparent_72%)] right-0 top-48 h-20 w-20"></i>
        <i aria-hidden="true"
            class="absolute pointer-events-none rounded-full bg-[radial-gradient(circle_at_35%_30%,#fff,#fbeedd_65%,transparent_72%)] right-12 top-64 h-12 w-12"></i>
        <header
            class="relative z-30 mx-auto flex h-[4.1rem] max-w-[64rem] items-center justify-between px-4 lg:px-[3.75rem]">
            <button id="burger" aria-label="منو" aria-expanded="false" aria-controls="nav"
                    class="p-2 text-[#ee9b16] lg:hidden">
                    <i data-lucide="menu"></i>
                </button>
            <a href="#" dir="ltr" class="order-1 flex items-center gap-2 text-[#ee9b16] lg:order-none"><img
                    src="{{ asset('image/logo.webp') }}" alt=""
                    class="[-webkit-mask-image:radial-gradient(closest-side,#000_80%,transparent)] [mask-image:radial-gradient(closest-side,#000_80%,transparent)] h-11 w-12" /><span
                    class="leading-none"><b class="block font-serif text-xl">Gold Smile</b><small
                        class="text-[.65rem]">Dental Health Center</small></span></a>
            <nav id="nav" aria-label="منوی اصلی"
                class="absolute inset-x-3 top-full hidden flex-col gap-1 rounded-2xl bg-white p-4 text-sm shadow-[0_.25rem_1.25rem_rgba(190,140,70,.14)] lg:static lg:flex lg:flex-row lg:items-center lg:gap-4 lg:bg-transparent lg:p-0 lg:text-[.68rem] lg:shadow-none">
            </nav>
            <div class="order-2 flex items-center gap-4 lg:order-none">
               
                {{-- <button data-open="booking"
                    class="min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none hidden sm:inline-flex lg:!px-3 lg:!text-[.6rem]">
                    <i data-lucide="calendar-check" class="h-4 w-4"></i>نوبت‌دهی آنلاین
                </button> --}}
                <a href="{{ route('dashboard') }}"
                    class="min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none hidden sm:inline-flex lg:!px-3 lg:!text-[.6rem]">
                    ورود به فرم ادمین
                </a>
                
                {{-- <button id="burger" class="hidden" aria-label="منو" aria-expanded="false" aria-controls="nav"
                    class="p-2 text-[#ee9b16] lg:hidden">
                    <i data-lucide="menu"></i>
                </button> --}}
                <button data-open="search" aria-label="جستجو" class="p-2 text-[#ee9b16]">
                    <i data-lucide="search" class="h-5 w-5"></i>
                </button>
                <a href="{{ route('dashboard') }}"
                    class="min-h-[2.75rem] !flex items-center justify-center lg:!hidden gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none sm:inline-flex lg:!px-3 lg:!text-[.6rem]">
                    ورود به فرم ادمین
                </a>
            </div>
           
            
        </header>
