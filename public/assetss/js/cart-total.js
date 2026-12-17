document.addEventListener('DOMContentLoaded', function () {
    const cartRows = document.querySelectorAll('tbody tr .quantity-wrapper input');
    if (!cartRows.length) return;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function parseAngka(teks) {
        return parseInt((teks || '0').replace(/[^0-9]/g, ''), 10) || 0;
    }

    function hitungUlangCart() {
        let subtotal = 0;

        document.querySelectorAll('tbody tr').forEach(function (row) {
            const qtyInput = row.querySelector('.quantity-wrapper input');
            const totalCell = row.querySelector('td:nth-child(4) h5');
            const hargaCell = row.querySelector('td:nth-child(2) h5');

            if (!qtyInput || !totalCell || !hargaCell) return;

            let qty = parseInt(qtyInput.value, 10);
            if (isNaN(qty) || qty < 1) {
                qty = 1;
                qtyInput.value = 1;
            }

            const hargaSatuan = parseAngka(hargaCell.textContent);
            const rowTotal = hargaSatuan * qty;

            totalCell.textContent = formatRupiah(rowTotal);
            subtotal += rowTotal;
        });

        const orderRows = document.querySelectorAll('.coupon-group .d-flex.align-items-center.justify-content-between');
        if (orderRows.length >= 4) {
            const diskon = parseAngka(orderRows[0].querySelector('span:last-child')?.textContent);
            const delivery = subtotal > 0 ? parseAngka(orderRows[1].querySelector('span:last-child')?.textContent) : 0;
            const pajak = parseAngka(orderRows[2].querySelector('span:last-child')?.textContent);
            const grandTotal = subtotal > 0 ? Math.max(0, subtotal - diskon + delivery + pajak) : 0;

            orderRows[3].querySelector('span:last-child').textContent = formatRupiah(grandTotal);
        }
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('.quantityIncrement') || e.target.closest('.quantityDecrement')) {
            setTimeout(hitungUlangCart, 30);
        }

        const removeBtn = e.target.closest('td:last-child button');
        if (removeBtn) {
            const row = removeBtn.closest('tr');
            if (row) {
                row.remove();
                hitungUlangCart();
            }
        }
    });

    hitungUlangCart();
});