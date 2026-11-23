/* CampusCarpool: add / remove ride preference chips in the offer-ride and edit-ride forms. */
(function () {
  var field = document.getElementById('prefField');
  if (!field) return;

  var max = parseInt(field.dataset.max, 10), maxLen = parseInt(field.dataset.maxlen, 10);
  var list = document.getElementById('prefChips'), input = document.getElementById('prefInput'),
      addBtn = document.getElementById('prefAdd'), counter = document.getElementById('prefCount'),
      note = document.getElementById('prefNote'), form = field.closest('form');

  function current() {
    return Array.prototype.map.call(list.querySelectorAll('.pref-chip'), function (c) { return c.dataset.text; });
  }

  function refresh() {
    var have = current(), full = have.length >= max;
    counter.textContent = have.length;
    input.disabled = full; addBtn.disabled = full;
    field.querySelectorAll('[data-pref]').forEach(function (b) {
      b.disabled = full || have.some(function (t) { return t.toLowerCase() === b.dataset.pref.toLowerCase(); });
    });
  }

  function add(raw) {
    var text = String(raw || '').replace(/\s+/g, ' ').trim();
    if (!text) return;
    if (text.length > maxLen) { note.textContent = 'Keep each preference under ' + maxLen + ' characters.'; return; }
    if (current().some(function (t) { return t.toLowerCase() === text.toLowerCase(); })) { note.textContent = 'Already added.'; return; }
    if (current().length >= max) { note.textContent = 'You can add up to ' + max + ' preferences.'; return; }
    note.textContent = '';

    var chip = document.createElement('span'); chip.className = 'pref-chip'; chip.dataset.text = text;
    var label = document.createElement('span'); label.textContent = text;           // textContent: never parsed as HTML
    var x = document.createElement('button'); x.type = 'button'; x.className = 'pref-x';
    x.setAttribute('aria-label', 'Remove ' + text); x.textContent = '×';
    var hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = 'preferences[]'; hidden.value = text;
    chip.appendChild(label); chip.appendChild(x); chip.appendChild(hidden);
    list.appendChild(chip);
    refresh();
  }

  list.addEventListener('click', function (e) {
    var btn = e.target.closest('.pref-x');
    if (!btn) return;
    btn.closest('.pref-chip').remove(); note.textContent = ''; refresh();
  });
  addBtn.addEventListener('click', function () { add(input.value); input.value = ''; input.focus(); });
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); add(input.value); input.value = ''; }   // Enter adds a chip, it must not submit the form
  });
  field.querySelectorAll('[data-pref]').forEach(function (b) {
    b.addEventListener('click', function () { add(b.dataset.pref); });
  });

  // If the driver typed something but forgot to press "Add", keep it when they submit the form.
  if (form) form.addEventListener('submit', function () {
    if (input.value.trim()) { add(input.value); input.value = ''; }
  }, true);

  refresh();
})();