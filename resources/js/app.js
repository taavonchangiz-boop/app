import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const persianDigits = (value) => String(value).replace(/[0-9]/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'[digit]);

const gregorianToJalali = (gy, gm, gd) => {
    const gDaysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    const jDaysInMonth = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];
    gy -= 1600;
    gm -= 1;
    gd -= 1;
    let gDayNo = 365 * gy + Math.floor((gy + 3) / 4) - Math.floor((gy + 99) / 100) + Math.floor((gy + 399) / 400);
    for (let i = 0; i < gm; i += 1) gDayNo += gDaysInMonth[i];
    if (gm > 1 && ((gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0)) gDayNo += 1;
    gDayNo += gd;
    let jDayNo = gDayNo - 79;
    const jNp = Math.floor(jDayNo / 12053);
    jDayNo %= 12053;
    let jy = 979 + 33 * jNp + 4 * Math.floor(jDayNo / 1461);
    jDayNo %= 1461;
    if (jDayNo >= 366) {
        jy += Math.floor((jDayNo - 1) / 365);
        jDayNo = (jDayNo - 1) % 365;
    }
    let i = 0;
    for (; i < 11 && jDayNo >= jDaysInMonth[i]; i += 1) jDayNo -= jDaysInMonth[i];
    return [jy, i + 1, jDayNo + 1];
};

const updatePersianClock = () => {
    const target = document.querySelector('[data-persian-clock]');
    if (!target) return;

    const now = new Date();
    const tehranNow = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Tehran' }));
    const weekdays = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'آدینه', 'شنبه'];
    const months = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
    const [jy, jm, jd] = gregorianToJalali(tehranNow.getFullYear(), tehranNow.getMonth() + 1, tehranNow.getDate());
    const hour = String(tehranNow.getHours()).padStart(2, '0');
    const minute = String(tehranNow.getMinutes()).padStart(2, '0');
    target.textContent = `${weekdays[tehranNow.getDay()]} ${persianDigits(jd)} ${months[jm - 1]} ${persianDigits(jy)}، ساعت ${persianDigits(`${hour}:${minute}`)}`;
};

updatePersianClock();
setInterval(updatePersianClock, 30000);

const isJalaliLeapYear = (year) => {
    const breaks = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
    let jump = 0;
    let previous = breaks[0];
    for (const item of breaks.slice(1)) {
        jump = item - previous;
        if (year < item) break;
        previous = item;
    }
    let leap = ((year - previous + 1) % 33 - 1) % 4;
    if (leap === -1) leap = 4;
    return leap === 0;
};

const jalaliDaysInMonth = (year, month) => {
    if (month <= 6) return 31;
    if (month <= 11) return 30;
    return isJalaliLeapYear(year) ? 30 : 29;
};

const refreshJalaliPicker = (picker) => {
    const yearInput = picker.querySelector('[data-jalali-year]');
    const monthInput = picker.querySelector('[data-jalali-month]');
    const dayInput = picker.querySelector('[data-jalali-day]');
    if (!yearInput || !monthInput || !dayInput) return;

    const year = Number(yearInput.value);
    const month = Number(monthInput.value);
    const selectedDay = Number(dayInput.value);
    const maxDays = jalaliDaysInMonth(year, month);
    dayInput.innerHTML = '';

    for (let day = 1; day <= maxDays; day += 1) {
        const option = document.createElement('option');
        option.value = String(day);
        option.textContent = persianDigits(day);
        if (day === Math.min(selectedDay, maxDays)) option.selected = true;
        dayInput.appendChild(option);
    }
};

const bootJalaliPickers = () => {
    document.querySelectorAll('[data-jalali-picker]').forEach((picker) => {
        const yearInput = picker.querySelector('[data-jalali-year]');
        const monthInput = picker.querySelector('[data-jalali-month]');
        if (!yearInput || !monthInput) return;
        yearInput.addEventListener('change', () => refreshJalaliPicker(picker));
        monthInput.addEventListener('change', () => refreshJalaliPicker(picker));
        refreshJalaliPicker(picker);
    });
};

bootJalaliPickers();
