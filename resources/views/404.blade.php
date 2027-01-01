@extends('layouts.app')
@section('title', 'الصفحة غير موجودة')

@section('content')
    <main class="section">
        <div class="container">
            <div class="message">
                <div class="message-mark icon-star" aria-hidden="true">404</div>
                <h1>الصفحة غير موجودة</h1>
                <p>عذرًا، لم يتم العثور على الصفحة التي تبحث عنها. ربما نُقلت أو أن الرابط غير صحيح.</p>
                <div class="hero-actions">
                    <a href="{{ route('home') }}" class="btn btn-main">الرجوع إلى الرئيسية</a>
                    <a href="{{ route('security_tips') }}" class="btn btn-line">تصفح الإرشادات</a>
                </div>
            </div>
        </div>
    </main>
@endsection
