(() => {
    const labelsByName = {
        email: 'Email',
        username: 'Username',
        password: 'Password',
        password_confirmation: 'Konfirmasi password',
        current_password: 'Password saat ini',
        new_password: 'Password baru',
        nama_pelanggan: 'Nama pelanggan',
        no_telp: 'Nomor telepon',
        pelanggan_id: 'Pelanggan',
        tanggal_masuk: 'Tanggal masuk',
        estimasi_selesai: 'Estimasi selesai',
        status_pembayaran: 'Status pembayaran',
        metode_pembayaran: 'Metode pembayaran',
        layanan: 'Jenis layanan',
        berat_qty: 'Berat atau jumlah cucian',
        nama_paket: 'Nama paket',
        harga_mulai: 'Harga mulai',
        token_tracking: 'Token tracking',
        token: 'Token tracking',
    };

    const humanize = (control) => {
        const associated = control.id
            ? document.querySelector(`label[for="${CSS.escape(control.id)}"]`)
            : null;
        const label = associated || control.closest('label');
        const visibleLabel = label?.textContent.replace(/\*/g, '').replace(/\s+/g, ' ').trim();
        if (visibleLabel) return visibleLabel;

        const name = (control.name || '').replace(/\[\]$/, '');
        if (labelsByName[name]) return labelsByName[name];
        if (control.getAttribute('aria-label')) return control.getAttribute('aria-label').trim();
        if (control.placeholder) return control.placeholder.trim().replace(/^(masukkan|pilih|cari)\s+/i, '');

        return name.replace(/[_-]+/g, ' ').replace(/\b\p{L}/gu, (letter) => letter.toUpperCase()) || 'Kolom ini';
    };

    const messageFor = (control) => {
        const label = humanize(control);
        const lowerLabel = label.toLocaleLowerCase('id');
        const validity = control.validity;

        if (validity.valueMissing) {
            if (control.type === 'checkbox' || control.type === 'radio') return `Centang ${lowerLabel} untuk melanjutkan.`;
            if (control.tagName === 'SELECT') return `Silakan pilih ${lowerLabel}.`;
            if (control.type === 'file') return `Pilih berkas untuk ${lowerLabel}.`;
            return `${label} wajib diisi.`;
        }

        if (validity.typeMismatch) {
            if (control.type === 'email') return `Masukkan ${lowerLabel} dengan format yang benar, contoh nama@email.com.`;
            if (control.type === 'url') return `Masukkan ${lowerLabel} dengan format tautan yang benar.`;
            return `Periksa kembali format ${lowerLabel}.`;
        }

        if (validity.patternMismatch) {
            if (control.type === 'tel' || /no_telp|telepon|whatsapp/i.test(control.name)) {
                const digits = control.value.replace(/\D/g, '');
                if (digits.length > 13) return 'Nomor telepon maksimal 13 digit.';
                if (digits.length < 10) return 'Nomor telepon harus terdiri dari 10 sampai 13 digit dan diawali 08.';
                if (!digits.startsWith('08')) return 'Nomor telepon harus diawali 08.';
                return 'Format nomor telepon belum sesuai.';
            }
            if (/time|jam|opening|closing|break_/i.test(control.name)) return 'Gunakan format waktu 24 jam, contoh 07:00.';

            return `Format ${lowerLabel} belum sesuai.`;
        }

        if (validity.tooShort) return `${label} minimal ${control.minLength} karakter.`;
        if (validity.tooLong) return `${label} maksimal ${control.maxLength} karakter.`;
        if (validity.badInput) {
            if (control.type === 'number') return `${label} harus diisi dengan angka yang valid.`;
            if (control.type === 'date') return `Pilih ${lowerLabel} dengan tanggal yang benar.`;
            if (control.type === 'time') return `Masukkan ${lowerLabel} dengan format waktu 24 jam yang benar.`;
            return `Periksa kembali nilai ${lowerLabel}.`;
        }
        if (validity.rangeUnderflow) {
            if (/berat_qty/i.test(control.name) && Number(control.min) >= 3) return 'Berat cucian minimal 3 kg.';
            return `${label} minimal ${control.min}.`;
        }
        if (validity.rangeOverflow) return `${label} maksimal ${control.max}.`;
        if (validity.stepMismatch) return `Nilai ${lowerLabel} belum sesuai dengan kelipatan yang diizinkan.`;
        if (validity.valueMissing) return `${label} wajib diisi.`;

        return `Periksa kembali ${lowerLabel}.`;
    };

    document.addEventListener('invalid', (event) => {
        const control = event.target;
        if (!(control instanceof HTMLInputElement || control instanceof HTMLSelectElement || control instanceof HTMLTextAreaElement)) return;
        if (control.validity.customError && !control.dataset.localizedValidationMessage) return;

        const message = messageFor(control);
        control.setCustomValidity(message);
        control.dataset.localizedValidationMessage = 'true';
    }, true);

    const clearLocalizedMessage = (event) => {
        const control = event.target;
        if (!(control instanceof HTMLInputElement || control instanceof HTMLSelectElement || control instanceof HTMLTextAreaElement)) return;
        if (!control.dataset.localizedValidationMessage) return;

        control.setCustomValidity('');
        delete control.dataset.localizedValidationMessage;
    };

    document.addEventListener('input', clearLocalizedMessage, true);
    document.addEventListener('change', clearLocalizedMessage, true);
})();
