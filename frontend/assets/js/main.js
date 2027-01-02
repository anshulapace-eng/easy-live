/* ==========================================================================
   Dr. Sahu Endocrinology — Shared Interactive Scripts
   Pure Vanilla JS (no external dependencies required)
   ========================================================================== */

(function () {
  "use strict";

  const STORAGE_KEY = "drSahuLastBooking";

  /* ----------------------------------------------------------------------
     1. Mobile Slide-Out Drawer Navigation
     ---------------------------------------------------------------------- */
  function initDrawer() {
    const toggleBtns = document.querySelectorAll("[data-drawer-toggle]");
    const overlay = document.getElementById("drawerOverlay");
    const drawer = document.getElementById("mobileDrawer");
    const closeBtn = document.getElementById("drawerClose");

    if (!drawer || !overlay) return;

    function openDrawer() {
      drawer.classList.add("is-open");
      overlay.classList.add("is-open");
      drawer.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
      if (closeBtn) closeBtn.focus();
    }

    function closeDrawer() {
      drawer.classList.remove("is-open");
      overlay.classList.remove("is-open");
      drawer.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    }

    toggleBtns.forEach(function (btn) {
      btn.addEventListener("click", openDrawer);
    });
    if (closeBtn) closeBtn.addEventListener("click", closeDrawer);
    overlay.addEventListener("click", closeDrawer);

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && drawer.classList.contains("is-open")) {
        closeDrawer();
      }
    });
  }

  /* ----------------------------------------------------------------------
     2. Helper: Date Formatting
     ---------------------------------------------------------------------- */
  const MONTHS = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
  ];
  const DAYS_FULL = [
    "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"
  ];

  function toISODate(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return y + "-" + m + "-" + day;
  }

  function formatDisplayDate(d) {
    return d.getDate() + " " + MONTHS[d.getMonth()] + " " + d.getFullYear() + " (" + DAYS_FULL[d.getDay()] + ")";
  }

  function addDays(base, days) {
    const copy = new Date(base.getFullYear(), base.getMonth(), base.getDate());
    copy.setDate(copy.getDate() + days);
    return copy;
  }

  /* ----------------------------------------------------------------------
     3. Reusable Interactive Calendar Builder
        - maxDaysAhead: 14 for In-Person Appointments, 7 for Online Consultation
     ---------------------------------------------------------------------- */
  function createCalendar(containerEl, opts) {
    if (!containerEl) return null;

    const today = new Date();
    const minDate = addDays(today, 1); // earliest selectable is tomorrow
    const maxDate = addDays(today, opts.maxDaysAhead || 14);

    let viewYear = minDate.getFullYear();
    let viewMonth = minDate.getMonth();
    let selectedDate = null;

    // Pick first available non-Sunday date as default selection
    for (let i = 1; i <= (opts.maxDaysAhead || 14); i++) {
      const candidate = addDays(today, i);
      if (candidate.getDay() !== 0) {
        selectedDate = candidate;
        break;
      }
    }

    function isAvailable(d) {
      if (d < minDate || d > maxDate) return false;
      if (d.getDay() === 0) return false; // Clinic closed on Sundays
      return true;
    }

    function render() {
      const firstOfMonth = new Date(viewYear, viewMonth, 1);
      const lastOfMonth = new Date(viewYear, viewMonth + 1, 0);
      // Monday-first weekday index (0 = Mon .. 6 = Sun)
      const startOffset = (firstOfMonth.getDay() + 6) % 7;

      const minMonthIdx = minDate.getFullYear() * 12 + minDate.getMonth();
      const maxMonthIdx = maxDate.getFullYear() * 12 + maxDate.getMonth();
      const curMonthIdx = viewYear * 12 + viewMonth;

      const prevDisabled = curMonthIdx <= minMonthIdx ? "disabled" : "";
      const nextDisabled = curMonthIdx >= maxMonthIdx ? "disabled" : "";

      let html =
        '<div class="calendar-header">' +
          '<button type="button" class="calendar-nav-btn" data-cal-prev ' + prevDisabled + ' aria-label="Previous month">' +
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M15 18l-6-6 6-6"/></svg>' +
          '</button>' +
          '<span class="calendar-month">' + MONTHS[viewMonth] + ' ' + viewYear + '</span>' +
          '<button type="button" class="calendar-nav-btn" data-cal-next ' + nextDisabled + ' aria-label="Next month">' +
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M9 18l6-6-6-6"/></svg>' +
          '</button>' +
        '</div>' +
        '<div class="calendar-weekdays">' +
          '<span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>' +
        '</div>' +
        '<div class="calendar-days">';

      // Leading days from previous month
      const prevMonthLast = new Date(viewYear, viewMonth, 0).getDate();
      for (let i = startOffset - 1; i >= 0; i--) {
        html += '<span class="cal-day is-outside">' + (prevMonthLast - i) + '</span>';
      }

      // Current month days
      for (let day = 1; day <= lastOfMonth.getDate(); day++) {
        const d = new Date(viewYear, viewMonth, day);
        const avail = isAvailable(d);
        const isSel = selectedDate && toISODate(d) === toISODate(selectedDate);
        if (avail) {
          html += '<button type="button" class="cal-day is-available' + (isSel ? ' is-selected' : '') + '" data-date="' + toISODate(d) + '" aria-pressed="' + (isSel ? 'true' : 'false') + '">' + day + '</button>';
        } else {
          html += '<span class="cal-day is-disabled">' + day + '</span>';
        }
      }

      // Trailing days to complete last row
      const totalCells = startOffset + lastOfMonth.getDate();
      const remainder = totalCells % 7;
      if (remainder !== 0) {
        for (let t = 1; t <= 7 - remainder; t++) {
          html += '<span class="cal-day is-outside">' + t + '</span>';
        }
      }

      html += '</div>' +
        '<div class="calendar-legend">' +
          '<span><i class="legend-dot unavailable"></i>Unavailable</span>' +
          '<span><i class="legend-dot available"></i>Available</span>' +
          '<span><i class="legend-dot selected"></i>Selected</span>' +
        '</div>';

      containerEl.innerHTML = html;

      const prevBtn = containerEl.querySelector("[data-cal-prev]");
      const nextBtn = containerEl.querySelector("[data-cal-next]");
      if (prevBtn) {
        prevBtn.addEventListener("click", function () {
          viewMonth--;
          if (viewMonth < 0) {
            viewMonth = 11;
            viewYear--;
          }
          render();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener("click", function () {
          viewMonth++;
          if (viewMonth > 11) {
            viewMonth = 0;
            viewYear++;
          }
          render();
        });
      }

      containerEl.querySelectorAll(".cal-day.is-available").forEach(function (btn) {
        btn.addEventListener("click", function () {
          const parts = btn.getAttribute("data-date").split("-");
          selectedDate = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
          render();
          if (opts.onChange) opts.onChange(selectedDate);
        });
      });
    }

    render();
    return {
      getSelectedDate: function () { return selectedDate; }
    };
  }

  /* ----------------------------------------------------------------------
     4. In-Person Appointment Scheduler (appointments.html)
     ---------------------------------------------------------------------- */
  function initAppointmentForm() {
    const form = document.getElementById("appointmentForm");
    if (!form) return;

    const cal = createCalendar(document.getElementById("appointmentCalendar"), {
      maxDaysAhead: 14
    });

    const slotButtons = Array.from(form.querySelectorAll(".time-slot-btn"));
    let selectedTime = "01:15 PM";

    // Sync initial selected button
    slotButtons.forEach(function (btn) {
      if (btn.classList.contains("is-selected")) {
        selectedTime = btn.getAttribute("data-time") || btn.textContent.trim();
      }
      btn.addEventListener("click", function () {
        if (btn.disabled) return;
        slotButtons.forEach(function (b) { b.classList.remove("is-selected"); });
        btn.classList.add("is-selected");
        selectedTime = btn.getAttribute("data-time") || btn.textContent.trim();
      });
    });

    const errorBanner = document.getElementById("formErrorBanner");

    function ensurePanelOpen(el) {
      if (!el) return;
      const panel = el.closest(".accordion-panel");
      if (panel && !panel.classList.contains("is-open")) {
        panel.classList.add("is-open");
        const hdr = form.querySelector('[aria-controls="' + panel.id + '"]');
        if (hdr) hdr.setAttribute("aria-expanded", "true");
      }
    }

    function showError(msg, targetEl) {
      if (targetEl) ensurePanelOpen(targetEl);
      if (!errorBanner) return;
      errorBanner.textContent = msg;
      errorBanner.classList.add("is-visible");
      errorBanner.scrollIntoView({ behavior: "smooth", block: "center" });
    }

    function clearErrors() {
      if (errorBanner) {
        errorBanner.textContent = "";
        errorBanner.classList.remove("is-visible");
      }
      form.querySelectorAll(".is-invalid").forEach(function (el) {
        el.classList.remove("is-invalid");
      });
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      clearErrors();

      const nameEl = document.getElementById("apptName");
      const surnameEl = document.getElementById("apptSurname");
      const mobileEl = document.getElementById("apptMobile");
      const emailEl = document.getElementById("apptEmail");
      const locationEl = document.getElementById("apptLocation");
      const consentEl = document.getElementById("apptConsent");

      const name = (nameEl.value || "").trim();
      const surname = (surnameEl.value || "").trim();
      const mobile = (mobileEl.value || "").trim();
      const email = (emailEl.value || "").trim();

      if (!name) {
        nameEl.classList.add("is-invalid");
        return showError("Please enter your name to request an appointment.");
      }
      if (!mobile || mobile.replace(/\D/g, "").length < 10) {
        mobileEl.classList.add("is-invalid");
        return showError("Please enter a valid 10-digit mobile number.");
      }
      if (!cal || !cal.getSelectedDate()) {
        return showError("Please select an available date from the calendar.");
      }
      if (!selectedTime) {
        return showError("Please select a preferred time slot.");
      }
      if (!consentEl.checked) {
        return showError("Please confirm the mobile number consent checkbox before submitting.");
      }

      const consultType = form.querySelector('input[name="consultType"]:checked');
      const apptFor = form.querySelector('input[name="appointmentFor"]:checked');

      const booking = {
        mode: "In-Person",
        name: surname ? name + " " + surname : name,
        mobile: mobile.startsWith("+") ? mobile : "+91 " + mobile,
        email: email || "Not provided",
        date: formatDisplayDate(cal.getSelectedDate()),
        time: selectedTime,
        location: locationEl ? locationEl.value : "GK-1, New Delhi",
        consultType: consultType ? consultType.value : "New Consultation",
        appointmentFor: apptFor ? apptFor.value : "Self"
      };

      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(booking));
      } catch (err) {
        // Ignore storage errors in restricted contexts
      }

      window.location.href = "appointment-confirmation.html";
    });
  }

  /* ----------------------------------------------------------------------
     5. Online Consultation Scheduler (online-consultation.html)
     ---------------------------------------------------------------------- */
  function initOnlineForm() {
    const form = document.getElementById("onlineForm");
    if (!form) return;

    const cal = createCalendar(document.getElementById("onlineCalendar"), {
      maxDaysAhead: 7
    });

    const slotButtons = Array.from(form.querySelectorAll(".time-slot-btn"));
    let selectedTime = "09:30 AM";

    slotButtons.forEach(function (btn) {
      if (btn.classList.contains("is-selected")) {
        selectedTime = btn.getAttribute("data-time") || "09:30 AM";
      }
      btn.addEventListener("click", function () {
        if (btn.disabled || btn.classList.contains("is-filled")) return;
        slotButtons.forEach(function (b) { b.classList.remove("is-selected"); });
        btn.classList.add("is-selected");
        selectedTime = btn.getAttribute("data-time");
      });
    });

    // Mobile Accordion toggle
    const accHeaders = form.querySelectorAll(".accordion-header");
    accHeaders.forEach(function (hdr) {
      hdr.addEventListener("click", function () {
        const panel = document.getElementById(hdr.getAttribute("aria-controls"));
        if (!panel) return;
        const expanded = hdr.getAttribute("aria-expanded") === "true";
        hdr.setAttribute("aria-expanded", expanded ? "false" : "true");
        panel.classList.toggle("is-open", !expanded);
      });
    });

    const errorBanner = document.getElementById("onlineErrorBanner");

    function ensurePanelOpen(el) {
      if (!el) return;
      const panel = el.closest(".accordion-panel");
      if (panel && !panel.classList.contains("is-open")) {
        panel.classList.add("is-open");
        const hdr = form.querySelector('[aria-controls="' + panel.id + '"]');
        if (hdr) hdr.setAttribute("aria-expanded", "true");
      }
    }

    function showError(msg, targetEl) {
      if (targetEl) ensurePanelOpen(targetEl);
      if (!errorBanner) return;
      errorBanner.textContent = msg;
      errorBanner.classList.add("is-visible");
      errorBanner.scrollIntoView({ behavior: "smooth", block: "center" });
    }

    function clearErrors() {
      if (errorBanner) {
        errorBanner.textContent = "";
        errorBanner.classList.remove("is-visible");
      }
      form.querySelectorAll(".is-invalid").forEach(function (el) {
        el.classList.remove("is-invalid");
      });
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      clearErrors();

      const nameEl = document.getElementById("onlName");
      const surnameEl = document.getElementById("onlSurname");
      const mobileEl = document.getElementById("onlMobile");
      const emailEl = document.getElementById("onlEmail");
      const ageEl = document.getElementById("onlAge");
      const genderEl = document.getElementById("onlGender");
      const consentEl = document.getElementById("onlConsent");

      const name = (nameEl.value || "").trim();
      const surname = (surnameEl.value || "").trim();
      const mobile = (mobileEl.value || "").trim();
      const email = (emailEl.value || "").trim();

      if (!name) {
        nameEl.classList.add("is-invalid");
        return showError("Please enter your name.", nameEl);
      }
      if (!surname) {
        surnameEl.classList.add("is-invalid");
        return showError("Please enter your surname.", surnameEl);
      }
      if (!mobile || mobile.replace(/\D/g, "").length < 10) {
        mobileEl.classList.add("is-invalid");
        return showError("Please enter a valid 10-digit mobile number.", mobileEl);
      }
      if (!email || email.indexOf("@") === -1) {
        emailEl.classList.add("is-invalid");
        return showError("Please enter a valid email address.", emailEl);
      }
      if (!ageEl.value) {
        ageEl.classList.add("is-invalid");
        return showError("Please select your age.", ageEl);
      }
      if (!genderEl.value) {
        genderEl.classList.add("is-invalid");
        return showError("Please select your gender.", genderEl);
      }
      if (!cal || !cal.getSelectedDate()) {
        return showError("Please select an available date within the next 7 days.");
      }
      if (!selectedTime) {
        return showError("Please select an available time slot.");
      }
      if (!consentEl.checked) {
        return showError("Please confirm the mobile number consent checkbox before submitting.");
      }

      const booking = {
        mode: "Online Video Consultation",
        name: name + " " + surname,
        mobile: "+91 " + mobile,
        email: email,
        date: formatDisplayDate(cal.getSelectedDate()),
        time: selectedTime + " IST",
        location: "Online Video Consultation"
      };

      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(booking));
      } catch (err) {
        // Ignore storage errors
      }

      window.location.href = "appointment-confirmation.html";
    });
  }

  /* ----------------------------------------------------------------------
     6. Appointment Confirmation Hydration (appointment-confirmation.html)
     ---------------------------------------------------------------------- */
  function initConfirmationPage() {
    const marker = document.getElementById("confirmationSheet");
    if (!marker) return;

    let booking = null;
    try {
      const raw = sessionStorage.getItem(STORAGE_KEY);
      if (raw) booking = JSON.parse(raw);
    } catch (err) {
      booking = null;
    }

    if (booking) {
      const setVal = function (id, val) {
        const el = document.getElementById(id);
        if (el && val) el.textContent = val;
      };
      setVal("cfName", booking.name);
      setVal("cfMobile", booking.mobile);
      setVal("cfEmail", booking.email);
      setVal("cfDate", booking.date);
      setVal("cfTime", booking.time);
      setVal("cfLocation", booking.location);
    }

    const printBtn = document.getElementById("btnPrintPage");
    const pdfBtn = document.getElementById("btnSavePdf");
    if (printBtn) {
      printBtn.addEventListener("click", function () { window.print(); });
    }
    if (pdfBtn) {
      pdfBtn.addEventListener("click", function () { window.print(); });
    }
  }

  /* ----------------------------------------------------------------------
     7. Boot
     ---------------------------------------------------------------------- */
  document.addEventListener("DOMContentLoaded", function () {
    initDrawer();
    initAppointmentForm();
    initOnlineForm();
    initConfirmationPage();
  });
})();
