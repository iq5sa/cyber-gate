@extends('layouts.app')
@section('title', 'تسجيل الدخول')

@section('content')
    <main>
        <x-page-head title="تسجيل الدخول" lead="ادخل إلى حسابك لمتابعة الدورات والاختبارات. يحصل المتدربون على حساباتهم من إدارة البوابة."/>

        <section class="section">
            <div class="container">
                <form class="form-block login-form" action="{{ route('login.store') }}" method="post">
                    @csrf

                    @if ($errors->any())
                        <div class="notice" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <input class="form-control" type="email" id="email" name="email" dir="ltr"
                               value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">كلمة المرور</label>
                        <input class="form-control" type="password" id="password" name="password" dir="ltr"
                               autocomplete="current-password" required>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                        <label class="form-check-label" for="remember">تذكرني على هذا الجهاز</label>
                    </div>
                    <button class="btn btn-main w-100" type="submit">دخول</button>
                </form>
            </div>
        </section>
    </main>
@endsection
