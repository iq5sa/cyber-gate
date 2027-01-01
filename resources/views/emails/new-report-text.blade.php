وصل بلاغ جديد

رقم المرجع: {!! $report->reference !!}
العنوان: {!! $report->title !!}
التصنيف: {!! $report->category ?? '-' !!}
مستوى التأثير: {!! $report->impact ?? '-' !!}
مستمرة الآن: {{ $report->ongoing ? 'نعم' : 'لا' }}

عرض البلاغ: {!! $url !!}
