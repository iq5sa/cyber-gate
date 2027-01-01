<div class="modal fade dz-modal" id="dragZoneModal" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="dragZoneLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="dragZoneLabel">إرفاق الملفات</h2>
                    <p class="form-note">صور (JPG, PNG, WEBP) أو ملفات PDF، حتى 5 ملفات و20 ميغابايت لكل ملف.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div id="modalDropzone" class="dropzone">
                    <div class="dz-message" data-dz-message>
                        <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                        <div><strong>اسحب الملفات إلى هنا أو اضغط لاختيارها</strong></div>
                    </div>
                </div>
                <p class="form-note mt-3">تُرسل الملفات مع البلاغ عند الضغط على "إرسال البلاغ".</p>
                <div class="dz-actions">
                    <button id="dzClearBtn" class="btn btn-line btn-small" type="button">مسح الكل</button>
                    <button class="btn btn-main btn-small" type="button" data-bs-dismiss="modal">تم</button>
                </div>
            </div>
        </div>
    </div>
</div>
