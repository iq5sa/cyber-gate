@extends('layouts.app')

@section('content')
    <main>
        <section class="hero">
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-7">
                        <h1>بوابة الأمن السيبراني <span>للعتبة العباسية المقدسة</span></h1>
                        <p class="lead-text">منصة إلكترونية تابعة لوحدة الأمن السيبراني، تهدف إلى نشر اللوائح
                            والتشريعات، تقديم التوعية والإرشادات، وتوفير استمارة للإبلاغ عن الحوادث السيبرانية.</p>
                        <div class="hero-actions">
                            <a href="{{ route('report_incident') }}" class="btn btn-main">إبلاغ عن حادث</a>
                            <a href="{{ route('legislations') }}" class="btn btn-line">اللوائح والتشريعات</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        @include('partials.emblem')
                    </div>
                </div>
            </div>
        </section>

        <section class="section section-tint">
            <div class="container services">
                <div class="service-report">
                    <h2>رصدت نشاطًا مشبوهًا؟</h2>
                    <p>في حال رصدك لأي نشاط مشبوه أو خرق أمني، قم بإبلاغ وحدة الأمن السيبراني فورًا.</p>
                    <a href="{{ route('report_incident') }}" class="btn">إبلاغ عن حادث</a>
                </div>
                <ul class="service-list">
                    <li>
                        <a href="{{ route('legislations') }}">
                            <span class="icon-star" aria-hidden="true"><i class="fas fa-landmark"></i></span>
                            <div>
                                <h2>اللوائح والتشريعات</h2>
                                <p>الإطار العام للسياسات المعتمدة لحماية البنية التحتية الرقمية وضمان الأمن السيبراني.</p>
                            </div>
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('security_tips') }}">
                            <span class="icon-star" aria-hidden="true"><i class="fas fa-lightbulb"></i></span>
                            <div>
                                <h2>الإرشادات التوعوية</h2>
                                <p>أفضل الممارسات والنصائح لتأمين معلوماتك الرقمية داخل بيئة العمل.</p>
                            </div>
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('get_help') }}">
                            <span class="icon-star" aria-hidden="true"><i class="fas fa-question"></i></span>
                            <div>
                                <h2>اطلب المساعدة</h2>
                                <p>إجابات تساعدك في حال واجهت أي مشكلة تقنية أو أمنية.</p>
                            </div>
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        @if ($tips->isNotEmpty())
            <section class="section">
                <div class="container">
                    <div class="section-head">
                        <h2 class="section-title">أحدث الإرشادات التوعوية</h2>
                        <a class="text-link" href="{{ route('security_tips') }}">كل الإرشادات <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                    </div>
                    <div class="tips">
                        @foreach ($tips as $tip)
                            <x-tip-card :tip="$tip" heading="h3"/>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="section section-tint">
            <div class="container">
                <div class="row gy-4 justify-content-between">
                    <div class="col-lg-5">
                        <h2 class="section-title mb-3">عن المنصة</h2>
                        <p class="lead-text">منصة إلكترونية تابعة لوحدة الأمن السيبراني في العتبة العباسية المقدسة، تهدف
                            إلى تعزيز الثقافة السيبرانية داخل المؤسسة من خلال نشر اللوائح والتشريعات، وتقديم الإرشادات
                            التوعوية، بالإضافة إلى توفير قناة آمنة للإبلاغ عن الحوادث السيبرانية.</p>
                    </div>
                    <div class="col-lg-6">
                        <ul class="goals">
                            @foreach ([
                                'نشر اللوائح والتشريعات الخاصة بالأمن السيبراني داخل المؤسسة.',
                                'توعية الموظفين بأساليب الحماية الرقمية والممارسات الآمنة.',
                                'تقليل المخاطر من خلال التبليغ المبكر عن التهديدات السيبرانية.',
                                'رفع مستوى الوعي الأمني لجميع منتسبي المؤسسة.',
                                'توفير مرجعية موحدة للإرشادات والتعليمات الأمنية.',
                            ] as $goal)
                                <li><i class="fas fa-check" aria-hidden="true"></i> {{ $goal }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        @if ($faqs->isNotEmpty())
            <section class="section">
                <div class="container">
                    <div class="row gy-4 justify-content-between">
                        <div class="col-lg-4">
                            <h2 class="section-title mb-3">أكثر الأسئلة شيوعًا من المستخدمين</h2>
                            <a class="text-link" href="{{ route('get_help') }}">كل الأسئلة <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                        </div>
                        <div class="col-lg-7">
                            <x-faq-list :faqs="$faqs" heading="h3"/>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection
