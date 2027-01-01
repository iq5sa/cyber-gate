{{-- Shared by report-incident and reports.index. Expects $action. --}}
<form id="reportForm" action="{{ $action }}" method="post" enctype="multipart/form-data" novalidate>
    @csrf

    <div class="notice" id="formNotice" role="alert" tabindex="-1" @if (! $errors->any()) hidden @endif>
        @forelse ($errors->all() as $error)
            <div>{{ $error }}</div>
        @empty
            يرجى مراجعة جميع الحقول المطلوبة.
        @endforelse
    </div>

    @if (session('success'))
        <div class="notice notice-ok" role="status">{{ session('success') }}</div>
    @endif

    <fieldset class="form-block">
        <legend>معلومات مقدّم البلاغ</legend>
        <div class="row g-4">
            <div class="col-md-6">
                <label for="fullName" class="form-label">الاسم الكامل</label>
                <input type="text" id="fullName" name="fullName" class="form-control" value="{{ old('fullName') }}"
                       placeholder="اختياري" autocomplete="name">
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label required">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                       placeholder="you@example.com" dir="ltr" autocomplete="email" required>
                <div class="invalid-feedback">يرجى تقديم بريد إلكتروني صالح للمتابعة.</div>
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone') }}"
                       placeholder="اختياري" autocomplete="tel">
            </div>
            <div class="col-md-6">
                <label for="reporterRole" class="form-label required">أنت تقدّم البلاغ بصفتك</label>
                <select id="reporterRole" name="reporterRole" class="form-select" required>
                    <option value="" disabled @selected(! old('reporterRole'))>اختر صفتك</option>
                    @foreach (['employee' => 'موظّف', 'client' => 'عميل / مستخدم', 'contractor' => 'متعاقد', 'visitor' => 'زائر', 'anonymous' => 'مُبلِّغ مجهول'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('reporterRole') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">يرجى تحديد صفتك.</div>
            </div>
        </div>
    </fieldset>

    <fieldset class="form-block">
        <legend>الحادثة / المشكلة</legend>
        <div class="row g-4">
            <div class="col-md-6">
                <label for="title" class="form-label required">العنوان</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}"
                       placeholder="عنوان وصفي قصير" required>
                <div class="invalid-feedback">يرجى تقديم عنوان قصير للتقرير.</div>
            </div>
            <div class="col-md-6">
                <label for="category" class="form-label required">التصنيف</label>
                <select id="category" name="category" class="form-select" required>
                    <option value="" disabled @selected(! old('category'))>اختر...</option>
                    @foreach (['حادث أمني', 'البرامج الضارة / الملفات المشبوهة', 'رسائل البريد الإلكتروني الاحتيالية', 'الوصول غير المصرح به', 'خطأ في الموقع/التطبيق', 'فقدان البيانات / تلفها', 'مشكلة في الشبكة', 'مشكلة في الأداء', 'آخر'] as $label)
                        <option @selected(old('category') === $label)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">الرجاء اختيار الفئة.</div>
            </div>
            <div class="col-md-6">
                <label for="impact" class="form-label required">مستوى التأثير</label>
                <select id="impact" name="impact" class="form-select" required>
                    <option value="" disabled @selected(! old('impact'))>اختر...</option>
                    @foreach (['منخفض', 'متوسط', 'عالي', 'حرجة'] as $label)
                        <option @selected(old('impact') === $label)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">حدد مستوى التأثير.</div>
            </div>
            <div class="col-md-6">
                <label for="ongoing" class="form-label">هل المشكلة مستمرة؟</label>
                <select id="ongoing" name="ongoing" class="form-select">
                    @foreach (['لا', 'نعم'] as $label)
                        <option @selected(old('ongoing') === $label)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="whoAffected" class="form-label">من هو المتأثر؟</label>
                <select id="whoAffected" name="whoAffected" class="form-select">
                    @foreach (['انا فقط', 'قسم', 'جميع المستخدمين', 'العملاء الخارجيين'] as $label)
                        <option @selected(old('whoAffected') === $label)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="sensitiveData" class="form-label">هل كانت البيانات حساسة؟</label>
                <select id="sensitiveData" name="sensitiveData" class="form-select">
                    @foreach (['لا', 'نعم', 'لست متأكدا'] as $label)
                        <option @selected(old('sensitiveData') === $label)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label for="description" class="form-label required">الوصف التفصيلي</label>
                <textarea id="description" name="description" class="form-control" rows="6"
                          placeholder="اشرح ما حدث، والسلوك الملحوظ مقابل السلوك المتوقع" required>{{ old('description') }}</textarea>
                <div class="invalid-feedback">يرجى وصف المشكلة بالتفصيل.</div>
            </div>
        </div>
    </fieldset>

    <fieldset class="form-block">
        <legend>الأدلة والمرفقات</legend>
        <div class="attach">
            <p class="form-note">أرفق لقطات شاشة أو ملفات PDF توضح الحادث، إن وجدت.</p>
            <input type="file" id="attachments" name="attachments[]" multiple hidden>
            <button type="button" class="btn btn-line" data-bs-toggle="modal" data-bs-target="#dragZoneModal">
                <i class="fas fa-paperclip" aria-hidden="true"></i> أرفق الملفات
            </button>
        </div>
        <ul class="attach-list" id="attachList" aria-live="polite"></ul>
    </fieldset>

    <fieldset class="form-block">
        <legend>الموافقة والإرسال</legend>
        <div class="row g-4">
            <div class="col-md-6">
                <label for="followUp" class="form-label">طريقة المتابعة المفضلة</label>
                <select id="followUp" name="followUp" class="form-select">
                    @foreach (['البريد الإلكتروني', 'الهاتف', 'لا متابعة'] as $label)
                        <option @selected(old('followUp') === $label)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirm" name="confirm" required>
                    <label class="form-check-label required" for="confirm">أؤكد أن المعلومات المقدمة دقيقة.</label>
                    <div class="invalid-feedback">يجب التأكيد قبل الإرسال.</div>
                </div>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agreePolicy" name="agreePolicy" required>
                    <label class="form-check-label required" for="agreePolicy">أوافق على سياسة الخصوصية والأمان للشركة.</label>
                    <div class="invalid-feedback">يجب قبول السياسة.</div>
                </div>
            </div>
        </div>
    </fieldset>

    <div class="form-submit">
        <span class="form-note">سيظهر لك رقم مرجعي بعد الإرسال.</span>
        <button class="btn btn-main" type="submit">إرسال البلاغ</button>
    </div>
</form>
