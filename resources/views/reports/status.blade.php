@extends('layouts.app')
@section('title', 'متابعة بلاغ')

@section('content')
    <main>
        <x-page-head title="متابعة بلاغ" lead="أدخل رقم المرجع والبريد الإلكتروني الذي استخدمته عند إرسال البلاغ."/>

        <section class="section">
            <div class="container">
                @isset($status)
                    <div class="notice notice-ok" role="status">
                        <div>حالة البلاغ: <strong>{{ $status->getLabel() }}</strong></div>
                        <div>تاريخ آخر تغيير للحالة: <bdi dir="ltr">{{ $changedAt->format('Y-m-d') }}</bdi></div>
                    </div>
                @endisset

                @if ($errors->any())
                    <div class="notice" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('reports.status.check') }}" method="post">
                    @csrf
                    <div class="form-block">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="reference" class="form-label required">رقم المرجع</label>
                                <input type="text" id="reference" name="reference" class="form-control" dir="ltr"
                                       value="{{ old('reference') }}" placeholder="R-20270101-XXXXXXXX" autocomplete="off" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label required">البريد الإلكتروني</label>
                                <input type="email" id="email" name="email" class="form-control" dir="ltr"
                                       value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-submit">
                        <span class="form-note">لا تظهر هنا تفاصيل البلاغ حفاظًا على الخصوصية.</span>
                        <button class="btn btn-main" type="submit">عرض الحالة</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
@endsection
