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