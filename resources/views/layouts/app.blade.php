<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#06191f">
    <title>@hasSection('title')@yield('title') | @endif بوابة الأمن السيبراني</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Noto+Kufi+Arabic:wght@700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">

    @yield('css')

    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">
</head>
<body>
<a class="skip-link" href="#content">تخطَّ إلى المحتوى</a>

<header class="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="القائمة الرئيسية">
        <div class="container">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo/logo.png') }}" alt="" width="46" height="42">
                <span>بوابة الأمن السيبراني</span>
            </a>

            <button class="menu-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false"
                    aria-label="فتح القائمة وإغلاقها">
                <i class="fas fa-bars" aria-hidden="true"></i>
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="site-nav navbar-nav mx-auto">
                    <li><a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>الرئيسية</a></li>
                    <li><a href="{{ route('legislations') }}" @if(request()->routeIs('legislations')) aria-current="page" @endif>اللوائح والتشريعات</a></li>
                    <li><a href="{{ route('security_tips') }}" @if(request()->routeIs('security_tips', 'show_tip')) aria-current="page" @endif>الإرشادات التوعوية</a></li>
                    <li><a href="{{ route('courses.index') }}" @if(request()->routeIs('courses.*')) aria-current="page" @endif>الدورات</a></li>
                    <li><a href="{{ route('get_help') }}" @if(request()->routeIs('get_help')) aria-current="page" @endif>الأسئلة الشائعة</a></li>
                </ul>
                <div class="nav-actions">
                    @auth
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn-line btn-small" type="submit">خروج</button>
                        </form>
                    @else
                        <a class="btn btn-line btn-small" href="{{ route('login') }}">دخول</a>
                    @endauth
                    <a class="btn btn-main btn-small" href="{{ route('report_incident') }}">إبلاغ عن حادث</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<div id="content">
    @yield('content')
</div>

<footer class="site-footer">
    <div class="container">
        <div class="row gy-5 justify-content-between">
            <div class="col-lg-5">
                <a class="brand" href="{{ route('home') }}">
                    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="" width="46" height="42">
                    <span>بوابة الأمن السيبراني</span>
                </a>
                <p>منصة إلكترونية تابعة لوحدة الأمن السيبراني في العتبة العباسية المقدسة، تهدف إلى نشر السياسات العامة،
                    تقديم التوعية والإرشادات، وتوفير استمارة للإبلاغ عن الحوادث السيبرانية.</p>
            </div>
            <div class="col-sm-5 col-lg-2">
                <h2>روابط سريعة</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('legislations') }}">اللوائح والتشريعات</a></li>
                    <li><a href="{{ route('security_tips') }}">الإرشادات التوعوية</a></li>
                    <li><a href="{{ route('report_incident') }}">إبلاغ عن حادث</a></li>
                    <li><a href="{{ route('get_help') }}">الأسئلة الشائعة</a></li>
                </ul>
            </div>
            <div class="col-sm-7 col-lg-4">
                <h2>النشرة التوعوية</h2>
                <p id="newsletterNote">سوف يتم إرسال نصائح إرشادية إلى بريدك الإلكتروني.</p>
                <form action="#" class="newsletter">
                    <input type="email" required class="form-control" placeholder="البريد الإلكتروني"
                           aria-label="البريد الإلكتروني" aria-describedby="newsletterNote" autocomplete="email">
                    <button type="submit" class="btn btn-line">اشترك الآن</button>
                </form>
            </div>
        </div>
        <p class="copyright">&copy; {{ now()->year }} وحدة الأمن السيبراني - العتبة العباسية المقدسة</p>
    </div>
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
@yield('js')
</body>
</html>
