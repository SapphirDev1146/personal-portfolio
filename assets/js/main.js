'use strict';
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];

// Mobile nav
const burger = $('.burger'), menu = $('#menu');
burger.addEventListener('click', () => burger.setAttribute('aria-expanded', menu.classList.toggle('open')));
$$('#menu a').forEach(a => a.addEventListener('click', () => { menu.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); }));

// Active section highlight + scroll reveal
const links = $$('#menu a');
const spy = new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) links.forEach(a => a.classList.toggle('active', a.hash === '#' + e.target.id));
}), { rootMargin: '-45% 0px -50% 0px' });
$$('main section').forEach(s => spy.observe(s));
const rev = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); rev.unobserve(e.target); } }), { threshold: .1 });
$$('.reveal').forEach(el => rev.observe(el));

// Cursor glow (fine pointers only)
if (matchMedia('(hover:hover) and (pointer:fine)').matches)
  addEventListener('pointermove', e => { document.documentElement.style.setProperty('--x', e.clientX + 'px'); document.documentElement.style.setProperty('--y', e.clientY + 'px'); }, { passive: true });

// Back to top
const backToTop = $('#top');
addEventListener('scroll', () => { backToTop.hidden = scrollY < 600; }, { passive: true });
backToTop.addEventListener('click', () => scrollTo({ top: 0 }));

// Project filters
$$('.chip').forEach(c => c.addEventListener('click', () => {
  $$('.chip').forEach(x => { x.classList.toggle('on', x === c); x.setAttribute('aria-pressed', x === c); });
  $$('.project').forEach(p => p.classList.toggle('hide', c.dataset.filter !== 'all' && p.dataset.cat !== c.dataset.filter));
}));

// Skills search and proficiency filter
const skillSearch = $('#skill-search'), skillLevel = $('#skill-level'), skillCount = $('#skill-count');
function filterSkills() {
  const query = skillSearch.value.trim().toLocaleLowerCase();
  const level = skillLevel.value;
  let visible = 0;
  $$('.skill-group').forEach(group => {
    let groupVisible = 0;
    $$('[data-skill]', group).forEach(skill => {
      const matches = skill.dataset.skill.toLocaleLowerCase().includes(query)
        && (level === 'all' || skill.dataset.level === level);
      skill.hidden = !matches;
      if (matches) groupVisible++;
    });
    group.hidden = groupVisible === 0;
    visible += groupVisible;
  });
  skillCount.textContent = visible === 1 ? '1 skill found' : `${visible} skills found`;
}
skillSearch.addEventListener('input', filterSkills);
skillLevel.addEventListener('change', filterSkills);
filterSkills();

// Carry a selected career goal into the contact form
$$('.goal').forEach(goal => goal.addEventListener('click', () => {
  const subject = $('select[name="subject"]', form);
  subject.value = 'Career opportunity';
  msg.className = '';
  msg.textContent = `Tell me about the ${goal.dataset.goal} opportunity.`;
}));

// Print the resume section or save it as a PDF through the browser
$('#print-resume').addEventListener('click', () => window.print());

// Dialogs (built with textContent, so content is never parsed as HTML)
function el(tag, text, cls) { const n = document.createElement(tag); if (text) n.textContent = text; if (cls) n.className = cls; return n; }
const modal = $('#modal'), body = $('#modal-body'), data = JSON.parse($('#projects-data').textContent);
$$('[data-open]').forEach(b => b.addEventListener('click', () => {
  const p = data[b.dataset.open]; body.replaceChildren(
    el('p', p.cat + ', ' + p.date, 'tag'), el('h3', p.title), el('p', p.role),
    el('h4', 'Problem'), el('p', p.problem), el('h4', 'Solution'), el('p', p.solution), el('h4', 'Technologies'), el('p', p.tech.join(', ')));
  [['github', 'GitHub repository'], ['demo', 'Live demo'], ['docs', 'Documentation']].forEach(([k, label]) => {
    if (p[k]) { const a = el('a', label); a.href = p[k]; a.target = '_blank'; a.rel = 'noopener'; body.append(a, ' '); }
  });
  modal.showModal();
}));
const lb = $('#lightbox');
$$('.shot[data-src]').forEach(s => s.addEventListener('click', () => { $('img', lb).src = s.dataset.src; $('img', lb).alt = s.dataset.alt; $('p', lb).textContent = s.dataset.cap; lb.showModal(); }));
$$('dialog').forEach(d => { $('.close', d).addEventListener('click', () => d.close()); d.addEventListener('click', e => { if (e.target === d) d.close(); }); });

// Contact form
const form = $('#contact-form'), msg = $('#form-msg');
form.addEventListener('submit', async e => {
  e.preventDefault();
  if (!form.checkValidity()) { msg.className = 'err'; msg.textContent = 'Please complete all required fields with a valid email.'; return; }
  msg.className = ''; msg.textContent = 'Sending…';
  try {
    const r = await fetch(form.action, { method: 'POST', body: new FormData(form) }), j = await r.json();
    msg.className = j.ok ? 'ok' : 'err'; msg.textContent = j.message; if (j.ok) form.reset();
  } catch { msg.className = 'err'; msg.textContent = 'Could not reach the server. Check that Apache/PHP is running.'; }
});
