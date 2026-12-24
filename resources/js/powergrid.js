import TomSelect from 'tom-select';
import '../../vendor/power-components/livewire-powergrid/resources/js/powergrid.js';

window.TomSelect = TomSelect;

// Flatpickr is loaded locally before this bundle in all dashboard layouts.
const flatpickr = window.flatpickr;
if (flatpickr) {
    flatpickr.l10ns['starter-id'] = {
        firstDayOfWeek: 1,
        weekdays: { shorthand: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'], longhand: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] },
        months: { shorthand: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], longhand: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] },
        yearAriaLabel: 'Tahun', monthAriaLabel: 'Bulan', hourAriaLabel: 'Jam', minuteAriaLabel: 'Menit',
        scrollTitle: 'Gulir untuk mengubah', toggleTitle: 'Klik untuk mengganti',
    };

    // PowerGrid uses " to " when restoring ranges and computing their time bounds.
    // Keep the wire input intact and localize the read-only alternate field only.
    function prepareRange(_dates, _value, picker) {
        if (picker.config.locale !== 'starter-id' || !picker.altInput || picker.config.mode !== 'range') return;

        const display = picker.altInput;
        const calendar = picker.calendarContainer;
        calendar.classList.add('starter-range-calendar');
        display.classList.add(picker.config.enableTime ? 'starter-datetime-range' : 'starter-date-range');
        display.setAttribute('aria-label', display.placeholder);
        display.setAttribute('aria-haspopup', 'dialog');
        calendar.setAttribute('role', 'dialog');
        calendar.setAttribute('aria-label', display.placeholder);
        const refresh = () => {
            display.value = picker.selectedDates.map(date => picker.formatDate(date, picker.config.altFormat)).join(' – ');
            if (picker.selectedDates.length === 1) display.value += ' – …';
            display.title = display.value;
        };
        queueMicrotask(refresh);
        picker.config.onValueUpdate.push(refresh);
        let previous;
        picker.config.onOpen.push(() => {
            previous = picker.selectedDates.slice();
            display.setAttribute('aria-expanded', 'true');
        });
        picker.config.onClose.push((dates) => {
            display.setAttribute('aria-expanded', 'false');
            // PowerGrid only applies complete ranges. Don't display an unapplied start.
            if (dates.length === 1) picker.setDate(previous || [], false);
            refresh();
        });
    }

    // Flatpickr can place the time controls or CMS footer below the viewport.
    function fitCalendar(_dates, _value, picker) {
        if (picker.config.locale !== 'starter-id') return;
        const calendar = picker.calendarContainer;
        calendar.style.fontFamily = getComputedStyle(picker.altInput || picker.input).fontFamily;
        queueMicrotask(() => {
            if (!calendar.isConnected || !picker.isOpen) return;
            const top = calendar.offsetTop - window.scrollY;
            const limit = document.documentElement.clientHeight - calendar.offsetHeight - 8;
            const bounded = Math.max(8, Math.min(top, limit));
            if (top !== bounded) calendar.style.top = (bounded + window.scrollY) + 'px';
        });
    }

    flatpickr.setDefaults({
        onReady: [].concat(flatpickr.defaultConfig.onReady || [], prepareRange),
        onPreCalendarPosition: [].concat(flatpickr.defaultConfig.onPreCalendarPosition || [], fitCalendar),
    });
}
