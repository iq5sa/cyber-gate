<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:24px;background:#eef2f1;font-family:Tahoma,Arial,sans-serif;color:#14282c;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" dir="rtl" style="max-width:560px;background:#ffffff;">
                <tr>
                    <td style="background:#06191f;color:#ffffff;padding:20px 28px;font-size:17px;font-weight:bold;">بوابة الأمن السيبراني</td>
                </tr>
                <tr>
                    <td style="padding:28px;text-align:right;line-height:1.8;">
                        <h1 style="margin:0 0 16px;font-size:21px;">وصل بلاغ جديد</h1>
                        <table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="font-size:15px;">
                            <tr><td width="120" style="color:#5b7175;">رقم المرجع</td><td><bdi dir="ltr">{{ $report->reference }}</bdi></td></tr>
                            <tr><td style="color:#5b7175;">العنوان</td><td>{{ $report->title }}</td></tr>
                            <tr><td style="color:#5b7175;">التصنيف</td><td>{{ $report->category ?? '-' }}</td></tr>
                            <tr><td style="color:#5b7175;">مستوى التأثير</td><td><strong>{{ $report->impact ?? '-' }}</strong></td></tr>
                            <tr><td style="color:#5b7175;">مستمرة الآن</td><td>{{ $report->ongoing ? 'نعم' : 'لا' }}</td></tr>
                        </table>
                        <p style="margin:24px 0;">
                            <a href="{{ $url }}" style="display:inline-block;background:#f2a93b;color:#1d1503;padding:12px 24px;text-decoration:none;font-weight:bold;">عرض البلاغ</a>
                        </p>
                        <p style="margin:0;font-size:13px;color:#5b7175;">بقية التفاصيل والمرفقات متاحة في لوحة التحكم فقط.</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
