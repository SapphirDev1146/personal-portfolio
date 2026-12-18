<footer><p>© <?= date('Y') ?> <?= e($d['name'] ?? '') ?>. Built with HTML, CSS, JavaScript and PHP.</p></footer>
<button id="top" class="top" aria-label="Back to top" hidden>Top</button>
<dialog id="modal" aria-label="Details"><button class="close" aria-label="Close dialog">Close</button><div id="modal-body"></div></dialog>
<dialog id="lightbox" aria-label="Photo preview"><button class="close" aria-label="Close preview">Close</button><img alt=""><p></p></dialog>
<script type="application/json" id="projects-data"><?= json_encode($d['projects'] ?? [], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__.'/../assets/js/main.js') ?>"></script></body></html>
