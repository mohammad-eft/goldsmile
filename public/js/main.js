'use strict';

// آدرس‌های API را اینجا قرار دهید. تا وقتی خالی‌اند چیزی ارسال نمی‌شود.
const API = {
    booking: '',
    newsletter: ''
};

/* ---------- توابع کمکی ---------- */

// اولین المانی را که با selector جور است پیدا می‌کند
function findOne(selector, parent = document) {
    return parent.querySelector(selector);
}

// همهٔ المان‌های جور با selector را به صورت آرایه برمی‌گرداند
function findAll(selector, parent = document) {
    return Array.from(parent.querySelectorAll(selector));
}

// کد HTML یک آیکون را می‌سازد
function icon(name, classes = 'h-4 w-4') {
    // آیکون دندان در کتابخانه نیست، پس خودمان SVG آن را می‌نویسیم
    if (name === 'tooth') {
        return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true" class="${classes} shrink-0"><path d="M7 3c2 0 3 1 5 1s3-1 5-1c3 0 4 3 3 7s-2 4-2 7-1 4-2 4c-2 0-1-6-4-6s-2 6-4 6c-1 0-2-1-2-4s-1-3-2-7 0-7 3-7Z"/></svg>`;
    }
    return `<i data-lucide="${name}" class="${classes} shrink-0"></i>`;
}

// تگ‌های <i data-lucide> را به آیکون واقعی تبدیل می‌کند
function drawIcons() {
    if (window.lucide) {
        lucide.createIcons();
    }
}

/* ---------- داده‌ها ---------- */

// هر خدمت: [شناسه، عنوان، توضیح کارت، متن جایگزین عکس، توضیح پنجره]
const services = [
    ['kids', 'دندانپزشکی کودکان', 'مراقبت از لبخند کودک شما', 'کودک خندان', 'معاینه و درمان دندان کودکان در محیطی آرام.'],
    ['whitening', 'بلیچینگ دندان', 'سفیدی درخشان و طبیعی', 'لبخند با دندان‌های سفید', 'روشن‌کردن رنگ دندان‌ها زیر نظر دندانپزشک.'],
    ['ortho', 'ارتودنسی', 'لبخندی صاف و منظم', 'مدل دندان با براکت', 'مرتب‌کردن دندان‌ها و اصلاح فک.'],
    ['implant', 'ایمپلنت دندان', 'با کارگیری لبخند با ماندگاری بالا', 'مدل ایمپلنت دندان', 'جایگزینی دندان ازدست‌رفته با پایه ایمپلنت.']
];

// عکس‌های گالری
const galleryNames = ['clinic', 'whitening', 'kids', 'ortho'];
let galleryHtml = '<div class="grid grid-cols-2 gap-2">';
for (const imageName of galleryNames) {
    galleryHtml += `<img src="${imgPath+imageName}.webp" alt="" class="h-24 w-full rounded-xl object-cover">`;
}
galleryHtml += '</div>';

// متن پنجره‌ها: [عنوان، محتوا]
const info = {
    about: ['چرا گلد اسمایل؟', 'تجهیزات مدرن، تیم متخصص و مشاوره صادقانه در محیطی آرام.'],
    doctor: ['دکتر سارا احمدی', 'متخصص دندانپزشکی زیبایی و ترمیمی. برای مشاوره نوبت بگیرید.'],
    gallery: ['گالری تصاویر', galleryHtml],
    articles: ['آموزش و مقالات', 'مقالات به‌زودی منتشر می‌شوند.']
};

/* ---------- منوی اصلی ---------- */

// یک گزینهٔ منو: اگر آدرس با # شروع شود لینک است، وگرنه دکمه
function makeMenuItem(title, target, classes) {
    if (target && target[0] === '#') {
        return `<a href="${target}" class="${classes}">${title}</a>`;
    }
    return `<button data-info="${target}" class="${classes}">${title}</button>`;
}

// زیرمنوی «خدمات» از روی لیست خدمات ساخته می‌شود
const serviceLinks = [];
for (const service of services) {
    serviceLinks.push([service[1], '#' + service[0]]);
}

// هر گزینه: [عنوان، آدرس، زیرمنو]
const menu = [
    ['صفحه اصلی', '#home'],
    ['خدمات', '#services', serviceLinks],
    ['درباره ما', '#about'],
    ['آموزش و مقالات', null, [['سؤالات متداول', '#faq'], ['مقالات', 'articles']]],
    ['گالری تصاویر', 'gallery'],
    ['تماس با ما', '#contact']
];

let menuHtml = '';
for (let i = 0; i < menu.length; i++) {
    const title = menu[i][0];
    const target = menu[i][1];
    const subItems = menu[i][2];

    // گزینهٔ اول (صفحه اصلی) استایل «فعال» دارد
    let extraClasses = '';
    if (i === 0) {
        extraClasses = 'border-b border-[#ee9b16] text-[#c96f04] font-bold';
    }
    const classes = `py-2 hover:text-[#c96f04] ${extraClasses}`;

    // گزینهٔ بدون زیرمنو
    if (!subItems) {
        menuHtml += makeMenuItem(title, target, classes + ' text-right');
        continue;
    }

    // عنوان گزینهٔ دارای زیرمنو
    let titleHtml = `<span class="py-2">${title}</span>`;
    if (target) {
        titleHtml = makeMenuItem(title, target, classes);
    }

    let subHtml = '';
    for (const subItem of subItems) {
        subHtml += makeMenuItem(subItem[0], subItem[1], 'p-2 text-right hover:text-[#c96f04]');
    }

    menuHtml +=
        '<div class="relative">' +
        '<div class="flex items-center gap-1">' +
        titleHtml +
        `<button data-sub aria-expanded="false" aria-label="زیرمنوی ${title}" class="p-2 text-[#ee9b16] lg:p-0">${icon('chevron-down', 'h-3 w-3')}</button>` +
        '</div>' +
        `<div class="sub hidden flex-col rounded-xl bg-white p-2 lg:absolute lg:right-0 lg:top-full lg:w-44 lg:shadow-[0_.25rem_1.25rem_rgba(190,140,70,.14)]">${subHtml}</div>` +
        '</div>';
}
findOne('#nav').innerHTML = menuHtml;

/* ---------- منوی کناری ---------- */

// هر گزینه: [آیکون، عنوان، شناسهٔ خدمت]
const sideItems = [
    ['gem', 'زیبایی و ترمیم', 'whitening'],
    ['tooth', 'ایمپلنت پیشرفته', 'implant'],
    ['smile-plus', 'ارتودنسی مدرن', 'ortho'],
    ['tooth', 'خدمات عمومی', 'kids']
];

let sideHtml = '';
for (let i = 0; i < sideItems.length; i++) {
    const iconName = sideItems[i][0];
    const title = sideItems[i][1];
    const id = sideItems[i][2];

    let activeClasses = '';
    if (i === 0) {
        activeClasses = 'bg-[#fff6e8] text-[#c96f04]';
    }

    sideHtml +=
        `<a href="#${id}" data-tab class="flex min-h-[2.75rem] items-center gap-1.5 flex-row-reverse justify-end whitespace-nowrap rounded-xl px-1.5 text-xs lg:min-h-[1.75rem] lg:text-[.54rem] ${activeClasses}">` +
        `<span class="text-[#ee9b16]">${icon(iconName, 'h-3.5 w-3.5')}</span>` +
        `<span class="flex-1 text-right">${title}</span>` +
        '</a>';
}

// اطلاعات تماس پایین منوی کناری
sideHtml +=
    '<div class="mt-2 space-y-2 border-t border-orange-100 p-1.5 text-[.65rem] lg:text-[.5rem]">' +
    `<a href="tel:+982112345678" class="flex flex-row-reverse justify-end gap-2 whitespace-nowrap">${icon('phone', 'h-3 w-3 text-[#ee9b16]')}<span dir="ltr">021-12345678</span></a>` +
    `<p class="flex flex-row-reverse justify-end gap-2 whitespace-nowrap">${icon('map-pin', 'h-3 w-3 text-[#ee9b16]')}تهران، سعادت‌آباد</p>` +
    `<button data-open="booking" class="flex flex-row-reverse justify-end gap-2 whitespace-nowrap">${icon('headphones', 'h-3 w-3 text-[#ee9b16]')}پشتیبانی آنلاین</button>` +
    '</div>';
findOne('#sideBody').innerHTML = sideHtml;

/* ---------- کارت‌های خدمات ---------- */

let cardsHtml = '';
for (const service of services) {
    const id = service[0];
    const title = service[1];
    const description = service[2];
    const imageAlt = service[3];

    cardsHtml +=
        `<article id="${id}" class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft relative h-[6.5rem] overflow-hidden p-3 text-right">` +
        `<img src="${imgPath+id}.webp" alt="${imageAlt}" class="absolute bottom-0 left-0 h-full w-[44%] object-cover [mask-image:linear-gradient(to_right,#000_70%,transparent)]">` +
        '<div class="relative mr-0 flex h-full w-[62%] flex-col items-start justify-between">' +
        '<div class="w-full">' +
        `<h2 class="text-xs font-bold">${title}</h2>` +
        `<p class="mt-1 text-[.55rem] leading-4">${description}</p>` +
        '</div>' +
        `<button data-info="${id}" class="mr-4 flex min-h-[1.75rem] items-center gap-2 text-[.6rem] font-bold text-[#c96f04]">` +
        `<span class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none !min-h-0 !h-5 !w-5 !px-0">${icon('arrow-right', 'h-3 w-3')}</span>مشاهده بیشتر` +
        '</button>' +
        '</div>' +
        '</article>';
}
findOne('#services').innerHTML = cardsHtml;

/* ---------- ویژگی‌های کلینیک ---------- */

// هر ویژگی: [آیکون، خط اول، خط دوم]
const features = [
    ['shield-check', 'تضمین کیفیت', 'خدمات'],
    ['tooth', 'تجهیزات', 'مدرن'],
    ['users', 'تیم حرفه‌ای', 'و متخصص'],
    ['heart', 'مشاوره صادقانه', 'و دلسوزانه']
];

let featuresHtml = '';
for (const feature of features) {
    featuresHtml +=
        '<li class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft flex flex-col items-center !rounded-xl py-1 text-[.6rem] font-bold leading-4">' +
        `<span class="text-[#ee9b16]">${icon(feature[0], 'h-5 w-5')}</span>` +
        `<span>${feature[1]}</span>` +
        `<span>${feature[2]}</span>` +
        '</li>';
}
findOne('#features').innerHTML = featuresHtml;

/* ---------- اسلایدر نظرات ---------- */

// هر نظر: [نام، متن]
const reviews = [
    ['علی حسینی', 'همه چیز عالی بود.'],
    ['میترا رضایی', 'تجربه فوق‌العاده‌ای بود.<br>بسیار حرفه‌ای و نتیجه کار عالی بود.']
];
let currentReview = 0;

// step: عدد 1 یعنی بعدی، -1 یعنی قبلی، 0 یعنی فقط نمایش
function showSlide(step = 0) {
    // باقیمانده (%) باعث می‌شود بعد از آخرین نظر دوباره به اول برگردیم
    currentReview = (currentReview + step + reviews.length) % reviews.length;

    let slidesHtml = '';
    for (let i = 0; i < reviews.length; i++) {
        const review = reviews[(currentReview + i) % reviews.length];
        const name = review[0];
        const text = review[1];

        // در موبایل فقط کارت اول دیده می‌شود
        let displayClasses = 'flex';
        if (i > 0) {
            displayClasses = 'hidden sm:flex';
        }

        slidesHtml +=
            `<figure class="rounded-[1.4rem] border border-white bg-gradient-to-br from-white to-[#fff8ef] soft min-h-[5.5rem] flex-row-reverse justify-end gap-10 px-5 py-3 text-right lg:pr-16 ${displayClasses}">` +
            '<div>' +
            `<figcaption class="text-xs font-bold">${name}</figcaption>` +
            '<p class="text-xs tracking-wider text-[#ee9b16]" aria-label="۵ از ۵">★★★★★</p>' +
            `<blockquote class="mt-1 text-[.62rem] leading-4">${text}</blockquote>` +
            '</div>' +
            '<span aria-hidden="true" class="font-serif text-5xl text-[#ee9b16]">”</span>' +
            '</figure>';
    }
    findOne('#slides').innerHTML = slidesHtml;
}
showSlide();

/* ---------- سؤالات متداول (پاسخ‌ها متن نمونه‌اند) ---------- */

// هر مورد: [سؤال، پاسخ]
const faqs = [
    ['آیا ایمپلنت درد دارد؟', 'معمولاً با بی‌حسی موضعی انجام می‌شود؛ ناراحتی بعد از آن را پزشک مدیریت می‌کند.'],
    ['مدت زمان درمان ارتودنسی چقدر است؟', 'به وضعیت دندان‌ها بستگی دارد و اغلب بین یک تا سه سال است.'],
    ['هزینه خدمات دندانپزشکی چقدر است؟', 'هزینه پس از معاینه و تعیین طرح درمان اعلام می‌شود.']
];

let faqHtml = '';
for (let i = 0; i < faqs.length; i++) {
    const question = faqs[i][0];
    const answer = faqs[i][1];

    faqHtml +=
        '<div class="rounded-2xl bg-white soft">' +
        `<button data-faq aria-expanded="false" aria-controls="a${i}" class="flex min-h-[2.75rem] w-full items-center justify-between px-3 text-right text-[.68rem] lg:min-h-[1.55rem]">` +
        `${question}<span class="text-[#ee9b16] transition motion-reduce:!transition-none">${icon('chevron-down', 'h-3 w-3')}</span>` +
        '</button>' +
        `<p id="a${i}" hidden class="px-3 pb-2 text-[.68rem] leading-5">${answer}</p>` +
        '</div>';
}
findOne('#faqList').innerHTML = faqHtml;

// باز یا بسته کردن یک سؤال
function setFaq(button, isOpen) {
    const answer = button.nextElementSibling;
    const arrow = button.lastElementChild;

    button.setAttribute('aria-expanded', isOpen);
    answer.hidden = !isOpen;
    arrow.classList.toggle('rotate-180', isOpen);
}

/* ---------- فوتر ---------- */

const footerServices = [
    ['ایمپلنت', 'implant'],
    ['ارتودنسی', 'ortho'],
    ['زیبایی و ترمیم', 'whitening'],
    ['خدمات عمومی', 'kids']
];

let footerHtml = '';
for (const item of footerServices) {
    footerHtml += `<li><a href="#${item[1]}">${item[0]}</a></li>`;
}
findOne('#footServices').innerHTML = footerHtml;

// نشانی صفحات اجتماعی را جایگزین کنید. هر مورد: [آیکون، برچسب، آدرس]
const socialLinks = [
    ['instagram', 'اینستاگرام', 'https://instagram.com'],
    ['send', 'تلگرام', 'https://t.me'],
    ['youtube', 'یوتیوب', 'https://youtube.com'],
    ['cross', 'مشاوره', '#doctor']
];

let socialHtml = '';
for (const item of socialLinks) {
    socialHtml += `<a href="${item[2]}" aria-label="${item[1]}" class="p-1">${icon(item[0])}</a>`;
}
findOne('#social').innerHTML = socialHtml;

/* ---------- پنجره‌ها (Modal) ---------- */

// یک فیلد فرم می‌سازد
function makeField(name, label, type = 'text') {
    return `<label class="mb-2 block">${label}<input name="${name}" type="${type}" required class="w-full rounded-xl border border-orange-200 px-3 py-1"></label>`;
}

// پنجره را با عنوان و محتوای داده‌شده باز می‌کند
function openModal(title, body) {
    findOne('#modalTitle').textContent = title;
    findOne('#modalBody').innerHTML = body;
    drawIcons();

    const modal = findOne('#modal');
    if (!modal.open) {
        modal.showModal();
    }
}

function openBooking() {
    const formHtml =
        '<form id="bookForm" novalidate>' +
        makeField('name', 'نام و نام خانوادگی') +
        makeField('phone', 'شماره موبایل', 'tel') +
        makeField('date', 'تاریخ پیشنهادی', 'date') +
        '<button class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none w-full">ثبت درخواست</button>' +
        '<p role="status" class="msg"></p>' +
        '</form>';
    openModal('نوبت‌دهی آنلاین', formHtml);
}

function openSearch() {
    openModal('جستجو', '<input id="q" type="search" aria-label="عبارت جستجو" placeholder="مثلاً ایمپلنت" class="w-full rounded-xl border border-orange-200 px-3 py-2"><ul id="results" class="mt-2"></ul>');

    // فهرست جستجو. هر مورد: [متن قابل جستجو، عنوان نتیجه، شناسهٔ بخش]
    const searchList = [];
    for (const service of services) {
        searchList.push([service[1] + ' ' + service[4], service[1], service[0]]);
    }
    for (const faq of faqs) {
        searchList.push([faq.join(' '), faq[0], 'faq']);
    }
    searchList.push(['دکتر سارا احمدی', 'درباره دکتر', 'doctor']);
    searchList.push(['خبرنامه', 'خبرنامه', 'newsletter']);
    searchList.push(['تماس آدرس تلفن', 'تماس با ما', 'contact']);

    const searchInput = findOne('#q');

    // با هر بار تایپ، نتایج دوباره ساخته می‌شوند
    searchInput.oninput = function (event) {
        const query = event.target.value.trim();

        let resultsHtml = '';
        for (const item of searchList) {
            if (query && item[0].includes(query)) {
                resultsHtml += `<li><a href="#${item[2]}" data-close class="block py-1 hover:text-[#c96f04]">${item[1]}</a></li>`;
            }
        }
        if (resultsHtml === '' && query) {
            resultsHtml = '<li>نتیجه‌ای پیدا نشد.</li>';
        }
        findOne('#results').innerHTML = resultsHtml;
    };

    searchInput.focus();
}

/* ---------- فرم‌ها ---------- */

// رقم‌های فارسی را به انگلیسی تبدیل می‌کند
function toEnglishDigits(text) {
    return text.replace(/[۰-۹]/g, function (digit) {
        return '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit);
    });
}

// آیا مقدار این فیلد اشتباه است؟
function isBadInput(input) {
    if (!input.value.trim()) {
        return true;
    }
    if (!input.checkValidity()) {
        return true;
    }
    if (input.name === 'phone') {
        // موبایل باید با 09 شروع شود و 11 رقم باشد
        const phonePattern = /^09\d{9}$/;
        return !phonePattern.test(toEnglishDigits(input.value));
    }
    return false;
}

async function submitForm(form, url) {
    const message = findOne('.msg', form);
    const data = Object.fromEntries(new FormData(form));

    // اولین فیلد اشتباه را پیدا می‌کنیم
    const badInput = findAll('input', form).find(isBadInput);
    if (badInput) {
        message.textContent = 'لطفاً همه فیلدها را درست وارد کنید (موبایل: ۱۱ رقم با ۰۹).';
        badInput.focus();
        return;
    }

    // اگر آدرس API خالی باشد چیزی ارسال نمی‌شود
    if (!url) {
        message.textContent = 'اطلاعات معتبر است، اما هنوز به سرور وصل نیست و ارسال نشد.';
        return;
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        if (!response.ok) {
            throw 0; // پاسخ ناموفق؛ می‌رویم به catch
        }
        message.textContent = 'ثبت شد.';
        form.reset();
    } catch {
        message.textContent = 'ارسال نشد. دوباره تلاش کنید.';
    }
}

/* ---------- منو در موبایل و زیرمنوها ---------- */

function toggleMenu(isOpen) {
    const nav = findOne('#nav');
    nav.classList.toggle('hidden', !isOpen);
    nav.classList.toggle('flex', isOpen);
    findOne('#burger').setAttribute('aria-expanded', isOpen);
}

// باز یا بسته کردن زیرمنوی یک دکمه
function setSubMenu(button, isOpen) {
    const subMenu = button.parentElement.nextElementSibling;
    button.setAttribute('aria-expanded', isOpen);
    subMenu.classList.toggle('hidden', !isOpen);
    subMenu.classList.toggle('flex', isOpen);
}

// همهٔ زیرمنوها را می‌بندد، به جز دکمه‌ای که داده شده
function closeSubMenus(exceptButton) {
    for (const button of findAll('[data-sub]')) {
        if (button !== exceptButton) {
            setSubMenu(button, false);
        }
    }
}

/* ---------- رویدادها ---------- */

// یک شنوندهٔ کلیک برای کل صفحه
document.addEventListener('click', function (event) {
    // نزدیک‌ترین لینک یا دکمه‌ای که روی آن کلیک شده
    const target = event.target.closest('a,button');
    closeSubMenus(target);
    if (!target) {
        return;
    }

    // دکمهٔ همبرگری
    if (target.id === 'burger') {
        const isOpen = target.getAttribute('aria-expanded') === 'true';
        toggleMenu(!isOpen);
    }

    // دکمهٔ زیرمنو، یا انتخاب یک گزینه از منو
    if (target.matches('[data-sub]')) {
        const isOpen = target.getAttribute('aria-expanded') === 'true';
        setSubMenu(target, !isOpen);
    } else if (target.closest('#nav')) {
        toggleMenu(false);
    }

    // دکمه‌های جستجو و نوبت‌دهی
    if (target.dataset.open) {
        if (target.dataset.open === 'search') {
            openSearch();
        } else {
            openBooking();
        }
    }

    // دکمه‌های «بیشتر بدانید» و مشابه آن
    if (target.dataset.info) {
        const key = target.dataset.info;
        const service = services.find(function (item) {
            return item[0] === key;
        });

        if (service) {
            openModal(service[1], `<p>${service[4]}</p><button data-open="booking" class="inline-flex min-h-[2.75rem] items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#fbc047] to-[#ea9210] px-5 text-xs font-bold text-white btnShadow transition hover:brightness-105 lg:min-h-[1.8rem] motion-reduce:!transition-none mt-3">رزرو نوبت</button>`);
        } else {
            openModal(info[key][0], info[key][1]);
        }
    }

    // دکمه‌های اسلایدر
    if (target.dataset.slide) {
        showSlide(Number(target.dataset.slide));
    }

    // کلیک روی یک سؤال
    if (target.matches('[data-faq]')) {
        const isOpen = target.getAttribute('aria-expanded') === 'true';
        setFaq(target, !isOpen);
    }

    // دکمهٔ «مشاهده همه سوالات»
    if (target.id === 'faqAll') {
        const questions = findAll('[data-faq]');

        // اگر حتی یک سؤال بسته باشد، همه را باز می‌کنیم
        const shouldOpen = questions.some(function (button) {
            return button.getAttribute('aria-expanded') !== 'true';
        });
        for (const button of questions) {
            setFaq(button, shouldOpen);
        }

        if (shouldOpen) {
            target.textContent = 'بستن پاسخ‌ها';
        } else {
            target.textContent = 'مشاهده همه سوالات';
        }
    }

    // باز و بسته کردن منوی کناری
    if (target.id === 'sideToggle') {
        const sideBody = findOne('#sideBody');
        sideBody.hidden = !sideBody.hidden;
        target.setAttribute('aria-expanded', !sideBody.hidden);
    }

    // مشخص کردن گزینهٔ انتخاب‌شده در منوی کناری
    if (target.matches('[data-tab]')) {
        for (const tab of findAll('[data-tab]')) {
            tab.classList.toggle('bg-[#fff6e8]', tab === target);
            tab.classList.toggle('text-[#c96f04]', tab === target);
        }
    }

    // بستن پنجره
    if (target.id === 'close' || target.matches('[data-close]')) {
        findOne('#modal').close();
    }
});

// ارسال فرم‌ها (نوبت‌دهی و خبرنامه)
document.addEventListener('submit', function (event) {
    event.preventDefault(); // جلوی رفرش صفحه را می‌گیرد

    let url = API.newsletter;
    if (event.target.id === 'bookForm') {
        url = API.booking;
    }
    submitForm(event.target, url);
});

// کلید Escape منوها را می‌بندد
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        toggleMenu(false);
        closeSubMenus();
    }
});

// در صفحه‌های کوچک، منوی کناری از ابتدا بسته است
if (matchMedia('(max-width:1023px)').matches) {
    findOne('#sideBody').hidden = true;
    findOne('#sideToggle').setAttribute('aria-expanded', false);
}
drawIcons();