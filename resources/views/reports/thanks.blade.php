@extends('layouts.app')
@section('title', 'تم استلام البلاغ')

@section('content')
    <main class="section">
        <div class="container">
            <div class="message">
                <div class="message-mark icon-star" aria-hidden="true"><i class="fas fa-check"></i></div>
                <h1>تم استلام بلاغك بنجاح</h1>
                <p>شكرًا لتواصلك معنا. تم تسجيل البلاغ وسيتم معالجته من قبل فريق الاستجابة.</p>
                @if (session('reference'))
                    <p class="reference">رقم المرجع الخاص بك: <strong>{{ session('reference') }}</strong></p>
                @endif
                <div class="hero-actions">
                    <a href="{{ route('home') }}" class="btn btn-main">العودة إلى الصفحة الرئيسية</a>
                </div>
            </div>
        </div>
    </main>
@endsection
