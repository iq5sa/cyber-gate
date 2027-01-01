// Shows inline messages and moves to the first field that needs attention.
(function () {
    const form = document.getElementById('reportForm');
    const notice = document.getElementById('formNotice');
    if (!form) return;

    form.addEventListener('submit', function (event) {
        form.classList.add('was-validated');
        if (form.checkValidity()) return;

        event.preventDefault();
        notice.hidden = false;
        form.querySelector('.form-control:invalid, .form-select:invalid, .form-check-input:invalid').focus();
    });
})();

// Files picked in the dialog are copied into the form's file input, so they are sent with the report.
Dropzone.autoDiscover = false;

(function () {
    const input = document.getElementById('attachments');
    const list = document.getElementById('attachList');
    const modal = document.getElementById('dragZoneModal');

    const dropzone = new Dropzone('#modalDropzone', {
        url: '#',
        autoProcessQueue: false,
        maxFiles: 5,
        maxFilesize: 20,
        acceptedFiles: '.jpg,.jpeg,.png,.webp,.pdf',
        addRemoveLinks: true,
        dictRemoveFile: 'إزالة',
        dictFileTooBig: 'حجم الملف كبير جدًا (الحد الأقصى 20 ميغابايت).',
        dictInvalidFileType: 'نوع الملف غير مدعوم.',
        dictMaxFilesExceeded: 'يمكن إرفاق 5 ملفات كحد أقصى.',
    });

    document.getElementById('dzClearBtn').addEventListener('click', () => dropzone.removeAllFiles(true));

    modal.addEventListener('hide.bs.modal', function () {
        const transfer = new DataTransfer();
        dropzone.getAcceptedFiles().forEach(file => transfer.items.add(file));
        input.files = transfer.files;

        list.replaceChildren(...Array.from(input.files, function (file) {
            const item = document.createElement('li');
            item.textContent = file.name;
            return item;
        }));
    });
})();
