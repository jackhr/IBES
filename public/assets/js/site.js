/*
 * Ibes Car Rental: the whole site's script. Plain JavaScript, no libraries.
 *   - DatePicker: the pick-up/return date and time pickers (phones get their own built-in picker)
 *   - Dialog:     the pop-up messages ("Taxi Request Sent", "Send Failed")
 *   - the home page search (→ the HQ Rentals booking page), the contact and taxi forms (with hCaptcha),
 *     the FAQ, the mobile menu, and the page-view count for the admin dashboard
 */

const STATE = {
    pickUpFP: null,
    returnFP: null
};

// ---------------------------------------------------------------------------------------------------------
// Small DOM helpers

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
const on = (selector, event, handler) => $$(selector).forEach((el) => el.addEventListener(event, handler));

/** Escape text for use inside HTML built in this file. */
function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

function isHidden(el) {
    return el.classList.contains('is-hidden') || getComputedStyle(el).display === 'none';
}

function show(el) {
    el.classList.remove('is-hidden');
    el.style.display = '';
    if (getComputedStyle(el).display === 'none') el.style.display = 'block';
}

function hide(el) {
    el.style.display = 'none';
}

/** Slide an element open or closed (like the old jQuery slideToggle, 400 ms). */
function slideToggle(el, duration = 400) {
    const opening = isHidden(el);
    if (opening) show(el);
    const full = el.scrollHeight;
    el.style.overflow = 'hidden';
    el.style.height = (opening ? 0 : full) + 'px';
    el.getBoundingClientRect(); // start the transition from here
    el.style.transition = `height ${duration}ms ease`;
    el.style.height = (opening ? full : 0) + 'px';
    clearTimeout(el._slideTimer);
    el._slideTimer = setTimeout(() => {
        el.style.transition = el.style.height = el.style.overflow = '';
        if (!opening) hide(el);
    }, duration);
}

async function postJSON(url, data) {
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    return response.json();
}

// ---------------------------------------------------------------------------------------------------------
// Dialog: a small pop-up. Dialog.fire({ icon, title, text, loading, timer, showCancelButton, ... })
// resolves to { isConfirmed } when it closes. A new dialog replaces the one on screen.

const Dialog = {
    current: null,

    fire({ icon = '', title = '', text = '', loading = false, timer = 0, showCancelButton = false,
        confirmButtonText = 'OK', cancelButtonText = 'Cancel' } = {}) {
        this.close(false);
        return new Promise((resolve) => {
            const backdrop = document.createElement('div');
            backdrop.className = 'dialog-backdrop';
            backdrop.innerHTML = `
                <div class="dialog-popup" role="dialog" aria-modal="true" aria-labelledby="dialog-title">
                    ${icon ? `<div class="dialog-icon dialog-icon-${esc(icon)}" aria-hidden="true"></div>` : ''}
                    ${title ? `<h2 class="dialog-title" id="dialog-title">${esc(title)}</h2>` : ''}
                    ${text ? `<div class="dialog-text">${esc(text)}</div>` : ''}
                    <div class="dialog-actions">
                        ${loading ? '<div class="dialog-loader" aria-label="Loading"></div>' : `
                        <button type="button" class="dialog-confirm">${esc(confirmButtonText)}</button>
                        ${showCancelButton ? `<button type="button" class="dialog-cancel">${esc(cancelButtonText)}</button>` : ''}`}
                    </div>
                </div>`;
            document.body.appendChild(backdrop);
            document.body.classList.add('dialog-open');
            requestAnimationFrame(() => backdrop.classList.add('is-shown'));

            const dialog = { backdrop, resolve, timer: null, onKey: null };
            this.current = dialog;
            dialog.onKey = (event) => { if (event.key === 'Escape' && !loading) this.close(false); };
            document.addEventListener('keydown', dialog.onKey);
            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop && !loading) this.close(false);
            });
            $('.dialog-confirm', backdrop)?.addEventListener('click', () => this.close(true));
            $('.dialog-cancel', backdrop)?.addEventListener('click', () => this.close(false));
            $('.dialog-confirm', backdrop)?.focus();
            if (timer) dialog.timer = setTimeout(() => this.close(false), timer);
        });
    },

    close(isConfirmed) {
        const dialog = this.current;
        if (!dialog) return;
        this.current = null;
        clearTimeout(dialog.timer);
        document.removeEventListener('keydown', dialog.onKey);
        document.body.classList.remove('dialog-open');
        dialog.backdrop.remove();
        dialog.resolve({ isConfirmed });
    }
};

// ---------------------------------------------------------------------------------------------------------
// DatePicker: replaces a text input with a date + time picker (dates from today on).
//   picker.selectedDates[0]  the chosen Date
//   picker.input.value       "2026-12-24T14:30"            (sent to the server)
//   picker.altInput.value    "December 24, 2026 02:30 PM"  (shown to the visitor)

const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const WEEKDAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
const pad = (n) => String(n).padStart(2, '0');
const isPhone = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

class DatePicker {
    constructor(input) {
        this.input = input;
        this.selectedDates = [];
        this.minDate = new Date();
        this.minDate.setHours(0, 0, 0, 0);
        this.hour = 12;
        this.minute = 0;

        // The visible input; the original becomes a hidden field holding "Y-m-dTH:i".
        this.altInput = document.createElement('input');
        this.altInput.className = input.className + ' form-control input';
        this.altInput.placeholder = input.placeholder;
        this.altInput.type = 'text';
        this.altInput.readOnly = true;
        input.type = 'hidden';
        input.after(this.altInput);

        const initial = this.parse(input.value);
        if (initial) this.setDate(initial);

        if (isPhone) {
            // Phones: use the phone's own date and time picker.
            this.altInput.type = 'hidden';
            this.mobileInput = document.createElement('input');
            this.mobileInput.type = 'datetime-local';
            this.mobileInput.className = input.className + ' flatpickr-mobile';
            this.mobileInput.min = this.minDate.getFullYear() + '-' + pad(this.minDate.getMonth() + 1) + '-' + pad(this.minDate.getDate()) + 'T00:00';
            this.mobileInput.step = '300';
            if (initial) this.mobileInput.value = this.input.value;
            input.after(this.mobileInput);
            this.mobileInput.addEventListener('change', () => {
                const date = this.mobileInput.value ? new Date(this.mobileInput.value) : null;
                if (date && !isNaN(date)) this.setDate(date);
            });
            return;
        }

        this.view = new Date((initial || new Date()).getFullYear(), (initial || new Date()).getMonth(), 1);
        this.altInput.addEventListener('click', () => this.open());
        this.altInput.addEventListener('focus', () => this.open());
        this.altInput.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') this.close();
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.open(); }
        });
        document.addEventListener('mousedown', (event) => {
            if (this.calendar && !this.calendar.contains(event.target) && event.target !== this.altInput) this.close();
        });
        window.addEventListener('resize', () => this.position());
    }

    parse(value) {
        const m = /^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})$/.exec(value || '');
        return m ? new Date(+m[1], +m[2] - 1, +m[3], +m[4], +m[5]) : null;
    }

    setDate(date) {
        this.selectedDates = [date];
        this.hour = date.getHours();
        this.minute = date.getMinutes();
        const h12 = this.hour % 12 || 12;
        this.input.value = `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(this.hour)}:${pad(this.minute)}`;
        this.altInput.value = `${MONTHS[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()} ${pad(h12)}:${pad(this.minute)} ${this.hour < 12 ? 'AM' : 'PM'}`;
        this.altInput.dispatchEvent(new Event('change', { bubbles: true }));
    }

    clear() {
        this.selectedDates = [];
        this.input.value = this.altInput.value = '';
        if (this.mobileInput) this.mobileInput.value = '';
    }

    open() {
        if (!this.calendar) {
            this.calendar = document.createElement('div');
            this.calendar.className = 'datepicker';
            this.calendar.addEventListener('mousedown', (event) => {
                if (event.target.tagName !== 'INPUT') event.preventDefault(); // keep focus in the field
            });
            document.body.appendChild(this.calendar);
        }
        this.render();
        this.calendar.classList.add('is-open');
        this.position();
    }

    close() {
        this.calendar?.classList.remove('is-open');
    }

    position() {
        if (!this.calendar?.classList.contains('is-open')) return;
        const box = this.altInput.getBoundingClientRect();
        this.calendar.style.top = (box.bottom + window.scrollY + 2) + 'px';
        this.calendar.style.left = Math.max(4, Math.min(box.left + window.scrollX, document.documentElement.clientWidth - this.calendar.offsetWidth - 4)) + 'px';
    }

    render() {
        const year = this.view.getFullYear();
        const month = this.view.getMonth();
        const selected = this.selectedDates[0];
        const today = new Date();
        const sameDay = (a, b) => a && b && a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
        const canGoBack = new Date(year, month, 1) > this.minDate;

        let days = '';
        const first = new Date(year, month, 1 - new Date(year, month, 1).getDay());
        for (let i = 0; i < 42; i++) {
            const day = new Date(first.getFullYear(), first.getMonth(), first.getDate() + i);
            const classes = ['datepicker-day'];
            if (day.getMonth() !== month) classes.push(day < this.view ? 'is-prev' : 'is-next');
            if (day < this.minDate) classes.push('is-disabled');
            if (sameDay(day, today)) classes.push('is-today');
            if (sameDay(day, selected)) classes.push('is-selected');
            days += `<span class="${classes.join(' ')}" data-date="${day.getFullYear()}-${day.getMonth()}-${day.getDate()}" aria-label="${MONTHS[day.getMonth()]} ${day.getDate()}, ${day.getFullYear()}">${day.getDate()}</span>`;
        }

        const h12 = this.hour % 12 || 12;
        this.calendar.innerHTML = `
            <div class="datepicker-month">
                <span class="datepicker-prev${canGoBack ? '' : ' is-disabled'}" aria-label="Previous month"><svg viewBox="0 0 17 17"><path d="M5.207 8.471l7.146 7.147-0.707 0.707-7.853-7.854 7.854-7.853 0.707 0.707-7.147 7.146z"></path></svg></span>
                <span class="datepicker-title">${MONTHS[month]} <span>${year}</span></span>
                <span class="datepicker-next" aria-label="Next month"><svg viewBox="0 0 17 17"><path d="M13.207 8.472l-7.854 7.854-0.707-0.707 7.146-7.146-7.146-7.148 0.707-0.707 7.854 7.854z"></path></svg></span>
            </div>
            <div class="datepicker-weekdays">${WEEKDAYS.map((d) => `<span>${d}</span>`).join('')}</div>
            <div class="datepicker-days">${days}</div>
            <div class="datepicker-time">
                <input class="datepicker-hour" type="number" min="1" max="12" step="1" value="${pad(h12)}" aria-label="Hour">
                <span class="datepicker-separator">:</span>
                <input class="datepicker-minute" type="number" min="0" max="59" step="5" value="${pad(this.minute)}" aria-label="Minute">
                <span class="datepicker-ampm" title="Click to toggle">${this.hour < 12 ? 'AM' : 'PM'}</span>
            </div>`;

        $('.datepicker-prev', this.calendar).addEventListener('click', () => {
            if (!canGoBack) return;
            this.view = new Date(year, month - 1, 1);
            this.render();
        });
        $('.datepicker-next', this.calendar).addEventListener('click', () => {
            this.view = new Date(year, month + 1, 1);
            this.render();
        });
        $$('.datepicker-day:not(.is-disabled)', this.calendar).forEach((el) => el.addEventListener('click', () => {
            const [y, m, d] = el.dataset.date.split('-').map(Number);
            this.setDate(new Date(y, m, d, this.hour, this.minute));
            this.view = new Date(y, m, 1);
            this.render();
        }));

        const hourInput = $('.datepicker-hour', this.calendar);
        const minuteInput = $('.datepicker-minute', this.calendar);
        const applyTime = () => {
            let h = Math.min(12, Math.max(1, parseInt(hourInput.value, 10) || 12));
            const pm = this.hour >= 12;
            this.hour = (h % 12) + (pm ? 12 : 0);
            this.minute = Math.min(59, Math.max(0, parseInt(minuteInput.value, 10) || 0));
            hourInput.value = pad(h);
            minuteInput.value = pad(this.minute);
            this.applyTimeToSelection();
        };
        hourInput.addEventListener('change', applyTime);
        minuteInput.addEventListener('change', applyTime);
        $('.datepicker-ampm', this.calendar).addEventListener('click', (event) => {
            this.hour = (this.hour + 12) % 24;
            event.currentTarget.textContent = this.hour < 12 ? 'AM' : 'PM';
            this.applyTimeToSelection();
        });
    }

    applyTimeToSelection() {
        const date = this.selectedDates[0];
        if (date) this.setDate(new Date(date.getFullYear(), date.getMonth(), date.getDate(), this.hour, this.minute));
    }
}


// ---------------------------------------------------------------------------------------------------------
// hCaptcha (only on pages with a form, and only when the site has keys). The widget calls these by name.

window.captchaDone = () => $$('form[data-form] button[type="submit"]').forEach((b) => { b.disabled = false; });
window.captchaExpired = () => $$('form[data-form] button[type="submit"]').forEach((b) => { b.disabled = true; });

function captchaToken(form) {
    return $('[name="h-captcha-response"]', form)?.value || '';
}

// ---------------------------------------------------------------------------------------------------------
// Page views for the admin dashboard: a random visitor id (kept in this browser) and session id (this tab),
// sent once per page. No cookies.

function newId() {
    if (crypto.randomUUID) return crypto.randomUUID();
    const b = crypto.getRandomValues(new Uint8Array(16));
    b[6] = (b[6] & 0x0f) | 0x40;
    b[8] = (b[8] & 0x3f) | 0x80;
    const h = Array.from(b, (x) => x.toString(16).padStart(2, '0')).join('');
    return `${h.slice(0, 8)}-${h.slice(8, 12)}-${h.slice(12, 16)}-${h.slice(16, 20)}-${h.slice(20)}`;
}

function storedId(storage, key) {
    let value = storage.getItem(key);
    if (!value) {
        value = newId();
        storage.setItem(key, value);
    }
    return value;
}

function trackPageView() {
    try {
        const body = JSON.stringify({
            visitorId: storedId(localStorage, 'ibes_visitor_id'),
            sessionId: storedId(sessionStorage, 'ibes_session_id'),
            path: location.pathname,
            fullUrl: location.href,
            queryString: location.search,
            referrer: document.referrer,
            language: navigator.language || '',
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || '',
            viewportWidth: window.innerWidth,
            viewportHeight: window.innerHeight,
            screenWidth: window.screen?.width ?? null,
            screenHeight: window.screen?.height ?? null
        });
        if (navigator.sendBeacon?.('/api/visitor-events', new Blob([body], { type: 'application/json' }))) return;
        fetch('/api/visitor-events', { method: 'POST', keepalive: true, headers: { 'Content-Type': 'application/json' }, body }).catch(() => {});
    } catch (e) {
        // Counting a visit must never break the page.
    }
}

// ---------------------------------------------------------------------------------------------------------
// Page behaviour

document.addEventListener('DOMContentLoaded', () => {
    if (document.body.hasAttribute('data-track-visit')) trackPageView();

    // Mobile menu
    const setMenu = (open) => {
        document.documentElement.classList.toggle('viewing-hamburger-menu', open);
        const button = $('#hamburger-button');
        button?.setAttribute('aria-expanded', String(open));
        button?.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        $('#hamburger-nav')?.setAttribute('aria-hidden', String(!open));
    };
    on('#hamburger-button', 'click', () => setMenu(!document.documentElement.classList.contains('viewing-hamburger-menu')));
    on('#close-hamburger', 'click', () => setMenu(false));
    on('.header-overlay', 'click', () => setMenu(false));
    on('#hamburger-nav a', 'click', () => setMenu(false));

    // Date pickers: the home page search and the taxi form
    const pickUpInput = $('#pick-up-flatpickr');
    const returnInput = $('#return-flatpickr');
    if (pickUpInput) STATE.pickUpFP = new DatePicker(pickUpInput);
    if (returnInput) STATE.returnFP = new DatePicker(returnInput);
    $$('input[data-datepicker]').forEach((input) => { input._picker = new DatePicker(input); });

    // Home page: pick-up / return location drop-downs
    const closeSelects = () => {
        $$('.custom-select').forEach((el) => el.classList.remove('active'));
        document.documentElement.classList.remove('viewing-custom-select-options');
    };
    const choose = (select, option) => {
        $$('.custom-select-options span', select).forEach((el) => el.classList.toggle('selected', el.textContent === option));
        $(':scope > span', select).textContent = option;
    };
    on('.custom-select', 'click', function (event) {
        event.stopPropagation();
        const opening = !this.classList.contains('active');
        closeSelects();
        if (opening) {
            this.classList.add('active');
            document.documentElement.classList.add('viewing-custom-select-options');
        }
    });
    on('.custom-select-options span', 'click', function (event) {
        event.stopPropagation();
        const select = this.closest('.custom-select');
        choose(select, this.textContent);
        // While "Return to the same location" is ticked, the return place follows the pick-up place.
        if (select.classList.contains('pick-up') && $('#return-to-same-location')?.checked) {
            $$('.custom-select.return').forEach((el) => choose(el, this.textContent));
        }
        closeSelects();
    });
    document.addEventListener('click', closeSelects);

    // "Return to the same location" checkbox
    on('.checkbox-container', 'click', function (event) {
        event.preventDefault(); // the label would otherwise toggle the hidden checkbox a second time
        const checkbox = $('input', this);
        checkbox.checked = !checkbox.checked;
        $$('.custom-select.return').forEach((el) => el.classList.toggle('is-hidden', checkbox.checked));
    });

    // Home page: "Find a Vehicle" → the booking page, with what was chosen
    on('#intro-section form', 'submit', (event) => {
        event.preventDefault();
        const query = new URLSearchParams();
        const pickUp = $('#intro-section .custom-select.pick-up > span').textContent;
        const returnTo = $('#intro-section .custom-select.return > span').textContent;
        if (pickUp !== 'Choose Location') query.set('pickUpLocation', pickUp);
        if (!$('#return-to-same-location').checked && returnTo !== 'Choose Location') query.set('returnLocation', returnTo);
        if (pickUpInput?.value) query.set('pickUpDate', pickUpInput.value);
        if (returnInput?.value) query.set('returnDate', returnInput.value);
        location.href = '/reservation' + (query.toString() ? '?' + query.toString() : '');
    });

    // FAQ
    on('.faq', 'click', function () {
        this.classList.toggle('open');
        $('.faq-answer-wrap', this)?.classList.toggle('open');
    });

    // Taxi form: the special-requirements box appears twice (phone and desktop layouts); keep both the same.
    on('textarea[data-mirror]', 'input', function () {
        const other = $(this.dataset.mirror);
        if (other) other.value = this.value;
    });

    // Contact and taxi forms
    const forms = {
        contact: { url: '/api/contact', title: 'Message Sent', text: 'Thanks for reaching out. Our team will respond shortly.' },
        taxi: { url: '/api/taxi', title: 'Taxi Request Sent', text: 'Thanks. We will reply with confirmation details shortly.' }
    };
    on('form[data-form]', 'submit', async function (event) {
        event.preventDefault();
        const form = this;
        const kind = forms[form.dataset.form];
        const button = $('button[type="submit"]', form);
        const captchaOn = Boolean($('.h-captcha', form));
        const token = captchaToken(form);
        if ($$('input[data-datepicker]', form).some((input) => !input.value)) {
            Dialog.fire({ icon: 'warning', title: 'Incomplete form', text: 'Please choose the pick up time.' });
            return;
        }
        if (captchaOn && !token) {
            Dialog.fire({ icon: 'error', title: 'Verification Required', text: 'Please complete the captcha check before submitting.' });
            return;
        }
        const data = {};
        $$('input[name], textarea[name]', form).forEach((field) => {
            if (field.name !== 'h-captcha-response' && field.name !== 'g-recaptcha-response') data[field.name] = field.value;
        });
        data.captchaToken = token;

        const label = button.textContent;
        button.disabled = true;
        button.textContent = form.dataset.sending;
        let result;
        try {
            result = await postJSON(kind.url, data);
        } catch (e) {
            result = { success: false };
        }
        button.textContent = label;
        if (result.success) {
            form.reset();
            $$('input[data-datepicker]', form).forEach((input) => input._picker?.clear());
            await Dialog.fire({ icon: 'success', title: kind.title, text: kind.text });
        } else {
            const text = result.status === 422 || result.status === 429 ? result.message : 'Unable to send right now. Please try again.';
            await Dialog.fire({ icon: 'error', title: 'Send Failed', text });
        }
        if (captchaOn && window.hcaptcha) {
            window.hcaptcha.reset();
            button.disabled = true;
        } else {
            button.disabled = false;
        }
    });
});
