    <!doctype html>
    <html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>وب‌سایت شرکتی</title>

             <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
      
            :root {
                --primary-color: #0A2540; /* آبی نفتی */
                --secondary-color: #70A4E3; /* آبی آسمانی روشن */
                --accent-color: #D4AF37; /* طلایی ملایم */
                --text-color: #333333; /* خاکستری تیره */
                --background-color: #F8F9FA; /* سفید/کرم روشن */
            }
            body {
                background-color: var(--background-color);
                color: var(--text-color);
                font-family: 'Tahoma', sans-serif; /* یک فونت مناسب فارسی */
            }
            .navbar {
                background-color: var(--primary-color);
            }
            .navbar-brand, .nav-link {
                color: white !important; /* رنگ متن لینک‌های ناوبری */
            }
            .btn-primary-custom {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }
            .btn-accent-custom {
                background-color: var(--accent-color);
                border-color: var(--accent-color);
                color: var(--primary-color); /* رنگ متن طلایی */
            }
            .btn-accent-custom:hover {
                background-color: darken(var(--accent-color), 10%); /* کمی تیره‌تر در هاور */
                border-color: darken(var(--accent-color), 10%);
            }
            /* Add more styles as needed */
        </style>
    </head>
    <body>

        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">نام شرکت</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ url('/') }}">صفحه اصلی</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/about') }}">درباره ما</a>
                        </li>
                        <!-- Add more navigation links here -->
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container py-5">
            @yield('content')
        </main>

        <footer class="text-center py-3" style="background-color: var(--primary-color); color: white;">
            <p>&copy; {{ date('Y') }} نام شرکت. تمام حقوق محفوظ است.</p>
        </footer>

        <!-- Bootstrap Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
