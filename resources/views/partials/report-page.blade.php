{{-- Body of the incident report page. Expects $action. --}}
<main>
    <x-page-head title="إبلاغ عن حادث سيبراني" lead="يرجى تعبئة النموذج التالي بدقة لتسهيل متابعة الحالة من قبل المختصين."/>

    <section class="section">
        <div class="container report-layout">
            <div>
                @include('partials.report-form')
            </div>
            <aside class="report-aside" aria-label="قنوات التواصل">
                <div class="channel channel-urgent">
                    <h2><i class="fas fa-exclamation-triangle" aria-hidden="true"></i>هجوم نشط الآن؟</h2>
                    <p>في حال رصدك لهجوم إلكتروني نشط، تواصل فورًا مع فريق الاستجابة.</p>
                    <a href="tel:+9647704427066">اتصل على <bdi dir="ltr">+964 770 442 7066</bdi></a><br>
                    <a href="tel:+9647809180637">اتصل على <bdi dir="ltr">+964 780 918 0637</bdi></a>
                </div>
                <div class="channel">
                    <h2><i class="fas fa-envelope" aria-hidden="true"></i>البريد الإلكتروني</h2>
                    <p>سنرد خلال 24 ساعة كحد أقصى.</p>
                    <a href="mailto:info@alkafeel.net">info@alkafeel.net</a>
                </div>
                <div class="channel">
                    <h2><i class="fas fa-phone-alt" aria-hidden="true"></i>الاتصال الهاتفي</h2>
                    <p>فريق الدعم متاح من الأحد إلى الخميس من 9 صباحًا حتى 5 مساءً.</p>
                    <a href="tel:+9647704427066"><bdi dir="ltr">+964 770 442 7066</bdi></a><br>
                    <a href="tel:+9647809180637"><bdi dir="ltr">+964 780 918 0637</bdi></a>
                </div>
                <div class="channel">
                    <h2><i class="fas fa-search" aria-hidden="true"></i>لديك بلاغ سابق؟</h2>
                    <p>تابع حالته برقم المرجع وبريدك الإلكتروني.</p>
                    <a href="{{ route('reports.status') }}">متابعة بلاغ</a>
                </div>
            </aside>
        </div>
    </section>

    @include('components.dragzone-modal')
</main>
