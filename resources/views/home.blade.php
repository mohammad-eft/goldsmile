@extends('app.document')
@section('title', 'Gold Smile | وبسایت تخصصی سلامت دهان و دندان')
@section('content')

 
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
            <h2 class="text-2xl font-bold lg:text-[1.45rem]">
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
        <h2 class="text-xl font-bold">رضایت شما، افتخار ماست</h2>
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
          <h2 class="text-lg font-bold">پاسخ به سوالات رایج شما</h2>
          <div id="faqList" class="mt-1 space-y-1"></div>
          <div class="mt-1 text-center"><button id="faqAll" class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none">مشاهده همه سوالات</button></div>
        </section>
        <section id="doctor" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft relative overflow-hidden p-4">
          <div class="sm:pl-[11rem]">
            <p class="inline-block rounded-full bg-[#ffefd6] px-4 text-base font-bold leading-7 text-[#c96f04]">درباره دکتر</p>
            <h2 class="text-lg font-bold">دکتر سارا احمدی</h2>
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
   
   

@endsection