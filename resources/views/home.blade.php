@extends('app.document')
@section('title', 'Gold Smile | وبسایت تخصصی سلامت دهان و دندان')
@section('content')
<!doctype html>
<html lang="fa" dir="rtl" class="scroll-smooth motion-reduce:!scroll-auto lg:[font-size:clamp(16px,1.5625vw,22px)]">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Gold Smile | کلینیک دندانپزشکی گلد اسمایل</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css" />
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <style>
      .soft {
        box-shadow: 0 .25rem 1.25rem rgba(190,140,70,.14);
      }
      .btnShadow {
        box-shadow: 0 .25rem .8rem rgba(238,155,22,.4);
      }
    </style>
    <script>
        let storage = "{{ asset('storage') }}/"
        let imgPath = "{{ asset('image/') }}/"
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
    </script>
  </head>
  <body class="bg-[#fefbf8] text-[#17256b] overflow-x-hidden [&_:focus-visible]:outline [&_:focus-visible]:outline-2 [&_:focus-visible]:outline-offset-2 [&_:focus-visible]:outline-[#c96f04]">
    <div class="relative bg-[radial-gradient(ellipse_at_50%_25%,#fff_0%,#fff4e3_55%,#fdf8f2_100%)] pb-7">
      <i aria-hidden="true" class="absolute pointer-events-none rounded-full bg-[radial-gradient(circle_at_35%_30%,#fff,#fbeedd_65%,transparent_72%)] -right-20 top-10 h-44 w-44"></i
      ><i aria-hidden="true" class="absolute pointer-events-none rounded-full bg-[radial-gradient(circle_at_35%_30%,#fff,#fbeedd_65%,transparent_72%)] right-0 top-48 h-20 w-20"></i
      ><i aria-hidden="true" class="absolute pointer-events-none rounded-full bg-[radial-gradient(circle_at_35%_30%,#fff,#fbeedd_65%,transparent_72%)] right-12 top-64 h-12 w-12"></i>
      <header
        class="relative z-30 mx-auto flex h-[4.1rem] max-w-[64rem] items-center justify-between px-4 lg:px-[3.75rem]"
      >
        <div class="order-2 flex items-center gap-4 lg:order-none">
          <button data-open="search" aria-label="جستجو" class="p-2 text-[#ee9b16]">
            <i data-lucide="search" class="h-5 w-5"></i>
          </button>
          <button data-open="booking" class="min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none hidden sm:inline-flex lg:!px-3 lg:!text-[.6rem]">
            <i data-lucide="calendar-check" class="h-4 w-4"></i>نوبت‌دهی آنلاین
          </button>
          <button
            id="burger"
            aria-label="منو"
            aria-expanded="false"
            aria-controls="nav"
            class="p-2 text-[#ee9b16] lg:hidden"
          >
            <i data-lucide="menu"></i>
          </button>
        </div>
        <nav
          id="nav"
          aria-label="منوی اصلی"
          class="absolute inset-x-3 top-full hidden flex-col gap-1 rounded-2xl bg-white p-4 text-sm shadow-[0_.25rem_1.25rem_rgba(190,140,70,.14)] lg:static lg:flex lg:flex-row lg:items-center lg:gap-4 lg:bg-transparent lg:p-0 lg:text-[.68rem] lg:shadow-none"
        ></nav>
        <a href="#" dir="ltr" class="order-1 flex items-center gap-2 text-[#ee9b16] lg:order-none"
          ><img src="{{ asset('image/logo.webp') }}" alt="" class="[-webkit-mask-image:radial-gradient(closest-side,#000_80%,transparent)] [mask-image:radial-gradient(closest-side,#000_80%,transparent)] h-11 w-12" /><span class="leading-none"
            ><b class="block font-serif text-xl">Gold Smile</b
            ><small class="text-[.65rem]">Dental Health Center</small></span
          ></a
        >
      </header>
      <main>
      <section id="home" aria-label="معرفی" class="relative mx-auto max-w-[64rem] px-4">
        <h1 class="sr-only">کلینیک دندانپزشکی گلد اسمایل</h1>
        <img
          src="{{ asset('image/hero.webp') }}"
          alt="دندان سفید با حلقه طلایی روی سکو"
          class="[-webkit-mask-image:linear-gradient(90deg,transparent,#000_5%,#000_95%,transparent),linear-gradient(transparent,#000_5%,#000_95%,transparent)] [mask-image:linear-gradient(90deg,transparent,#000_5%,#000_95%,transparent),linear-gradient(transparent,#000_5%,#000_95%,transparent)] [-webkit-mask-composite:source-in] [mask-composite:intersect] mx-auto h-auto w-full max-w-[27.5rem] lg:h-[16.75rem]"
        />
        <aside id="side" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft mt-3 p-1.5 lg:absolute lg:left-[2.75rem] lg:top-[1.1rem] lg:mt-0 lg:w-[6.2rem]">
          <button
            id="sideToggle"
            aria-label="باز و بسته کردن منوی خدمات"
            aria-expanded="true"
            class="flex w-full justify-center py-1.5 text-[#ee9b16]"
          >
            <i data-lucide="menu" class="h-4 w-4"></i>
          </button>
          <div id="sideBody"></div>
        </aside>
      </section>
      <section
        aria-label="خدمات"
        id="services"
        class="mx-auto mt-3 grid max-w-[64rem] gap-3 px-4 sm:grid-cols-2 lg:grid-cols-4 lg:px-[3.65rem]"
      ></section>
    </div>
    <div class="mx-auto max-w-[64rem] space-y-5 px-4 pt-5 lg:px-[2.8rem]">
      <section id="about" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft relative grid lg:block lg:h-[14rem]">
        <img
          src="{{ asset('image/clinic.webp') }}"
          alt="اتاق درمان روشن کلینیک با یونیت دندانپزشکی"
          class="order-2 w-full lg:absolute lg:left-0 lg:top-0 lg:h-full lg:w-[26.5rem]"
        />
        <div class="p-4 text-center lg:absolute lg:right-0 lg:w-[31rem] lg:p-0 lg:pl-2 lg:pt-1">
          <div class="lg:pr-8">
            <p class="inline-block rounded-full bg-[#ffefd6] px-4 text-base font-bold leading-7 text-[#c96f04]">چرا گلد اسمایل؟</p>
            <h2 class="text-2xl font-extrabold lg:text-[1.45rem]">
              انتخابی <span class="text-[#ee9b16]">مطمئن</span> برای لبخندی زیباتر
            </h2>
            <p class="mx-auto mt-1 max-w-[23rem] text-xs leading-5 lg:text-[.73rem] lg:leading-[1.1rem]">
              در کلینیک گلد اسمایل، سلامت و زیبایی دندان‌های شما اولویت ماست. با بهره‌گیری از تجهیزات مدرن و تجربه بالا،
              بهترین خدمات دندانپزشکی را در محیطی آرام و بهداشتی ارائه می‌دهیم.
            </p>
          </div>
          <ul id="features" class="mt-2 lg:mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4 lg:px-4"></ul>
          <button data-info="about" class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none mt-2 lg:mt-3 lg:px-7">
            بیشتر بدانید<i data-lucide="arrow-left" class="h-3 w-3"></i>
          </button>
        </div>
      </section>
      <section id="reviews" class="text-center" aria-roledescription="اسلایدر">
        <p class="inline-block rounded-full bg-[#ffefd6] px-4 text-base font-bold leading-7 text-[#c96f04]">نظرات مراجعین</p>
        <h2 class="text-xl font-extrabold">رضایت شما، افتخار ماست</h2>
        <p class="text-xs">با اعتماد شما، لبخندهای زیبایی می‌سازیم.</p>
        <div class="mt-2 flex items-center justify-between gap-2 lg:px-7">
          <button
            data-slide="-1"
            aria-label="نظر قبلی"
            class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none !h-11 !w-11 shrink-0 !px-0 lg:!h-7 lg:!min-h-0 lg:!w-7"
          >
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </button>
          <div id="slides" aria-live="polite" class="grid flex-1 gap-4 sm:grid-cols-2 lg:px-9"></div>
          <button
            data-slide="1"
            aria-label="نظر بعدی"
            class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none !h-11 !w-11 shrink-0 !px-0 lg:!h-7 lg:!min-h-0 lg:!w-7"
          >
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
          </button>
        </div>
      </section>
      <div class="grid items-stretch gap-4 lg:grid-cols-[28rem_1fr] lg:gap-7">
        <section id="faq" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft p-4">
          <p class="inline-block rounded-full bg-[#ffefd6] px-4 text-base font-bold leading-7 text-[#c96f04]">سؤالات متداول</p>
          <h2 class="text-lg font-extrabold">پاسخ به سوالات رایج شما</h2>
          <div id="faqList" class="mt-1 space-y-1"></div>
          <div class="mt-1 text-center"><button id="faqAll" class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none">مشاهده همه سوالات</button></div>
        </section>
        <section id="doctor" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft relative overflow-hidden p-4">
          <div class="sm:pl-[11rem]">
            <p class="inline-block rounded-full bg-[#ffefd6] px-4 text-base font-bold leading-7 text-[#c96f04]">درباره دکتر</p>
            <h2 class="text-lg font-extrabold">دکتر سارا احمدی</h2>
            <p class="text-xs font-bold">متخصص دندانپزشکی زیبایی و ترمیمی</p>
            <p class="mt-1 text-[.72rem] leading-5">
              با سال‌ها تجربه و دانش مورد و در کنار شما هستیم تا بهترین لبخند را تجربه کنید.
            </p>
            <button data-info="doctor" class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none mt-2">
              بیشتر بدانید<i data-lucide="arrow-left" class="h-3 w-3"></i>
            </button>
          </div>
          <img
            src="{{ asset('image/doctor.webp') }}"
            alt="مدل دندان و آینه دندانپزشکی"
            class="[-webkit-mask-image:radial-gradient(closest-side,#000_80%,transparent)] [mask-image:radial-gradient(closest-side,#000_80%,transparent)] mx-auto w-48 sm:absolute sm:bottom-0 sm:left-0 sm:w-[11.5rem]"
          />
        </section>
      </div>
      <section id="newsletter" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft relative flex justify-center px-4 py-2 lg:h-[6.1rem]">
        <img src="{{ asset('image/envelope.webp') }}" alt="" class="[-webkit-mask-image:radial-gradient(closest-side,#000_80%,transparent)] [mask-image:radial-gradient(closest-side,#000_80%,transparent)] absolute right-6 top-2 hidden w-44 md:block" />
        <img src="{{ asset('image/news_tooth.webp') }}" alt="" class="[-webkit-mask-image:radial-gradient(closest-side,#000_80%,transparent)] [mask-image:radial-gradient(closest-side,#000_80%,transparent)] absolute left-6 top-1 hidden w-44 md:block" />
        <form id="newsForm" novalidate class="relative w-full max-w-[19rem] text-center">
          <h2 class="text-xs font-bold">عضویت در خبرنامه</h2>
          <p class="text-[.6rem]">برای دریافت جدیدترین مقالات و تخفیف‌ها عضو شوید.</p>
          <div class="mt-1 flex rounded-full bg-white soft">
            <label for="email" class="sr-only">ایمیل</label
            ><input
              id="email"
              name="email"
              type="email"
              required
              placeholder="ایمیل خود را وارد کنید..."
              class="min-w-0 flex-1 bg-transparent px-4 text-xs"
            /><button class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none !px-7">عضویت</button>
          </div>
          <p role="status" class="msg mt-1 text-[.65rem]"></p>
        </form>
      </section>
    </div>
    </main>
    <footer id="contact" class="relative mt-4 overflow-hidden px-4 pb-16 text-center">
      <svg
        aria-hidden="true"
        viewBox="0 0 1024 130"
        preserveAspectRatio="none"
        class="pointer-events-none absolute inset-x-0 bottom-8 h-32 w-full"
        fill="none"
        stroke="#edb14f"
        stroke-width="1.5"
      >
        <path
          d="M0 5C60 40 40 100 210 120M0 30C40 90 110 110 240 122M1024 5C965 40 985 100 815 120M1024 30C985 90 915 110 785 122"
          opacity=".65"
        />
      </svg>
      <div
        class="relative mx-auto grid max-w-[56rem] gap-6 lg:left-5 text-xs sm:grid-cols-[1.4fr_1fr_1fr] sm:divide-x sm:divide-x-reverse sm:divide-orange-100"
      >
        <div class="self-center">
          <p dir="ltr" class="flex items-center justify-center gap-2 text-[#ee9b16]">
            <img src="{{ asset('image/logo.webp') }}" alt="" class="[-webkit-mask-image:radial-gradient(closest-side,#000_80%,transparent)] [mask-image:radial-gradient(closest-side,#000_80%,transparent)] h-12" /><span class="leading-none"
              ><b class="block font-serif text-2xl">Gold Smile</b><small>Dental Health Center</small></span
            >
          </p>
          <p class="mt-3 text-sm">لبخندی سالم، زندگی سالم‌تر</p>
        </div>
        <nav aria-label="خدمات ما">
          <h2 class="mb-1 font-bold">خدمات ما</h2>
          <ul id="footServices" class="leading-[1.4rem]"></ul>
        </nav>
        <address class="not-italic leading-[1.4rem]">
          <h2 class="mb-1 font-bold">تماس با ما</h2>
          <a class="flex flex-row-reverse justify-center gap-3" href="tel:+982112345678"
            ><i data-lucide="phone" class="w-3"></i><span dir="ltr">021-12345678</span></a
          >
          <p class="flex flex-row-reverse justify-center gap-3">
            <i data-lucide="map-pin" class="w-3"></i>تهران، سعادت‌آباد
          </p>
          <a class="flex flex-row-reverse justify-center gap-3" href="mailto:info@goldsmile.ir"
            ><i data-lucide="mail" class="w-3"></i>info@goldsmile.ir</a
          >
          <div id="social" dir="ltr" class="mt-2 flex justify-center gap-4"></div>
        </address>
      </div>
      <p class="relative mx-auto mt-4 max-w-[42rem] border-t border-orange-100 pt-3 text-[.68rem]">
        2025 تمامی حقوق محفوظ است. کلینیک دندانپزشکی گلد اسمایل
      </p>
    </footer>
    <dialog
      id="modal"
      aria-labelledby="modalTitle"
      class="w-[min(92vw,24rem)] rounded-3xl p-5 text-[#17256b] soft backdrop:bg-[#17256b]/40 absolute top-1/2 -translate-y-1/2 right-1/2 translate-x-1/2"
    >
      <div class="flex items-center justify-between">
        <h2 id="modalTitle" class="font-bold"></h2>
        <button id="close" aria-label="بستن" class="p-2"><i data-lucide="x"></i></button>
      </div>
      <div id="modalBody" class="mt-3 text-sm leading-7"></div>
    </dialog>
    <script src="{{ asset('js/lucide.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
  </body>
</html>
@endsection