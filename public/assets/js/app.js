'use strict';

document.addEventListener('DOMContentLoaded', () => {
  const csrf = document.querySelector('meta[name="csrf"]').content;

  const accountType = document.getElementById('accountType');
  const schoolFields = document.getElementById('schoolFields');
  if (accountType && schoolFields) {
    const toggleSchoolFields = () => {
      const isSchool = accountType.value === 'school';
      schoolFields.style.display = isSchool ? '' : 'none';
      schoolFields.querySelectorAll('input').forEach(input => { input.required = isSchool; });
    };
    accountType.addEventListener('change', toggleSchoolFields);
    toggleSchoolFields();
  }

  /* ---------- Mobile nav toggle ---------- */
  const toggle = document.getElementById('navToggle');
  const nav = document.getElementById('mainNav');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
    });
  }

  /* ---------- Confirm dialogs on destructive forms ---------- */
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
  });

  /* ---------- Client-side form validation ---------- */
  const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function fieldError(input) {
    const v = input.value.trim();
    if (input.required && v === '') return 'This field is required.';
    if (v === '') return '';
    if (input.type === 'email' && !emailRe.test(v)) return 'Enter a valid email address.';
    if (input.minLength > 0 && v.length < input.minLength) return `Minimum ${input.minLength} characters.`;
    if (input.pattern && !new RegExp('^(?:' + input.pattern + ')$').test(v)) return 'Invalid format.';
    if (input.dataset.match) {
      const other = input.form.elements[input.dataset.match];
      if (other && other.value !== input.value) return 'Passwords do not match.';
    }
    return '';
  }

  function showError(input, msg) {
    let hint = input.parentElement.querySelector('small.js-error');
    if (!hint) {
      hint = document.createElement('small');
      hint.className = 'error js-error';
      input.parentElement.appendChild(hint);
    }
    hint.textContent = msg;               // textContent => no XSS
    input.classList.toggle('invalid', msg !== '');
  }

  document.querySelectorAll('form[data-validate]').forEach(form => {
    const fields = [...form.querySelectorAll('input:not([type=hidden]), select, textarea')];
    fields.forEach(f => f.addEventListener('blur', () => showError(f, fieldError(f))));
    form.addEventListener('submit', e => {
      let bad = false;
      fields.forEach(f => {
        const msg = fieldError(f);
        showError(f, msg);
        if (msg) bad = true;
      });
      if (bad) e.preventDefault();
    });
  });

  /* ---------- Live search (Fetch + JSON API) ---------- */
  const box = document.getElementById('searchBox');
  const schoolSel = document.getElementById('schoolFilter');
  const grid = document.getElementById('eventGrid');
  const empty = document.getElementById('emptyMsg');

  function el(tag, cls, text) {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;
    return n;
  }

  function renderEvents(events) {
    grid.replaceChildren();
    events.forEach(ev => {
      const card = el('article', 'card event-card');
      card.appendChild(el('span', 'chip', ev.school_name));
      const h = el('h3');
      const a = el('a', '', ev.title);
      a.href = 'index.php?r=events/show&id=' + encodeURIComponent(ev.event_id);
      h.appendChild(a);
      card.appendChild(h);
      card.appendChild(el('p', 'meta', '\u{1F4C5} ' + ev.date + '  \u{1F4CD} ' + ev.venue));
      card.appendChild(el('p', '', ev.description));
      card.appendChild(el('p', 'muted', ev.going_count + ' going'));
      grid.appendChild(card);
    });
    empty.hidden = events.length > 0;
  }

  let timer;
  function liveSearch() {
    clearTimeout(timer);
    timer = setTimeout(async () => {
      const params = new URLSearchParams({ r: 'api/events', q: box.value.trim(), school: schoolSel.value });
      try {
        const res = await fetch('index.php?' + params.toString());
        if (!res.ok) throw new Error('HTTP ' + res.status);
        renderEvents(await res.json());
      } catch (err) {
        console.error(err);
      }
    }, 250); // debounce
  }
  if (box && schoolSel && grid) {
    box.addEventListener('input', liveSearch);
    schoolSel.addEventListener('change', liveSearch);
    document.getElementById('searchForm').addEventListener('submit', e => e.preventDefault());
  }

  /* ---------- RSVP via Fetch (no page reload) ---------- */
  const rsvpBox = document.querySelector('.rsvp-box');
  if (rsvpBox) {
    const msg = document.getElementById('rsvpMsg');
    rsvpBox.querySelectorAll('.rsvp-btn').forEach(btn => {
      btn.closest('form').addEventListener('submit', async e => {
        e.preventDefault();
        const body = new FormData();
        body.append('event_id', rsvpBox.dataset.event);
        body.append('status', btn.dataset.status);
        try {
          const res = await fetch('index.php?r=api/rsvp', {
            method: 'POST',
            headers: { 'X-CSRF-Token': csrf },
            body
          });
          const data = await res.json();
          if (!res.ok) throw new Error(data.error || 'Request failed');

          rsvpBox.querySelectorAll('.rsvp-btn').forEach(b => {
            const on = b.dataset.status === data.status;
            b.classList.toggle('active', on);
            b.classList.toggle('btn-outline', !on);
          });
          document.getElementById('cGoing').textContent = data.counts.going;
          document.getElementById('cMaybe').textContent = data.counts.maybe;
          document.getElementById('cNot').textContent = data.counts.not_going;
          msg.textContent = 'Your RSVP was saved.';
        } catch (err) {
          msg.textContent = err.message;
        }
      });
    });
  }
});
