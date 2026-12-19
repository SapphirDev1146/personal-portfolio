<?php require __DIR__.'/includes/header.php';
$cats = array_values(array_unique(array_column($d['projects'],'cat')));
$exists = fn($p) => $p && is_file(__DIR__.'/'.$p);
?>
<main id="main">
<section id="home" class="hero">
 <div class="hero-text">
  <p class="status"><span class="dot"></span><?= e($d['status']) ?></p>
  <h1><span class="hero-name"><?= e($d['name']) ?></span></h1>
  <p class="role"><?= e($d['title']) ?></p>
  <p class="lead"><?= e($d['intro']) ?></p>
  <p class="meta"><?= e($d['location']) ?> — <?= e($d['academic']) ?></p>
  <div class="actions"><a class="btn btn-primary" href="#projects">View Projects</a>
   <a class="btn btn-secondary" href="#contact">Contact</a></div>
 </div>
 <div class="hero-art">
  <?php if($exists($d['photo'])): ?><img src="<?= e($d['photo']) ?>" width="420" height="420" alt="Portrait of <?= e($d['name']) ?>">
  <?php else: ?><svg viewBox="0 0 200 200" role="img" aria-label="Abstract network of connected nodes"><g stroke="var(--accent)" stroke-width="1.5" fill="none"><path d="M40 50L100 100L160 40M100 100L50 160M100 100L165 150M40 50L50 160M160 40L165 150"/></g><g fill="var(--bg)" stroke="var(--accent)" stroke-width="2"><circle cx="40" cy="50" r="9"/><circle cx="160" cy="40" r="9"/><circle cx="100" cy="100" r="14"/><circle cx="50" cy="160" r="9"/><circle cx="165" cy="150" r="9"/></g></svg><?php endif; ?>
 </div>
</section>

<section id="projects"><h2 class="reveal">My Projects</h2>
 <div class="filters" role="group" aria-label="Filter projects"><button class="chip on" data-filter="all" aria-pressed="true">All</button>
 <?php foreach($cats as $c): ?><button class="chip" data-filter="<?= e($c) ?>" aria-pressed="false"><?= e($c) ?></button><?php endforeach; ?></div>
 <div class="grid projects">
 <?php foreach($d['projects'] as $i=>$p): ?>
  <article class="card project reveal" data-cat="<?= e($p['cat']) ?>">
   <div class="thumb project-media"><?php if($exists($p['img'])): ?><img src="<?= e($p['img']) ?>" loading="lazy" width="640" height="360" alt="Screenshot of <?= e($p['title']) ?>"><?php else: ?><span>Screenshot placeholder</span><?php endif; ?></div>
   <p class="tag"><?= e($p['cat']) ?>, <?= e($p['date']) ?></p><h3><?= e($p['title']) ?></h3><p><?= e($p['problem']) ?></p>
   <ul class="badges"><?php foreach($p['tech'] as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
   <button class="btn ghost text-link" data-open="<?= $i ?>">View case study <span class="text-link-arrow" aria-hidden="true">→</span></button></article>
 <?php endforeach; ?></div></section>

<section id="about"><h2 class="reveal">About Me</h2>
 <div class="grid bento">
  <div class="card wide reveal"><p class="serif"><?= e($d['about']) ?></p></div>
  <div class="card reveal"><h3>Education</h3><?php foreach($d['education'] as $ed): ?><p><strong><?= e($ed[0]) ?></strong><br><?= e($ed[1]) ?><br><?= e($ed[2]) ?></p><p class="muted"><?= e($ed[3]) ?></p><?php endforeach; ?></div>
  <div class="card reveal"><h3>Why many disciplines</h3><p><?= e($d['adaptability']) ?></p></div>
  <div class="card wide reveal"><h3>Career goals</h3><ul class="badges"><?php foreach($d['goals'] as $g): ?><li><a class="goal" href="#contact" data-goal="<?= e($g) ?>"><?= e($g) ?></a></li><?php endforeach; ?></ul><p class="muted">Select a role to start a related conversation.</p></div>
 </div></section>

<section id="skills"><h2 class="reveal">Skills and services</h2>
 <div class="skill-controls" role="search">
  <label for="skill-search">Search skills <input id="skill-search" type="search" autocomplete="off" placeholder="e.g. JavaScript"></label>
  <label for="skill-level">Proficiency <select id="skill-level"><option value="all">All levels</option><option>Familiar</option><option>Beginner</option><option>Intermediate</option><option>Proficient</option></select></label>
 </div>
 <p id="skill-count" class="muted" role="status" aria-live="polite"></p>
 <div class="grid bento">
 <?php foreach($d['skills'] as $cat=>$list): ?><div class="card reveal skill-group" data-category="<?= e($cat) ?>"><h3><?= e($cat) ?></h3><ul class="skills"><?php foreach($list as $n=>$lv): ?><li data-skill="<?= e($n) ?>" data-level="<?= e($lv) ?>"><span><?= e($n) ?></span><em><?= e($lv) ?></em></li><?php endforeach; ?></ul></div><?php endforeach; ?>
 </div></section>

<section id="experience"><h2 class="reveal">Industry exposure (Davao Educational Trip)</h2>
 <?php if($d['visits']): ?><h3>Company Visits</h3><div class="visits-grid"><?php foreach($d['visits'] as $v): ?>
  <details class="card experience reveal"><summary><span class="tag"><?= e($v[1]) ?>, <?= e($v[2]) ?></span><br><strong><?= e($v[0]) ?></strong></summary>
  <?php if(!empty($v[6]) && $exists($v[6])): ?><img class="experience-image" src="<?= e($v[6]) ?>" loading="lazy" alt="<?= e($v[7] ?? $v[0]) ?>">
  <?php elseif(!empty($v[6])): ?><div class="experience-image experience-image-placeholder">Add <?= e($v[6]) ?></div><?php endif; ?>
  <div class="experience-copy"><p><?= e($v[3]) ?></p><p><strong>Activities:</strong> <?= e($v[4]) ?></p><p><strong>Lesson:</strong> <?= e($v[5]) ?></p></div></details><?php endforeach; ?></div><?php endif; ?>
 <h3>Tour Video Recap</h3><div class="video"><?php if($d['video']['embed']): ?><iframe src="<?= e($d['video']['embed']) ?>" title="<?= e($d['video']['title']) ?>" loading="lazy" allowfullscreen></iframe><?php else: ?><div class="ph">Video placeholder: add a YouTube or Vimeo embed URL in includes/data.php</div><?php endif; ?></div>
 <p><strong><?= e($d['video']['title']) ?></strong> — <?= e($d['video']['desc']) ?></p>
 <?php if($d['gallery']): ?><h3>Photo Gallery Archives</h3><div class="gallery"><?php foreach($d['gallery'] as $g): ?>
  <?php if($exists($g['src'])): ?><button class="shot" data-src="<?= e($g['src']) ?>" data-cap="<?= e($g['caption'].' — '.$g['place']) ?>" data-alt="<?= e($g['alt']) ?>"><img src="<?= e($g['src']) ?>" loading="lazy" width="400" height="300" alt="<?= e($g['alt']) ?>"><span><?= e($g['caption']) ?></span></button>
  <?php else: ?><div class="shot ph"><span><?= e($g['caption']) ?> (add <?= e($g['src']) ?>)</span></div><?php endif; ?><?php endforeach; ?></div><?php endif; ?>
 <?php if($d['journals']): ?><h3>Reflection Journals</h3><?php foreach($d['journals'] as $j): ?>
  <details class="card journal"><summary><strong class="serif"><?= e($j[0]) ?></strong> <span class="muted"><?= e($j[1]) ?>, <?= e($j[2]) ?></span><br><?= e($j[3]) ?></summary>
  <div class="journal-content">
   <?php if(!empty($j[8]) && $exists($j[8])): ?><img class="journal-image" src="<?= e($j[8]) ?>" loading="lazy" alt="<?= e($j[9] ?? $j[0]) ?>">
   <?php elseif(!empty($j[8])): ?><div class="journal-image journal-image-placeholder">Add <?= e($j[8]) ?></div><?php endif; ?>
   <div><p><strong>Observations:</strong> <?= e($j[4]) ?></p><p><strong>Technologies:</strong> <?= e($j[5]) ?></p><p><strong>Reflection:</strong> <?= e($j[6]) ?></p><p><strong>Lessons:</strong> <?= e($j[7]) ?></p></div>
  </div></details><?php endforeach; endif; ?>
 <?php if($d['certs']): ?><h3>Certifications</h3><div class="certificates-grid"><?php foreach($d['certs'] as $c): ?><div class="card certificate">
  <?php if(!empty($c['image']) && $exists($c['image'])): ?><img class="certificate-image" src="<?= e($c['image']) ?>" loading="lazy" alt="<?= e($c['alt'] ?? $c['title']) ?>">
  <?php elseif(!empty($c['image'])): ?><div class="certificate-image certificate-image-placeholder">Add <?= e($c['image']) ?></div><?php endif; ?>
  <h4><?= e($c['title']) ?></h4><p><?= e($c['issuer']) ?>, <?= e($c['date']) ?></p><?php if(!empty($c['id'])): ?><p class="muted">ID: <?= e($c['id']) ?></p><?php endif; ?><?php if(!empty($c['url'])): ?><a href="<?= e($c['url']) ?>" target="_blank" rel="noopener">Verify credential</a><?php endif; ?></div><?php endforeach; ?></div><?php endif; ?>
 <?php if($d['endorsements']): ?><h3>Endorsements</h3><div class="grid"><?php foreach($d['endorsements'] as $q): ?><blockquote class="card serif">“<?= e($q['quote']) ?>”<footer><?= e($q['name']) ?>, <?= e($q['position']) ?> (<?= e($q['relation']) ?>)</footer></blockquote><?php endforeach; ?></div><?php endif; ?>
</section>

<section id="resume"><h2 class="reveal">Resume</h2>
 <ol class="timeline"><?php foreach($d['timeline'] as $t): ?><li class="reveal"><span class="tag"><?= e($t[0]) ?>, <?= e($t[3]) ?></span><h4><?= e($t[1]) ?></h4><p><?= e($t[2]) ?>. <?= e($t[4]) ?></p></li><?php endforeach; ?></ol>
 <button class="btn print-resume" id="print-resume" type="button">Print / Save as PDF</button>
 <?php if($hasCv): ?><a class="btn" href="<?= e($d['resume']) ?>" download>Download Resume</a> <a class="btn ghost" href="<?= e($d['resume']) ?>" target="_blank" rel="noopener">Preview PDF</a><?php else: ?><p class="muted">Add your PDF as <?= e($d['resume']) ?> to enable download.</p><?php endif; ?></section>

<section id="contact"><h2 class="reveal">Wanna Cook Something? Contact Me!</h2>
 <div class="grid bento">
  <form id="contact-form" class="card wide" action="<?= (($_SERVER['HTTP_HOST'] ?? '') === 'localhost' || str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'localhost:')) ? 'backend/contact-process.php' : '/api/contact.php' ?>" method="post" novalidate>
   <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
   <div class="hp" aria-hidden="true"><label>Leave blank <input name="website" tabindex="-1" autocomplete="off"></label></div>
   <label>Full name <input name="name" required maxlength="100" autocomplete="name"></label>
   <label>Email address <input name="email" type="email" required maxlength="150" autocomplete="email"></label>
   <label>Subject <select name="subject" required><option value="">Choose one</option><option>Internship / OJT</option><option>Entry-level job</option><option>Career opportunity</option><option>Project collaboration</option><option>Other</option></select></label>
   <label>Message <textarea name="message" rows="5" required maxlength="3000"></textarea></label>
   <button class="btn" type="submit">Send message</button><p id="form-msg" role="status" aria-live="polite"></p>
  </form>
  <div class="card"><h3>Direct contact</h3><ul class="plain"><li><a href="mailto:<?= e($d['email']) ?>"><?= e($d['email']) ?></a></li>
   <?php if($d['phone']): ?><li><a href="tel:<?= e(preg_replace('/[^+\d]/','',$d['phone'])) ?>"><?= e($d['phone']) ?></a></li><?php endif; ?>
   <?php foreach($d['links'] as $n=>$u): if($u): ?><li><a href="<?= e($u) ?>" target="_blank" rel="noopener"><?= e($n) ?></a></li><?php endif; endforeach; ?></ul>
   <p class="status"><span class="dot"></span><?= e($d['status']) ?></p></div>
 </div></section>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
