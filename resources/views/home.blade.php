@extends('layouts.app')

@section('content')
{{-- Section Hero --}}
<section id="hero" class="bg-primary-custom text-white py-6 d-flex align-items-center">
    <div class="container text-center">
        <h1 class="display-3 mb-3 fw-bold">به [نام شرکت شما] خوش آمدید!</h1>
        <p class="lead fs-4 mb-4">
            ارائه دهنده راهکارهای نوآورانه در صنعت [نام صنعت شما].
            <br>
            ما به شما کمک می‌کنیم تا به اهداف خود دست یابید.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="#services" class="btn btn-accent-custom btn-lg px-4 me-2">خدمات ما</a>
            <a href="{{ url('/about') }}" class="btn btn-outline-light btn-lg px-4">درباره ما</a>
        </div>
    </div>
</section>

{{-- Section Services (خدمات) --}}
<section id="services" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 text-primary-custom">خدمات ما</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 p-4">
                    <i class="fas fa-code fa-3x mb-3 text-accent-custom"></i> {{-- آیکون خدمات (نیاز به Font Awesome) --}}
                    <h3 class="h5 mb-3">توسعه وب سفارشی</h3>
                    <p class="text-muted">طراحی و پیاده‌سازی وب‌سایت‌های داینامیک و اپلیکیشن‌های تحت وب با لاراول.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 p-4">
                    <i class="fas fa-cogs fa-3x mb-3 text-accent-custom"></i>
                    <h3 class="h5 mb-3">مشاوره فنی</h3>
                    <p class="text-muted">ارائه راهکارهای تخصصی و مشاوره در زمینه تکنولوژی و توسعه نرم‌افزار.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 p-4">
                    <i class="fas fa-chart-line fa-3x mb-3 text-accent-custom"></i>
                    <h3 class="h5 mb-3">تحلیل داده</h3>
                    <p class="text-muted">استفاده از داده‌ها برای بهبود عملکرد کسب‌وکار و تصمیم‌گیری‌های استراتژیک.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section Call to Action (دعوت به اقدام) --}}
<section class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-4">آماده‌اید تا پروژه خود را آغاز کنید؟</h2>
        <p class="lead mb-4">با ما تماس بگیرید تا در مورد نیازهای شما صحبت کنیم.</p>
        <a href="{{ url('/contact') }}" class="btn btn-primary-custom btn-lg px-5">تماس با ما</a>
    </div>
</section>

{{--
نکات مهم برای صفحه اصلی:
- از کلاس‌های Bootstrap 5 استفاده شده (مثل fw-bold, fs-4, gap-3, d-flex, justify-content-center, align-items-center, card, border-0, text-muted, bg-light).
- یک بخش Hero برای معرفی اولیه و جذاب.
- بخش خدمات با استفاده از کارت‌ها و آیکون‌ها (نیاز به کتابخانه Font Awesome دارید).
- بخش دعوت به اقدام (Call to Action) برای هدایت کاربر به صفحه تماس.
- مطمئن شوید پالت رنگی شما ( #0A2540 برای primary و #D4AF37 برای accent) در فایل CSS شما تعریف شده باشد.
--}}
@endsection
