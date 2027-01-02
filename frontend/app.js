const root = document.querySelector('#app');
const pages = {
  home: '/', appointment: '/appointments', confirmation: '/appointment-confirmation',
  about: '/about', doctor: '/about/drsahu', locations: '/locations',
  gk: '/locations/greaterkailash1', panchsheel: '/locations/panchsheelpark',
  online: '/online-consultation', manual: '/online-consultation/manual',
  enquiries: '/enquiries', disclaimer: '/disclaimer'
};
const phone = '+91-9718-438-375';
const landline = '+91-11-4265-7777';
const disclaimerText = 'The information contained on this page is provided solely for informational purposes regarding professional qualifications, training, and current consultation locations. Publication of such information shall not be construed as solicitation, advertisement, or inducement to obtain a professional opinion, consultation, or treatment from Dr. Sahu.';
let selectedDate = null;
let selectedTime = '';
let viewMonth = new Date();

const pathFor = key => pages[key] || '/';
function navigate(path) {
  history.pushState({}, '', path);
  selectedDate = null;
  selectedTime = '';
  render();
  window.scrollTo(0, 0);
}
function link(key, text, cls = '') { return `<a class="${cls}" href="${pathFor(key)}" data-route="${pathFor(key)}">${text}</a>`; }
function brand(extra = '') { return `<a class="brand ${extra}" href="/" data-route="/" aria-label="Dr. Sahu home"><img src="assets/brand-crop.png" alt="Dr. Sahu Endocrinology"></a>`; }
function header(active) {
  const nav = [['home','Home'],['about','About'],['locations','Locations'],['online','Online Consultation']];
  return `<header class="site-header">${brand()}<nav class="nav" id="site-nav" aria-label="Main navigation">${nav.map(([key,label]) => link(key,label,active===key?'active':'')).join('')}</nav><div class="nav-actions"><a class="round-link" href="https://wa.me/919718438375" aria-label="WhatsApp">◉</a><a class="round-link" href="tel:+919718438375" aria-label="Call mobile">▯</a><a class="round-link phone" href="tel:+911142657777" aria-label="Call office">☎</a><button class="menu-toggle" aria-label="Open menu" aria-expanded="false">☰</button></div></header>`;
}
function footer() {
  return `<footer class="site-footer"><div class="footer-main"><div class="footer-logo">${brand()}</div>${link('appointment','▦ &nbsp; APPOINTMENTS','button')}<div class="contact-mini"><b>Enquiries</b><div class="contact-items"><a href="https://wa.me/919718438375">◉ WhatsApp</a><a href="tel:+919718438375">▯ Mobile</a><a href="tel:+911142657777">☎ Landline</a></div></div><div class="hours-mini">◷ &nbsp; Mon – Sat<br>10 AM – 5 PM</div></div><div class="copyright">© 2024 Dr. Sahu. All rights reserved. <a href="${pathFor('disclaimer')}" data-route="${pathFor('disclaimer')}">| &nbsp; Disclaimer</a></div></footer>`;
}
function shell(content, active = '') { return `${header(active)}<main class="page">${content}</main>${footer()}`; }
function title(text) { return `<h1 class="page-title">${text}</h1>`; }
function homePage() {
  return shell(`<section class="hero-home"><h1 class="hero-name">Dr. Sahu</h1><p class="specialty">DM ENDOCRINOLOGY</p><p class="subtitle">Consultant Endocrinologist</p>${link('appointment','▦ &nbsp; APPOINTMENTS','button')}<div class="quick-meta"><span>♧ &nbsp; Delhi</span><span>▣ &nbsp; Online Consultation</span></div><h2 class="section-title">CONSULTATION CHAMBERS</h2><div class="chambers"><article class="chamber-card"><span class="symbol">♙</span><h3>GK I, New Delhi</h3><p>Mon – Sat</p><p>With appointment</p>${link('gk','⌖ &nbsp; VIEW LOCATION','text-link')}</article><article class="chamber-card"><span class="symbol">♙</span><h3>Panchsheel Park, New Delhi</h3><p>Tues / Thu</p><p>With appointment</p>${link('panchsheel','⌖ &nbsp; VIEW LOCATION','text-link')}</article></div></section><section class="section specialties"><h2 class="section-title">ENDOCRINOLOGY</h2><div class="specialty-grid"><div class="specialty-item"><strong>♧</strong>Thyroid<br>Disorders</div><div class="specialty-item"><strong>▣</strong>Diabetes &amp;<br>Metabolism</div><div class="specialty-item"><strong>♧</strong>Obesity &amp;<br>Metabolism</div><div class="specialty-item"><strong>⚥</strong>Hormones</div><div class="specialty-item"><strong>♧</strong>Pituitary &amp;<br>Adrenal</div></div></section>`, 'home');
}
function appointmentForm(online = false) {
  const duration = online ? '1 week' : '2 weeks';
  const heading = online ? 'ONLINE CONSULTATION' : 'APPOINTMENT SCHEDULER';
  const warnings = online ? [
    'Online consultation requests are currently available for the next 1 week.',
    'For appointments beyond this booking window, or for assistance with scheduling, cancellation, or rescheduling, kindly contact the office.',
    'Please ensure that the mobile number entered is correct. We will use this number for appointment communication and may request your clinical concerns, recent investigations, prescriptions, and relevant medical records before the consultation.'
  ] : [
    `Online calendar shows appointments available for the next 2 weeks. For appointments beyond 2 weeks, or for cancellation / rescheduling, kindly contact the office.`,
    'Please ensure the mobile number entered is correct. We will be sending appointment confirmation and directions, and may request your clinical concerns, recent investigations, and current prescriptions before your consultation.'
  ];
  return shell(`<section class="content">${title(heading)}${online?'<p style="text-align:center;color:#bd7a2c;font-weight:700">SCHEDULER FOR VIDEO CONSULTATION</p>':''}<div class="two-column"><aside class="welcome"><h3>Welcome.</h3><ol>${warnings.map(x=>`<li>${x}</li>`).join('')}</ol><div class="location-tag">⌖ &nbsp; GK I, New Delhi</div></aside><form class="panel" id="appointment-form"><h2 class="form-title">PATIENT INFORMATION</h2><div class="form-grid"><div class="field"><label for="name">Name <span class="required">*</span></label><input id="name" name="name" required placeholder="Enter your name"></div><div class="field"><label for="surname">Surname</label><input id="surname" name="surname" placeholder="Enter your surname"></div><div class="field"><label for="mobile">Mobile Number <span class="required">*</span></label><input id="mobile" name="mobile" type="tel" required pattern="[+0-9() -]{7,}" placeholder="Enter mobile number"></div><div class="field"><label for="email">Email</label><input id="email" name="email" type="email" placeholder="Enter email address"></div><div class="field"><label for="age">Age</label><input id="age" name="age" type="number" min="1" max="120" placeholder="Enter age"></div><div class="field"><label for="gender">Gender</label><select id="gender" name="gender"><option value="">Select</option><option>Female</option><option>Male</option><option>Other</option><option>Prefer not to say</option></select></div></div><div class="form-row"><h3 class="subheading">CONSULTATION TYPE</h3><div class="radio-group"><label><input type="radio" name="type" value="New Consultation" required> New Consultation</label><label><input type="radio" name="type" value="Follow-up Consultation"> Follow-up Consultation</label></div></div><div class="form-row"><h3 class="subheading">APPOINTMENT FOR</h3><div class="radio-group"><label><input type="radio" name="for" value="Self" required> Self</label><label><input type="radio" name="for" value="Relative / Family Member"> Relative / Family Member</label></div></div><div class="scheduler-grid"><div class="calendar"><div class="picker-heading">SELECT DATE</div><div class="calendar-controls"><button type="button" data-month="-1" aria-label="Previous month">‹</button><span id="month-label"></span><button type="button" data-month="1" aria-label="Next month">›</button></div><div class="calendar-grid" id="calendar-grid"></div></div><div class="time-picker"><div class="picker-heading">SELECT TIME</div><div class="time-grid" id="time-grid">${['10:00 AM','10:15 AM','10:30 AM','10:45 AM','11:00 AM','11:15 AM','11:30 AM','11:45 AM','12:00 PM','12:15 PM','12:30 PM','12:45 PM','01:00 PM','01:15 PM','01:30 PM'].map(t=>`<button type="button" data-time="${t}">${t}</button>`).join('')}</div></div></div><div class="consent"><label><input type="checkbox" name="consent" required><span>I confirm that the mobile number submitted belongs to me, or that I am authorized by the patient to provide this number. I understand that the Office of Dr. Sahu will use this number for appointment-related communication and requesting relevant health records before the consultation.</span></label></div><input type="hidden" name="appointmentDate"><input type="hidden" name="appointmentTime"><div class="submit-row"><button class="button" type="submit">${online?'REQUEST ONLINE CONSULTATION':'REQUEST APPOINTMENT'}</button></div><p class="status-message" id="form-message" aria-live="polite"></p></form></div>${online?`<p class="status-message">If a scheduler is not suitable, ${link('manual','view online consultation information','text-link')}.</p>`:''}</section>`, online?'online':'');
}
function confirmationPage() {
  const data = JSON.parse(sessionStorage.getItem('appointment') || '{}');
  return shell(`<section class="content">${title('APPOINTMENT REQUEST RECEIVED')}<div class="confirmation"><div class="confirmation-head"><span class="checkmark">✓</span><p>Thank you for scheduling an appointment.</p></div><div class="details-list"><p><b>Patient Name:</b> ${escapeHtml([data.name,data.surname].filter(Boolean).join(' ')||'[Name]')}</p><p><b>Mobile Number:</b> ${escapeHtml(data.mobile||'[Mobile]')}</p><p><b>Email:</b> ${escapeHtml(data.email||'[Email]')}</p><p><b>Appointment Date:</b> ${escapeHtml(data.date||'[Date]')}</p><p><b>Appointment Time:</b> ${escapeHtml(data.time||'[Time]')}</p><p><b>Consultation Chamber:</b> GK-1, New Delhi</p></div><div class="notice"><h3>NEXT STEPS</h3>The office will contact you on the mobile number provided regarding appointment details, directions, and any medical records required before consultation.</div><div class="notice"><h3>RESCHEDULING</h3>If you need to reschedule your appointment, please contact the office as early as possible. Rescheduling is subject to availability.</div><div class="notice"><h3>IMPORTANT</h3>Please ensure that the mobile number submitted is correct and accessible. If we are unable to communicate with you using the mobile number provided, the appointment may be cancelled.<br><br>If any information submitted is incorrect, please contact the office promptly.</div><div class="notice"><h3>OFFICE CONTACT</h3>WhatsApp: ${phone}<br>Mobile: ${phone}<br>Landline: ${landline}</div><p>Thank you.</p></div></section>`);
}
function aboutPage() {
  return shell(`<section class="content">${title('ABOUT THIS WEBSITE')}<div class="prose about-panel"><p>This website has been developed as a source of information regarding consultation availability, consultation chambers, practice locations, online consultation, and appointment scheduling associated with Dr. Sahu's Endocrinology practice.</p><p>This website is maintained solely to facilitate access to consultation-related information and office communication, and is not intended as an advertisement or solicitation of professional services.</p><div style="text-align:right;margin-top:24px">${link('doctor','♙ &nbsp; ABOUT DR. SAHU &nbsp; →','button')}</div></div></section>`, 'about');
}
function doctorPage() {
  const quals = [['DM (Endocrinology)','Sanjay Gandhi Postgraduate Institute of Medical Sciences, Lucknow','2006'],['MD (Internal Medicine)','Institute of Medical Sciences, Banaras Hindu University','2002'],['MBBS','Institute of Medical Sciences, Banaras Hindu University','2000']];
  return shell(`<section class="content">${title('ABOUT DR. SAHU')}<div class="about-panel"><h2>Dr. Sahu</h2><p>Consultant Endocrinologist</p><hr style="border:0;border-top:1px solid var(--line);margin:18px 0"><h3 class="subheading">QUALIFICATIONS</h3><div class="qualifications">${quals.map(q=>`<article class="qualification"><span class="symbol">♧</span><h3>${q[0]}</h3><div>${q[1]}<br><strong>${q[2]}</strong></div></article>`).join('')}</div><h3 class="subheading">CURRENT PRACTICE</h3><div class="practice-row">⌖ &nbsp; GK-1, New Delhi.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Mon – Sat. with Appointments</div><div class="practice-row">⌖ &nbsp; Panchsheel Park, New Delhi.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Tues / Thur ; With Appointments</div><p class="prose" style="text-align:center;margin:24px auto 0">${disclaimerText}</p></div></section>`, 'about');
}
const locationData = {
  gk: {title:'GK-1, NEW DELHI', days:'Mon – Sat', address:'E-339, LGF, E-Block, Greater Kailash – 1, New Delhi – 110048', detailAddress:'E-339, LGF, E-Block, Greater Kailash – 1, New Delhi – 110048'},
  panchsheel: {title:'PANCHSHEEL PARK, NEW DELHI', days:'Tues / Thu', address:'N-110, N-Block, Panchsheel Park, New Delhi – 110017'}
};
function locationCard(key, item) {
  return `<article class="location-card"><div><h3>${item.title}</h3><p><b>Address</b><br>${item.address}</p><p>◷ &nbsp; ${item.days}<br>With appointment</p></div><div class="map-placeholder" aria-label="Map location"><span>⌖</span></div><div class="location-actions"><a class="button button-outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(item.detailAddress||item.address)}">OPEN IN GOOGLE MAPS ↗</a>${link('appointment','▦ &nbsp; BOOK APPOINTMENT','button')}</div></article>`;
}
function locationsPage() { return shell(`<section class="content">${title('LOCATIONS')}<div class="locations-list">${locationCard('gk',locationData.gk)}${locationCard('panchsheel',locationData.panchsheel)}</div></section>`, 'locations'); }
function locationDetail(key) {
  const item = locationData[key];
  return shell(`<section class="content">${link('locations','← Back to Locations','text-link')}${title(item.title)}<div class="location-card"><div><h3>CONSULTATION CHAMBER</h3><p>${item.detailAddress||item.address}</p><h3>CONSULTATION AVAILABILITY</h3><p>${item.days}<br>With appointment</p><div class="location-actions">${link('appointment','▦ &nbsp; BOOK APPOINTMENT','button')}<a class="button button-outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(item.detailAddress||item.address)}">OPEN IN GOOGLE MAPS ↗</a></div></div><div class="map-placeholder"><span>⌖</span></div></div><div class="contact-cards"><a class="contact-card" href="https://wa.me/919718438375">◉<strong>WhatsApp</strong><span>Click to Chat</span></a><a class="contact-card" href="tel:+919718438375">▯<strong>Mobile</strong><span>Click to Call</span></a><a class="contact-card" href="tel:+911142657777">☎<strong>Landline</strong><span>Click to Call</span></a></div></section>`, 'locations');
}
function manualPage() {
  const steps = [['Contact the Office','Call or text the office using the contact details provided below.'],['Appointment Scheduling','An available date and time slot for the video consultation will be communicated to you.'],['Clinical Information & Medical Records','Relevant medical records, investigations, prescriptions, and clinical concerns may be requested before the consultation.'],['Video Consultation','The consultation will be conducted at the scheduled time using the details communicated by the office.']];
  return shell(`<section class="content">${title('ONLINE CONSULTATION')}<p class="prose" style="text-align:center">For patients who are unable to attend the consultation chamber in person, online video consultation may be arranged.</p><div class="step-list">${steps.map((s,i)=>`<article class="step-card"><span class="step-number">${i+1}</span><div><h3>${s[0]}</h3><p>${s[1]}</p></div></article>`).join('')}</div><div style="text-align:center">${link('enquiries','☎ &nbsp; CONTACT OFFICE','button')}</div><p class="status-message">${link('online','Online Scheduler for video consultation →','text-link')}</p></section>`, 'online');
}
function enquiriesPage() {
  return shell(`<section class="content">${title('ENQUIRIES')}<p class="prose" style="text-align:center">For appointments and general enquiries, please contact the office during working hours ( Monday to Saturday, 10 AM to 5 PM ).</p><div class="contact-cards"><article class="contact-card">◉<strong>WhatsApp</strong><span>${phone}</span><p><a class="button button-outline" href="https://wa.me/919718438375">CHAT ON WHATSAPP</a></p></article><article class="contact-card">▯<strong>Mobile</strong><span>${phone}</span><p><a class="button button-outline" href="tel:+919718438375">CLICK TO CALL</a></p></article><article class="contact-card">☎<strong>Landline</strong><span>${landline}</span><p><a class="button button-outline" href="tel:+911142657777">CLICK TO CALL</a></p></article></div><div class="contact-card" style="max-width:500px;margin:auto">◷ <strong>Office Hours</strong><span>Monday to Saturday<br>10:00 AM – 5:00 PM</span></div></section>`, '');
}
function disclaimerPage() {
  return shell(`<section class="content">${title('DISCLAIMER')}<div class="disclaimer-copy"><p>This website is intended solely to provide information regarding consultation availability, consultation chambers, timings, locations, and appointment scheduling associated with Dr. Sahu's endocrinology practice.</p><p>The information contained on this website is provided for informational and appointment-related purposes only. Nothing on this website is intended to constitute solicitation, advertisement, or inducement to obtain a professional opinion, consultation, or treatment from Dr. Sahu.</p><p>Information relating to professional qualifications and credentials, where provided, is published solely for informational purposes and shall not be construed as solicitation, advertisement, or inducement to obtain professional services.</p><p>By using this website, visitors acknowledge that they are accessing the information voluntarily.</p></div></section>`);
}
function escapeHtml(value='') { return String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
function renderrender() {
  const path = location.pathname.replace(/\/$/,'') || '/';
  const active = Object.keys(pages).find(k=>pages[k]===path);
  const view = path==='/appointments' ? appointmentForm(false)
    : path==='/appointment-confirmation' ? confirmationPage()
    : path==='/about' ? aboutpage()
    : path==='/about/drsahu' ? doctorPage()
    : path==='/locations' ? locationsPage()
    : path==='/locations/greaterkailash1' ? locationDetail('gk')
    : path==='/locations/panchsheelpark' ? locationDetail('panchsheel')
    : path==='/online-consultation' ? appointmentForm(true)
    : path==='/online-consultation/manual' ? manualPage()
    : path==='/enquiries' ? enquiriesPage()
    : path==='/disclaimer' ? disclaimerPage()
    : homePage();
  root.innerHTML = view;
  bindShell();
  if (document.querySelector('#calendar-grid')) drawCalendar();
  bindform();
}
function bindShell() {
  document.querySelectorAll('[data-route]').forEach(a=>a.addEventListener('click',e=>{ e.preventDefault(); navigate(a.dataset.route); }));
  const toggle = document.querySelector('.menu-toggle');
  toggle?.addEventListener('click',()=>{
    const nav=document.querySelector('#site-nav'); const open=nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded',String(open)); toggle.textContent=open?'×':'☰';
  });
}
function drawCalendar() {
  const label=document.querySelector('#month-label'); const grid=document.querySelector('#calendar-grid');
  if (!label||!grid) return;
  const y=viewMonth.getFullYear(), m=viewMonth.getMonth();
  label.textContent=new Intl.DateTimeFormat('en',{month:'long',year:'numeric'}).format(viewMonth);
  grid.innerHTML=['M','T','W','T','F','S','S'].map(d=>`<span>${d}</span>`).join('');
  const first=new Date(y,m,1); let start=(first.getDay()+6)%7; const days=new Date(y,m+1,0).getDate();
  for(let i=0;i<start;i++) grid.insertAdjacentHTML('beforeend','<span></span>');
  const today=new Date(); today.setHours(0,0,0,0);
  const max=new Date(today); max.setDate(today.getDate()+(location.pathname==='/online-consultation'?7:14));
  for(let day=1;day<=days;day++) {
    const date=new Date(y,m,day); const disabled=date<today||date>max;
    const iso=`${y}-${String(m+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
    const selected=selectedDate===iso?'selected':'';
    grid.insertAdjacentHTML('beforeend',`<button type="button" data-date="${iso}" class="${selected}" ${disabled?'disabled':''}>${day}</button>`);
  }
  grid.querySelectorAll('[data-date]').forEach(b=>b.addEventListener('click',()=>{selectedDate=b.dataset.date; document.querySelector('[name="appointmentDate"]').value=selectedDate; drawCalendar();}));
  document.querySelectorAll('[data-month]').forEach(b=>b.addEventListener('click',()=>{const next=new Date(viewMonth);next.setMonth(next.getMonth()+Number(b.dataset.month));if(next>=new Date(today.getFullYear(),today.getMonth(),1)&&next<=new Date(max.getFullYear(),max.getMonth(),1)){viewMonth=next;drawCalendar();}}));
}
function bindForm() {
  document.querySelectorAll('[data-time]').forEach(b=>b.addEventListener('click',()=>{
    selectedTime=b.dataset.time; document.querySelector('[name="appointmentTime"]').value=selectedTime;
    document.querySelectorAll('[data-time]').forEach(x=>x.classList.toggle('selected',x===b));
  }));
  const form=document.querySelector('#appointment-form');
  form?.addEventListener('submit',e=>{
    e.preventDefault(); const message=document.querySelector('#form-message');
    if(!selectedDate||!selectedTime){message.textContent='Please select an appointment date and time.';return;}
    const values=Object.fromEntries(new FormData(form).entries());
    values.date=new Date(`${selectedDate}T12:00:00`).toLocaleDateString('en-IN',{day:'numeric',month:'long',year:'numeric'});
    values.time=selectedTime; sessionStorage.setItem('appointment',JSON.stringify(values));
    navigate('/appointment-confirmation');
  });
}
window.addEventListener('popstate',render);
render();