@extends('layouts.app')
@section('title', 'الأسئلة الشائعة')

@section('content')
    <main>
        <x-page-head title="الأسئلة الشائعة" lead="إجابات مختصرة عن أكثر ما يسأل عنه المستخدمون في الأمن السيبراني."/>

        <section class="section">
            <div class="container">
                <div class="row gy-5 justify-content-between">
                    <div class="col-lg-7">
                        @if ($faqs->isEmpty())
                            <p class="empty">لا توجد أسئلة منشورة حاليًا.</p>
                        @else
                            <x-faq-list :faqs="$faqs"/>
                        @endif
                    </div>
                    <aside class="col-lg-4">
                        <div class="service-report">
                            <h2>رصدت نشاطًا مشبوهًا؟</h2>
                            <p>لا تنتظر الإجابة. أبلغ وحدة الأمن السيبراني فورًا.</p>
                            <a href="{{ route('report_incident') }}" class="btn">إبلاغ عن حادث</a>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('js')
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6887d6a44ae83b191c0c7cc6/1j199sspj';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
@endsection
