@extends('layouts.app')
@section('title', 'اللوائح والتشريعات')

@section('content')
    <main>
        <x-page-head title="اللوائح والتشريعات" lead="القوانين والأنظمة والتعليمات المتعلقة بالأمن السيبراني، متاحة للعرض والتحميل."/>

        <section class="section">
            <div class="container">
                @if ($items->isEmpty())
                    <p class="empty">لا توجد ملفات منشورة حاليًا.</p>
                @else
                    <ul class="docs">
                        @foreach ($items as $item)
                            @php($title = trim($item->title))
                            <li class="doc">
                                <span class="icon-star" aria-hidden="true"><i class="fas fa-file-pdf"></i></span>
                                <div>
                                    <h2>{{ $title }}</h2>
                                    @if (trim($item->description ?? '') !== '' && trim($item->description) !== $title)
                                        <p class="doc-text">{{ $item->description }}</p>
                                    @endif
                                    <span class="doc-meta">ملف PDF @if ($item->file_size) بحجم <bdi>{{ $item->file_size }}</bdi> @endif</span>
                                </div>
                                <div class="doc-actions">
                                    <a class="btn btn-line btn-small" href="{{ asset('storage/'.$item->pdf_path) }}" target="_blank" rel="noopener" aria-label="عرض {{ $title }}">عرض</a>
                                    <a class="btn btn-main btn-small" href="{{ asset('storage/'.$item->pdf_path) }}" download aria-label="تحميل {{ $title }}">تحميل</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </main>
@endsection
