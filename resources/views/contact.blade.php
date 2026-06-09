@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- عنوان اصلی صفحه --}}
    <h1 class="text-center mb-5 display-4 text-primary-custom">درباره شرکت [نام شرکت شما]</h1>

    {{-- بخش معرفی و ماموریت --}}
    <div class="row align-items-center mb-5">
        <div class="col-md-7 mb-4 mb-md-0">
            <h2 class="h3 mb-3 text-primary-custom">معرفی و ماموریت</h2>
            <p class="lead">
                شرکت [نام شرکت شما] با هدف ارائه راهکارهای نوآورانه و خدمات پیشرو در صنعت [نام صنعت شما] تاسیس شده است.
                ماموریت اصلی ما، کمک به رشد و موفقیت کسب‌وکار مشتریان از طریق ارائه محصولاتی با کیفیت بالا، خدمات پشتیبانی قوی و تجربه کاربری متمایز است.
            </p>
            <p>
                ما به ارزش‌هایی چون تعهد به کیفیت، صداقت حرفه‌ای، و رضایت مشتری پایبند هستیم و باور داریم که با تکیه بر تخصص تیم خود و بهره‌گیری از فناوری‌های روز، می‌توانیم بهترین نتایج را برای شرکای تجاری خود رقم بزنیم.
            </p>
        </div>
        {{-- بخش تصویر شرکت --}}
        <div class="col-md-5 text-center">
            <img src="{{ asset('images/company_profile.jpg') }}" alt="معرفی شرکت" class="img-fluid rounded shadow-lg" style="max-height: 350px;">
        </div>
    </div>

    <hr class="my-5 border-primary-custom">

    {{-- بخش تیم ما (معرفی کارآموز/خودت) --}}
    <div class="row justify-content-center align-items-center mb-5">
        <div class="col-md-5 text-center mb-4 mb-md-0">
            {{-- تصویر خودت --}}
            <img src="{{ asset('images/amirhossein_norouzi.jpg') }}" alt="امیرحسین نوروزی" class="img-fluid rounded-circle shadow-lg" style="max-height: 250px; max-width: 250px; object-fit: cover;">
        </div>
        <div class="col-md-7">
            <h2 class="h3 mb-3 text-primary-custom">معرفی تیم</h2>
            <h3 class="fw-normal">امیرحسین نوروزی - کارآموز توسعه وب</h3>
            <p class="lead">دانشجوی رشته کامپیوتر با علاقه وافر به توسعه نرم‌افزار و وب.</p>
            <p>
                در طول دوره کارآموزی در شرکت [نام شرکت شما]، مسئولیت توسعه و پیاده‌سازی بخش‌هایی از وب‌سایت را بر عهده داشتم.
                تجربیات کسب شده در این دوره، شامل کار با فریم‌ورک لاراول، Bootstrap و اصول توسعه Agile بوده است.
            </p>
            {{-- لینک به پروفایل لینکدین یا گیت‌هاب --}}
            <div class="social-icons mt-3">
                <a href="https://www.linkedin.com/in/your-linkedin-profile/" target="_blank" class="text-primary-custom me-3"><i class="fab fa-linkedin fa-lg"></i></a>
                <a href="https://github.com/your-github-username" target="_blank" class="text-primary-custom"><i class="fab fa-github fa-lg"></i></a>
                {{-- لینک‌های دیگر در صورت نیاز --}}
            </div>
        </div>
    </div>

    <hr class="my-5 border-primary-custom">

    {{-- بخش چشم‌انداز و اهداف --}}
    <div class="row">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="h3 mb-3 text-primary-custom">چشم‌انداز و اهداف</h2>
            <p class="lead">
                چشم‌انداز ما، تبدیل شدن به یک نام معتبر و پیشرو در سطح ملی و بین‌المللی در صنعت [نام صنعت شما] است.
                ما در تلاشیم تا با توسعه مستمر خدمات و محصولات خود، استانداردهای جدیدی را در این حوزه تعریف کرده و به عنوان یک شریک قابل اعتماد برای سازمان‌ها شناخته شویم.
            </p>
            <p>
                اهداف کلیدی ما شامل گسترش بازارهای هدف، ارتقاء مستمر سطح دانش فنی تیم، و ایجاد راه‌حل‌هایی پایدار و آینده‌نگر است که پاسخگوی نیازهای متغیر بازار باشند.
            </p>
        </div>
    </div>

    {{-- دکمه بازگشت --}}
    <div class="text-center mt-5">
        <a href="{{ url('/') }}" class="btn btn-accent-custom btn-lg px-4">بازگشت به صفحه اصلی</a>
    </div>
</div>
@endsection

{{--
نکات اضافی برای درباره ما:
- اضافه شدن بخش "معرفی تیم" برای نمایش خودت (امیرحسین نوروزی).
- استفاده از `rounded-circle` برای عکس پروفایل و `object-fit: cover` برای حفظ نسبت تصویر.
- اضافه کردن لینک به پروفایل لینکدین و گیت‌هاب (حتماً لینک‌ها را با پروفایل واقعی خودت جایگزین کن).
- لینک‌ها به آیکون‌های Font Awesome نیاز دارند.
- نیاز به قرار دادن دو عکس: یکی برای معرفی شرکت (`company_profile.jpg`) و یکی برای خودت (`amirhossein_norouzi.jpg`) در پوشه `public/images`.
- کلاس `fw-normal` برای اسم خودت و `fs-4` برای متن زیرش.
--}}
