
document.addEventListener('DOMContentLoaded', function () {

    function formatRupiah(value) {
        const number = String(value).replace(/\D/g, '');

        if (number === '') return '';

        return new Intl.NumberFormat('id-ID').format(Number(number));
    }

    document.querySelectorAll('.currency-input').forEach(function (input) {

        // Format nilai awal saat halaman dibuka
        input.value = formatRupiah(input.value);

        input.addEventListener('input', function () {

            const cursor = input.selectionStart;
            const oldValue = input.value;

            // Hitung jumlah angka sebelum posisi kursor
            const digitsBeforeCursor = oldValue
                .substring(0, cursor)
                .replace(/\D/g, '').length;

            const rawValue = oldValue.replace(/\D/g, '');

            input.value = formatRupiah(rawValue);

            // Kembalikan posisi kursor berdasarkan jumlah digit
            let newCursor = 0;
            let digitCount = 0;

            while (newCursor < input.value.length && digitCount < digitsBeforeCursor) {
                if (/\d/.test(input.value[newCursor])) {
                    digitCount++;
                }

                newCursor++;
            }

            input.setSelectionRange(newCursor, newCursor);
        });

    });

});
