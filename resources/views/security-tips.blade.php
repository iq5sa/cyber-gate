@extends('layouts.app')
@section('title', 'الإرشادات التوعوية')

@section('content')
    <main>
        <x-page-head title="الإرشادات التوعوية" lead="مقالات وفيديوهات قصيرة تساعدك على حماية حساباتك وأجهزتك ومعلوماتك."/>

        <section class="section">
            <div class="container">
                @if ($tips->isEmpty())
                    <p class="empty">لا توجد إرشادات منشورة حاليًا.</p>
                @else
                    <div class="tips">
                        @foreach ($tips as $tip)
                            <x-tip-card :tip="$tip" :lead="$loop->first && $tips->onFirstPage()"/>
                        @endforeach
                    </div>
                @endif

                @if ($tips->hasPages())
                    <div class="pages">{{ $tips->links('vendor.pagination.bootstrap-5') }}</div>
                @endif
            </div>
        </section>
    </main>
@endsection
