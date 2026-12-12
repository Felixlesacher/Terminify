(function () {
  'use strict';
  const body = document.body;
  const value = selector => { const el = document.querySelector(selector); return el ? el.value : ''; };
  // A form field of KonstAnth by its name; lists give the visible text of the chosen option.
  const field = name => { const el = document.querySelector('[name="kn_fields[' + name + ']"]'); if (!el) return ''; return el.tagName === 'SELECT' ? (el.value ? el.options[el.selectedIndex].text : '') : el.value.trim(); };
  // Builds an element with attributes and text, without HTML strings.
  const make = (tag, attributes, text) => {
    const el = document.createElement(tag);
    Object.entries(attributes || {}).forEach(([key, val]) => { if (val === true) el.setAttribute(key, ''); else if (val !== false && val !== null) el.setAttribute(key, val); });
    if (text) el.textContent = text;
    return el;
  };
  const day = new Intl.DateTimeFormat('de-DE', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  const date = new Intl.DateTimeFormat('de-DE', { day: 'numeric', month: 'long', year: 'numeric' });

  function updateTopics(changed) {
    const boxes = Array.from(document.querySelectorAll('[name="kn_topics[]"]'));
    if (boxes.filter(b => b.checked).length > 3 && changed) changed.checked = false;
    const count = boxes.filter(b => b.checked).length;
    const feedback = document.getElementById('kn-category-feedback');
    if (feedback) feedback.textContent = count + ' von höchstens 3 Themen gewählt.';
    boxes.forEach(b => { b.disabled = count === 3 && !b.checked; });
  }
  document.addEventListener('change', e => {
    if (e.target.name === 'kn_topics[]') updateTopics(e.target);
  });
  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-kn-copy]'); if (!b) return;
    try {
      await navigator.clipboard.writeText(b.dataset.knCopy);
      b.textContent = 'Kopiert ✓';
      document.getElementById('kn-copy-feedback').textContent = b.dataset.knCopy + ' kopiert.';
    } catch (_) {
      const code = b.parentElement.querySelector('code');
      const range = document.createRange(); range.selectNodeContents(code);
      const selection = window.getSelection(); selection.removeAllRanges(); selection.addRange(range);
      document.getElementById('kn-copy-feedback').textContent = 'Shortcode markiert. Bitte kopieren.';
    }
  });
  updateTopics();

  // Flyer, banner and default banner: a file from the media library; the hidden field carries its ID.
  document.querySelectorAll('[data-kn-media]').forEach(box => {
    const input = box.querySelector('.kn-media-input'), name = box.querySelector('.kn-media-name');
    const choose = box.querySelector('.kn-media-choose'), remove = box.querySelector('.kn-media-remove'), preview = box.querySelector('.kn-media-preview');
    const noun = box.dataset.knNoun || 'Datei', types = (box.dataset.knTypes || '').split(',').filter(Boolean);
    if (!input || !choose) return;
    if (!(window.wp && wp.media)) { choose.disabled = true; return; }
    let frame = null;
    choose.addEventListener('click', () => {
      if (!frame) {
        frame = wp.media({ title: noun + ' auswählen', button: { text: 'Als ' + noun + ' verwenden' }, library: { type: types }, multiple: false });
        frame.on('select', () => {
          const file = frame.state().get('selection').first().toJSON();
          input.value = String(file.id);
          name.textContent = file.filename || file.title || noun + ' ausgewählt';
          choose.textContent = 'Anderen ' + noun + ' wählen';
          if (remove) remove.hidden = false;
          if (preview) {
            const size = file.sizes && (file.sizes.medium || file.sizes.full);
            if (file.type === 'image' && size) { preview.src = size.url; preview.hidden = false; } else { preview.removeAttribute('src'); preview.hidden = true; }
          }
          input.dispatchEvent(new Event('change', { bubbles: true }));
        });
      }
      frame.open();
    });
    if (remove) remove.addEventListener('click', () => {
      input.value = '';
      name.textContent = 'Kein ' + noun + ' ausgewählt';
      choose.textContent = noun + ' auswählen';
      remove.hidden = true;
      if (preview) { preview.removeAttribute('src'); preview.hidden = true; }
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });

  // Address: the region list shows only the regions of the chosen country, the label says Bundesland or Kanton.
  const country = document.querySelector('[data-kn-country-select]'), region = document.querySelector('[data-kn-region-select]');
  if (country && region) {
    const groups = Array.from(region.querySelectorAll('optgroup'));
    const label = document.querySelector('[data-kn-region-label]');
    const filter = () => {
      groups.forEach(group => { if (group.dataset.knFor === country.value || !country.value) { if (!group.parentNode) region.appendChild(group); } else if (group.parentNode) group.remove(); });
      if (region.selectedIndex < 0) region.value = '';
      if (label) label.textContent = { DE: 'Bundesland', AT: 'Bundesland', CH: 'Kanton' }[country.value] || 'Bundesland / Kanton';
    };
    country.addEventListener('change', filter);
    filter();
  }
  // One click takes over the address of the own institution.
  document.querySelectorAll('[data-kn-org-address]').forEach(button => button.addEventListener('click', () => {
    let address = {};
    try { address = JSON.parse(button.dataset.knOrgAddress); } catch (_) { return; }
    // The country comes before the region: choosing a country rebuilds the list of regions.
    ['location', 'address', 'zip', 'city', 'country', 'region'].forEach(name => {
      const el = document.querySelector('[name="kn_fields[' + name + ']"]');
      if (el && typeof address[name] === 'string') { el.value = address[name]; el.dispatchEvent(new Event('change', { bubbles: true })); }
    });
    button.textContent = 'Adresse übernommen ✓';
  }));
  // Admission: the price field is only needed for "Preis".
  const priceMode = document.querySelector('[data-kn-price-mode]'), priceText = document.querySelector('[data-kn-price-text]');
  if (priceMode && priceText) {
    const toggle = () => { const chosen = priceMode.querySelector('input:checked'); priceText.hidden = !chosen || chosen.value !== 'paid'; };
    priceMode.addEventListener('change', toggle);
    toggle();
  }
  // Date and times: the end follows the beginning by two hours until someone sets it; the end date only with the tick.
  const otherDay = document.querySelector('[data-kn-other-day]'), endDateRow = document.querySelector('[data-kn-end-date]');
  if (otherDay && endDateRow) { const sync = () => { endDateRow.hidden = !otherDay.checked; }; otherDay.addEventListener('change', sync); sync(); }
  const startTime = document.getElementById('kn-start-time'), endTime = document.getElementById('kn-end-time');
  if (startTime && endTime) {
    // Two hours after a beginning, or '' when that would be past midnight (the server then adds the two hours itself).
    const later = time => {
      if (!/^\d{2}:\d{2}$/.test(time)) return '';
      const [hours, minutes] = time.split(':').map(Number), total = hours * 60 + minutes + 120;
      return total < 24 * 60 ? String(Math.floor(total / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0') : '';
    };
    const several = () => Boolean(otherDay && otherDay.checked);
    // An end of exactly two hours on the same day counts as automatic: a saved event without its own end shows it like that.
    const isAutomatic = () => !endTime.value || (!several() && endTime.value === later(startTime.value));
    let automatic = isAutomatic();
    // Over several days an automatic end stays empty, so the event lasts until the end of the last day (as on the server).
    const fill = () => { if (automatic) endTime.value = several() ? '' : later(startTime.value); };
    endTime.addEventListener('input', () => { automatic = isAutomatic(); });
    startTime.addEventListener('change', fill);
    if (otherDay) otherDay.addEventListener('change', fill);
  }
  // A web address typed as "www.beispiel.de" gets its "https://" when the field is left; the browser would refuse it otherwise.
  document.querySelectorAll('#post input[type=url]').forEach(input => input.addEventListener('change', () => {
    const typed = input.value.trim();
    if (typed && !/^[a-z][a-z0-9+.-]*:/i.test(typed) && /^[^\s/@]+\.[^\s]+$/.test(typed)) input.value = 'https://' + typed;
  }));

  // Beginning and end as "YYYY-MM-DDTHH:MM", from the new fields or the older ones.
  const times = () => {
    const startDate = field('start_date');
    if (!startDate) return { start: field('start'), end: field('end'), startDate: '' };
    const several = Boolean(otherDay && otherDay.checked && field('end_date'));
    const endDay = several ? field('end_date') : startDate;
    // Over several days without an end time, the event lasts until the end of its last day (as on the server).
    const until = field('end_time') || (several ? '23:59' : '');
    return { start: startDate + 'T' + field('start_time'), end: until ? endDay + 'T' + until : '', startDate };
  };
  const whenText = () => {
    const t = times();
    // Over several days like the event page: beginning and end, each with its day.
    if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(t.start) && t.end.length === 16 && t.end.slice(0, 10) !== t.start.slice(0, 10) && t.end > t.start) return day.format(new Date(t.start)) + ' · ' + t.start.slice(11, 16) + ' Uhr – ' + day.format(new Date(t.end)) + ' · ' + t.end.slice(11, 16) + ' Uhr';
    if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(t.start)) return day.format(new Date(t.start)) + ' | ' + t.start.slice(11, 16) + (t.end.slice(0, 10) === t.start.slice(0, 10) && t.end.length === 16 ? '–' + t.end.slice(11, 16) : '') + ' Uhr';
    if (/^\d{4}-\d{2}-\d{2}$/.test(t.startDate)) return day.format(new Date(t.startDate + 'T12:00'));
    return '';
  };
  const editorText = () => {
    const editor = window.tinymce && window.tinymce.get('content');
    const text = editor && !editor.isHidden() ? editor.getContent({ format: 'text' }) : value('#content').replace(/<[^>]+>/g, ' ');
    return text.replace(/\s+/g, ' ').trim();
  };

  // Focus layout of the editors (body.kn-focus from the server). "Klassische Ansicht" (administrators only) is remembered per browser.
  const bar = document.querySelector('.kn-focus-bar');
  if (bar && (body.classList.contains('kn-focus') || body.classList.contains('kn-focus-off'))) {
    const store = { get() { try { return localStorage.getItem('kn-focus-off') === '1'; } catch (_) { return false; } }, set(v) { try { localStorage.setItem('kn-focus-off', v ? '1' : '0'); } catch (_) { /* without storage the choice lasts for this page */ } } };
    const toggle = bar.querySelector('[data-kn-focus-toggle]');
    const classic = Boolean(toggle) && store.get();
    body.classList.toggle('kn-focus', !classic); body.classList.toggle('kn-focus-off', classic);
    if (toggle) { toggle.hidden = false; toggle.textContent = classic ? 'Fokus-Ansicht' : 'Klassische Ansicht'; toggle.addEventListener('click', () => { store.set(!classic); window.location.reload(); }); }
    bar.querySelectorAll('[data-kn-click]').forEach(button => {
      const target = document.querySelector(button.dataset.knClick);
      if (!target) return;
      button.hidden = false;
      if (button.classList.contains('kn-focus-primary') && target.value) button.textContent = target.value;
      button.addEventListener('click', () => target.click());
    });
    const image = document.getElementById('postimagediv'), title = document.getElementById('titlediv');
    if (image && title) title.insertAdjacentElement('afterend', image);
    const preview = document.querySelector('.kn-focus-preview');
    if (preview) {
      // Below the form on narrow screens; on wide screens it stands fixed on the right.
      const stuff = document.getElementById('poststuff');
      if (stuff) stuff.insertAdjacentElement('afterend', preview);
      preview.hidden = false;
      const pv = name => preview.querySelector('[data-kn-pv="' + name + '"]');
      const show = (img, src) => { if (src) { if (img.getAttribute('src') !== src) img.src = src; img.hidden = false; } else { img.removeAttribute('src'); img.hidden = true; } };
      const placeholder = { kn_institution: 'Name der Institution', kn_job: 'Titel der Stelle', kn_news: 'Überschrift der Nachricht' }[preview.dataset.knType] || 'Titel der Veranstaltung';
      const update = () => {
        const set = (name, text) => { const el = pv(name); if (el) el.textContent = text; };
        set('title', value('#title').trim() || placeholder);
        if (pv('when')) set('when', whenText() || 'Datum und Uhrzeit wählen');
        // Simple fields: the preview line shows the field value; a row without value disappears.
        preview.querySelectorAll('[data-kn-pv-field]').forEach(el => {
          let text = value('[name="kn_fields[' + el.dataset.knPvField + ']"]').trim();
          if (/^\d{4}-\d{2}-\d{2}$/.test(text)) text = date.format(new Date(text + 'T12:00'));
          el.textContent = text;
          const row = el.closest('[data-kn-pv-row]') || el; row.hidden = !text;
        });
        // Composed lines such as the address: "|" separates lines, "," joins with a comma, a space joins with a space.
        preview.querySelectorAll('[data-kn-pv-join]').forEach(el => {
          const lines = el.dataset.knPvJoin.split('|').map(line => line.split(',').map(part => part.split(' ').map(field).filter(Boolean).join(' ')).filter(Boolean).join(', ')).filter(Boolean);
          el.textContent = lines.join('dataKnLines' in el.dataset ? '\n' : ', ');
          const row = el.closest('[data-kn-pv-row]') || el; row.hidden = !lines.length;
        });
        // Lists such as "Was wir anbieten": one line per item, rebuilt only when the text changed.
        preview.querySelectorAll('[data-kn-pv-list]').forEach(list => {
          const lines = value('[name="kn_fields[' + list.dataset.knPvList + ']"]').split(/\r?\n/).map(line => line.trim()).filter(Boolean).slice(0, 40);
          if (list.dataset.knShown !== lines.join('\n')) {
            list.replaceChildren(...lines.map(line => { const item = document.createElement('li'); item.textContent = line; return item; }));
            list.dataset.knShown = lines.join('\n');
          }
          (list.closest('[data-kn-pv-row]') || list).hidden = !lines.length;
        });
        const price = preview.querySelector('[data-kn-pv-price]');
        if (price) {
          const mode = document.querySelector('[name="kn_fields[price_mode]"]:checked'), amount = field('price');
          const text = mode && mode.value === 'free' ? 'kostenlos' : (mode && mode.value === 'paid' ? amount : '');
          price.textContent = text; price.closest('[data-kn-pv-row]').hidden = !text;
        }
        set('text', editorText().slice(0, 280) || 'Hier erscheint Ihre Beschreibung.');
        const picture = document.querySelector('#postimagediv img');
        if (pv('image')) show(pv('image'), picture ? (picture.currentSrc || picture.src) : '');
        if (pv('banner')) {
          const own = document.getElementById('kn-banner'), ownPreview = own && own.closest('[data-kn-media]').querySelector('.kn-media-preview');
          const banner = own && own.value && ownPreview && ownPreview.getAttribute('src') ? ownPreview.getAttribute('src') : preview.dataset.knDefaultBanner;
          show(pv('banner'), banner); pv('banner').parentNode.hidden = !banner;
        }
        if (pv('flyer')) pv('flyer').hidden = !value('#kn-flyer');
        // Only a web address becomes the button; any other text appears as plain text on the job page.
        if (pv('apply')) pv('apply').hidden = !/^https?:\/\/\S+$/i.test(value('[name="kn_fields[application]"]').trim());
        // Contact persons of an institution: one line per filled row (name · phone · e-mail).
        const people = preview.querySelector('[data-kn-pv-contacts]');
        if (people) {
          const box = document.querySelector('[data-kn-contacts]'), max = box ? Number(box.dataset.knMax) || 12 : 12;
          const lines = [...document.querySelectorAll('[data-kn-contact-row]')].map(row => ['name', 'phone', 'email'].map(key => { const input = row.querySelector('[name$="[' + key + ']"]'); return input ? input.value.trim() : ''; }).filter(Boolean).join(' · ')).filter(Boolean).slice(0, max);
          if (people.dataset.knShown !== lines.join('\n')) {
            people.replaceChildren(...lines.map(line => { const item = document.createElement('li'); item.textContent = line; return item; }));
            people.dataset.knShown = lines.join('\n');
          }
          (people.closest('[data-kn-pv-row]') || people).hidden = !lines.length;
        }
      };
      update();
      window.setInterval(update, 1000);
    }
  }

  // "Weitere Person hinzufügen": copies the last row with empty fields and the next number, up to the maximum.
  document.querySelectorAll('[data-kn-contacts]').forEach(box => {
    const add = box.querySelector('[data-kn-contact-add]'), max = Number(box.dataset.knMax) || 12;
    if (!add) return;
    add.addEventListener('click', () => {
      const rows = box.querySelectorAll('[data-kn-contact-row]'), index = rows.length;
      if (!index || index >= max) return;
      const copy = rows[index - 1].cloneNode(true);
      copy.querySelectorAll('input').forEach(input => { input.value = ''; input.name = input.name.replace(/\[\d+\]/, '[' + index + ']'); input.id = input.id.replace(/-\d+-/, '-' + index + '-'); });
      copy.querySelectorAll('label').forEach(label => { label.htmlFor = label.htmlFor.replace(/-\d+-/, '-' + index + '-'); });
      copy.setAttribute('aria-label', 'Person ' + (index + 1));
      rows[index - 1].after(copy);
      add.hidden = index + 1 >= max;
      copy.querySelector('input').focus();
    });
  });

  // The assistant: one step after the other on the left, the preview stays on the right. Nothing that WordPress builds is moved
  // (the text editor would break); each step only shows its own parts. One form, saved at the end.
  const STEPS = {
    kn_event: [
      { key: 'titel', name: 'Titel', question: 'Wie heißt die Veranstaltung?', hint: 'Ein kurzer, klarer Titel, zum Beispiel: Vortrag über die Kraft der Farben.', parts: ['#titlediv', '#kn-part-org'], check: 'title' },
      { key: 'wann', name: 'Wann', question: 'Wann findet die Veranstaltung statt?', hint: 'Datum und Beginn genügen. Das Ende können Sie angeben, wenn Sie es wissen.', parts: ['#kn-section-when'], check: 'when' },
      { key: 'wo', name: 'Wo', question: 'Wo findet sie statt?', hint: 'Findet sie bei Ihnen statt, genügt ein Klick auf „Adresse unserer Einrichtung übernehmen“.', parts: ['#kn-section-where'] },
      { key: 'beschreibung', name: 'Beschreibung', question: 'Was erwartet die Besucher?', hint: 'Ein paar Sätze reichen: worum es geht, wer mitwirkt und was man wissen sollte. Mit der Eingabetaste beginnt ein neuer Absatz.', parts: ['#postdivrich'] },
      { key: 'themen', name: 'Themen', question: 'Zu welchen Themen passt die Veranstaltung?', hint: 'Wählen Sie ein bis drei Themen. Danach suchen die Besucher, und wer ein Thema abonniert hat, bekommt die Rundmail.', parts: ['#kn-section-topics'], check: 'topics' },
      { key: 'bild', name: 'Bild und Flyer', question: 'Möchten Sie ein Bild oder einen Flyer zeigen?', hint: 'Beides ist freiwillig. Am besten wirkt ein Foto im Querformat. Einen Flyer können Sie als PDF hochladen.', parts: ['#postimagediv', '#kn-part-flyer'] },
      { key: 'eintritt', name: 'Eintritt und Anmeldung', question: 'Kostet die Veranstaltung Eintritt?', hint: 'Freiwillig. Braucht es eine Anmeldung über eine Internetseite, tragen Sie darunter deren Adresse ein.', parts: ['#kn-section-price', '#kn-part-registration'] },
      { key: 'rundmail', name: 'Rundmail', question: 'Soll eine Rundmail verschickt werden?', hint: 'Sie geht an alle, die Ihre Einrichtung oder eines der Themen abonniert haben, und an alle mit „Alles erhalten“. Titel, Bild und Text kommen von selbst hinein.', parts: ['#kn-mail-box'] },
      { key: 'pruefen', name: 'Prüfen', question: 'Stimmt alles?', hint: 'Hier stehen Ihre Angaben noch einmal. Mit „Ändern“ kommen Sie zum passenden Schritt.', summary: true, more: ['#kn-part-banner', '#kn-part-public-info', '#kn-internal', '#kn-part-cancelled'] }
    ],
    kn_job: [
      { key: 'titel', name: 'Titel', question: 'Welche Stelle ist frei?', hint: 'Zum Beispiel: Klassenlehrerin oder Klassenlehrer für die Unterstufe.', parts: ['#titlediv', '#kn-part-org'], check: 'title' },
      { key: 'beschreibung', name: 'Beschreibung', question: 'Was gehört zur Stelle?', hint: 'Die Aufgaben, was Sie sich wünschen und was Sie bieten. Mit der Eingabetaste beginnt ein neuer Absatz.', parts: ['#postdivrich'] },
      { key: 'ort', name: 'Ort und Umfang', question: 'Wo ist die Stelle, und in welchem Umfang?', hint: 'Zum Beispiel: Überlingen, 60 bis 80 Prozent.', parts: ['#kn-part-place'] },
      { key: 'frist', name: 'Frist', question: 'Bis wann kann man sich bewerben?', hint: 'Freiwillig.', parts: ['#kn-part-deadline'] },
      { key: 'bewerbung', name: 'Bewerbung', question: 'Wie bewirbt man sich?', hint: 'Zum Beispiel eine E-Mail-Adresse und eine Ansprechperson.', parts: ['#kn-part-application'] },
      { key: 'bild', name: 'Bild', question: 'Möchten Sie ein Bild zeigen?', hint: 'Freiwillig. Ein Foto im Querformat macht die Stelle sichtbarer.', parts: ['#postimagediv'] },
      { key: 'rundmail', name: 'Rundmail', question: 'Soll eine Rundmail verschickt werden?', hint: 'Sie geht an alle, die Ihre Einrichtung abonniert haben, und an alle mit „Alles erhalten“. Titel, Bild und Text kommen von selbst hinein.', parts: ['#kn-mail-box'] },
      { key: 'pruefen', name: 'Prüfen', question: 'Stimmt alles?', hint: 'Hier stehen Ihre Angaben noch einmal. Mit „Ändern“ kommen Sie zum passenden Schritt.', summary: true, more: [] }
    ],
    kn_news: [
      { key: 'titel', name: 'Überschrift', question: 'Wie lautet die Überschrift?', hint: 'Kurz und klar, zum Beispiel: Neue Räume für den Kindergarten.', parts: ['#titlediv', '#kn-part-org'], check: 'title' },
      { key: 'beschreibung', name: 'Text', question: 'Was möchten Sie mitteilen?', hint: 'Mit der Eingabetaste beginnt ein neuer Absatz.', parts: ['#postdivrich'] },
      { key: 'bild', name: 'Bild', question: 'Möchten Sie ein Bild zeigen?', hint: 'Freiwillig. Am besten wirkt ein Foto im Querformat.', parts: ['#postimagediv'] },
      { key: 'rundmail', name: 'Rundmail', question: 'Soll eine Rundmail verschickt werden?', hint: 'Sie geht an alle, die Ihre Einrichtung abonniert haben, und an alle mit „Alles erhalten“. Titel, Bild und Text kommen von selbst hinein.', parts: ['#kn-mail-box'] },
      { key: 'pruefen', name: 'Prüfen', question: 'Stimmt alles?', hint: 'Hier stehen Ihre Angaben noch einmal. Mit „Ändern“ kommen Sie zum passenden Schritt.', summary: true, more: [] }
    ]
  };

  function buildWizard(box) {
    const postBody = document.getElementById('post-body');
    const steps = (STEPS[box.dataset.knWizard] || []).filter(step => step.summary || step.parts.some(selector => document.querySelector(selector)));
    if (!postBody || steps.length < 2) return;
    body.classList.add('kn-wizard-on');
    const status = box.dataset.knStatus, live = status === 'publish' || status === 'future';
    const publish = document.getElementById('publish'), save = document.getElementById('save-post');

    // On top: the list of steps, "Schritt 2 von 9", the question and a short hint.
    const head = make('div', { class: 'kn-step-head' });
    const list = make('ol', { class: 'kn-step-list', 'aria-label': 'Alle Schritte' });
    steps.forEach((step, index) => {
      const item = make('li');
      item.appendChild(make('button', { type: 'button', 'data-kn-go': String(index) }, (index + 1) + '. ' + step.name));
      list.appendChild(item);
    });
    const count = make('p', { class: 'kn-step-count' }), question = make('h2', { class: 'kn-step-question', tabindex: '-1' }), hint = make('p', { class: 'kn-step-hint' });
    const error = make('div', { class: 'kn-step-error', id: 'kn-step-error', role: 'alert', hidden: true });
    head.append(list, count, question, hint, error);
    postBody.insertBefore(head, postBody.firstChild);

    // The last step: the confirmation after saving, the summary and, folded, the rarely needed details.
    const last = steps[steps.length - 1];
    const summary = make('div', { class: 'kn-step-summary' });
    const done = document.querySelector('.kn-done');
    if (done) { done.hidden = false; summary.appendChild(done); }
    const rows = make('dl', { class: 'kn-summary' });
    summary.appendChild(rows);
    const copy = document.getElementById('kn-part-duplicate');
    if (copy) summary.appendChild(copy);
    // Cancelling is too important to hide: an existing event shows the tick right here.
    const cancel = document.getElementById('kn-part-cancelled');
    if (cancel && status !== 'auto-draft') { cancel.classList.add('kn-card'); summary.appendChild(cancel); }
    const extra = (last.more || []).map(selector => document.querySelector(selector)).filter(el => el && !summary.contains(el));
    const submitBox = document.getElementById('submitdiv');
    if (extra.length || submitBox) {
      const details = make('details', { class: 'kn-more' });
      details.appendChild(make('summary', {}, 'Weitere Angaben (freiwillig)'));
      extra.forEach(el => details.appendChild(el));
      // The publish box of WordPress: here only for "später veröffentlichen"; its buttons are used by the assistant.
      if (submitBox) details.appendChild(submitBox);
      summary.appendChild(details);
    }
    postBody.appendChild(summary);

    // Below every step: back and next; at the end save or publish.
    const nav = make('div', { class: 'kn-step-nav' });
    const back = make('button', { type: 'button', class: 'kn-big-button', 'data-kn-back': true }, '‹ Zurück');
    const next = make('button', { type: 'button', class: 'kn-big-button kn-big-primary', 'data-kn-next': true }, 'Weiter ›');
    const finalSave = make('button', { type: 'button', class: 'kn-big-button', hidden: true }, 'Speichern, noch nicht sichtbar');
    const publishLabel = () => publish && /plan|schedul/i.test(publish.value) ? 'Veröffentlichung planen' : (live ? 'Änderungen speichern' : 'Auf der Website veröffentlichen');
    const finalPublish = make('button', { type: 'button', class: 'kn-big-button kn-big-primary', hidden: true }, publishLabel());
    // WordPress renames its button when a later date is set under "Weitere Angaben"; the assistant follows.
    document.addEventListener('click', e => { if (e.target.closest('.save-timestamp, .cancel-timestamp')) window.setTimeout(() => { finalPublish.textContent = publishLabel(); }, 0); });
    const earlyRow = make('p', { class: 'kn-step-early' });
    const early = make('button', { type: 'button', class: 'kn-link-button', hidden: true }, 'Zwischendurch speichern');
    earlyRow.appendChild(early);
    const finals = make('span', { class: 'kn-step-final' });
    finals.append(finalPublish, finalSave);
    nav.append(back, next, finals, earlyRow);
    postBody.appendChild(nav);

    const parts = new Set();
    steps.forEach(step => (step.parts || []).forEach(selector => { const el = document.querySelector(selector); if (el) parts.add(el); }));
    const clearError = () => {
      error.hidden = true; error.textContent = '';
      document.querySelectorAll('.kn-invalid').forEach(el => el.classList.remove('kn-invalid'));
      document.querySelectorAll('[aria-invalid]').forEach(el => {
        el.removeAttribute('aria-invalid');
        const rest = (el.getAttribute('aria-describedby') || '').split(' ').filter(id => id && id !== 'kn-step-error').join(' ');
        if (rest) el.setAttribute('aria-describedby', rest); else el.removeAttribute('aria-describedby');
      });
    };
    let current = 0;

    // Required answers: title, date with beginning (and a later end), one to three topics.
    const problem = check => {
      if (check === 'title') {
        if (!value('#title').trim()) return { text: 'Tragen Sie einen Titel ein.', field: '#title' };
        // Administrators choose the institution in the same step; without one the entry stays a draft.
        const org = document.getElementById('kn-org');
        return org && !Number(org.value) ? { text: 'Wählen Sie die verantwortliche Institution.', field: '#kn-org' } : null;
      }
      if (check === 'when') {
        if (!field('start_date')) return { text: 'Tragen Sie das Datum ein.', field: '#kn-start-date' };
        if (!field('start_time')) return { text: 'Tragen Sie die Uhrzeit ein, zu der die Veranstaltung beginnt.', field: '#kn-start-time' };
        if (otherDay && otherDay.checked && !field('end_date')) return { text: 'Tragen Sie das Enddatum ein oder nehmen Sie das Häkchen „Endet an einem anderen Tag“ weg.', field: '#kn-end-date' };
        const t = times();
        if (t.end && t.end <= t.start) return { text: 'Das Ende liegt vor dem Beginn. Endet die Veranstaltung an einem anderen Tag, setzen Sie das Häkchen „Endet an einem anderen Tag“.', field: '#kn-end-time' };
        return null;
      }
      if (check === 'topics') {
        const chosen = document.querySelectorAll('[name="kn_topics[]"]:checked').length;
        return chosen >= 1 && chosen <= 3 ? null : { text: 'Wählen Sie mindestens ein Thema.', field: '[name="kn_topics[]"]', mark: '#kn-section-topics .kn-topic-choices' };
      }
      return null;
    };
    const showError = found => {
      error.textContent = found.text; error.hidden = false;
      // On a phone the message can be far above the "Weiter" button.
      error.scrollIntoView({ block: 'nearest' });
      const el = found.el || document.querySelector(found.field), mark = found.el || document.querySelector(found.mark || found.field);
      if (mark) mark.classList.add('kn-invalid');
      if (el) {
        el.setAttribute('aria-invalid', 'true');
        // Screen readers read the message together with the field.
        const described = (el.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
        if (!described.includes('kn-step-error')) el.setAttribute('aria-describedby', described.concat('kn-step-error').join(' '));
        el.focus({ preventScroll: true });
      }
    };

    // The summary: one row per step with the answer and "Ändern".
    const topicNames = () => Array.from(document.querySelectorAll('[name="kn_topics[]"]:checked')).map(input => input.closest('label').textContent.trim()).join(', ');
    const mediaName = selector => { const input = document.querySelector(selector); if (!input || !input.value) return ''; const name = input.closest('[data-kn-media]').querySelector('.kn-media-name'); return name ? name.textContent.trim() : 'ausgewählt'; };
    const answers = {
      titel: () => value('#title').trim(),
      wann: () => whenText(),
      wo: () => [field('location'), field('address'), [field('zip'), field('city')].filter(Boolean).join(' ')].filter(Boolean).join(', '),
      beschreibung: () => { const text = editorText(); return text.length > 140 ? text.slice(0, 140) + ' …' : text; },
      themen: () => topicNames(),
      bild: () => [document.querySelector('#postimagediv img') ? 'Bild ausgewählt' : 'kein Bild', document.getElementById('kn-flyer') ? (mediaName('#kn-flyer') ? 'Flyer: ' + mediaName('#kn-flyer') : 'kein Flyer') : ''].filter(Boolean).join(', '),
      eintritt: () => { const mode = document.querySelector('[name="kn_fields[price_mode]"]:checked'); const price = mode && mode.value === 'free' ? 'kostenlos' : (mode && mode.value === 'paid' ? field('price') : ''); const link = field('registration_url'); return [price, link ? 'Anmeldung: ' + link : ''].filter(Boolean).join(', '); },
      rundmail: () => { const mode = document.querySelector('[name="kn_fields[mail_mode]"]:checked'); return mode ? mode.closest('label').textContent.trim() : ''; },
      ort: () => [field('location'), field('workload')].filter(Boolean).join(', '),
      frist: () => { const d = field('deadline'); return /^\d{4}-\d{2}-\d{2}$/.test(d) ? date.format(new Date(d + 'T12:00')) : 'keine Frist'; },
      bewerbung: () => field('application')
    };
    const renderSummary = () => {
      rows.replaceChildren();
      steps.slice(0, -1).forEach((step, index) => {
        const answer = (answers[step.key] || (() => ''))();
        const missing = step.check && problem(step.check);
        const row = make('div');
        const text = make('dd', missing ? { class: 'kn-missing' } : {}, missing ? (missing.field === '#kn-org' ? 'Institution fehlt noch' : 'fehlt noch') : (answer || 'keine Angabe'));
        const change = make('dd');
        change.appendChild(make('button', { type: 'button', class: 'kn-link-button', 'data-kn-go': String(index), 'aria-label': step.name + ' ändern' }, 'Ändern'));
        row.append(make('dt', {}, step.name), text, change);
        rows.appendChild(row);
      });
    };

    const show = (index, focus) => {
      current = Math.max(0, Math.min(index, steps.length - 1));
      const step = steps[current];
      clearError();
      const visible = new Set((step.parts || []).map(selector => document.querySelector(selector)).filter(Boolean));
      parts.forEach(el => el.classList.toggle('kn-step-off', !visible.has(el)));
      // A box of WordPress shows only when it holds a part of this step.
      postBody.querySelectorAll('.postbox').forEach(boxEl => {
        if (parts.has(boxEl) || summary.contains(boxEl)) return;
        boxEl.classList.toggle('kn-step-off', !Array.from(visible).some(el => boxEl.contains(el)));
      });
      summary.hidden = !step.summary;
      if (step.summary) renderSummary();
      count.textContent = 'Schritt ' + (current + 1) + ' von ' + steps.length;
      question.textContent = step.question;
      hint.textContent = step.hint || '';
      list.querySelectorAll('[data-kn-go]').forEach(button => { if (Number(button.dataset.knGo) === current) button.setAttribute('aria-current', 'step'); else button.removeAttribute('aria-current'); });
      back.hidden = current === 0;
      next.hidden = Boolean(step.summary);
      finalPublish.hidden = !step.summary;
      finalSave.hidden = !step.summary || live || !save;
      early.hidden = Boolean(step.summary) || live || !save;
      if (focus) { window.scrollTo(0, 0); question.focus({ preventScroll: true }); }
      // The text editor was hidden; it needs to know its size again.
      if (step.parts && step.parts.includes('#postdivrich')) window.dispatchEvent(new Event('resize'));
    };
    const firstProblem = () => {
      for (let index = 0; index < steps.length; index++) { const found = steps[index].check && problem(steps[index].check); if (found) return { index, found }; }
      return null;
    };

    list.addEventListener('click', e => { const button = e.target.closest('[data-kn-go]'); if (button) show(Number(button.dataset.knGo), true); });
    rows.addEventListener('click', e => { const button = e.target.closest('[data-kn-go]'); if (button) show(Number(button.dataset.knGo), true); });
    back.addEventListener('click', () => show(current - 1, true));
    next.addEventListener('click', () => {
      const found = steps[current].check && problem(steps[current].check);
      if (found) { showError(found); return; }
      show(current + 1, true);
    });
    // The browser does not send a form with an invalid field (a web address without "https://", a wrong date),
    // but it cannot point to a field in a hidden step. The assistant opens that step and names the problem.
    const form = document.getElementById('post');
    const send = button => {
      if (!button) return;
      const bad = form ? Array.from(form.elements).find(el => el.willValidate && !el.checkValidity()) : null;
      if (!bad) { button.click(); return; }
      const index = steps.findIndex(step => (step.parts || []).some(selector => { const part = document.querySelector(selector); return part && part.contains(bad); }));
      show(index >= 0 ? index : steps.length - 1, true);
      const fold = bad.closest('details');
      if (fold) fold.open = true;
      // Own words instead of the browser's message, which may use "du" or technical terms.
      const words = {
        url: 'Tragen Sie die Internetadresse vollständig und ohne Leerzeichen ein, zum Beispiel https://www.beispiel.de.',
        date: 'Tragen Sie Tag, Monat und Jahr ein, zum Beispiel 24.12.2026. Das Datum muss es im Kalender geben.',
        time: 'Tragen Sie die Uhrzeit mit Stunden und Minuten ein, zum Beispiel 14:30.'
      };
      showError({ text: words[bad.type] || 'Mit dieser Eingabe stimmt etwas nicht. Lesen Sie den Hinweis zum Feld und tragen Sie die Angabe noch einmal ein.', el: bad });
    };
    finalPublish.addEventListener('click', () => {
      const first = firstProblem();
      if (first) { show(first.index, true); showError(first.found); return; }
      send(publish);
    });
    finalSave.addEventListener('click', () => send(save));
    early.addEventListener('click', () => send(save));
    // Enter in a single-line field goes to the next step instead of sending the form half-filled.
    postBody.addEventListener('keydown', e => {
      if (e.key !== 'Enter' || !e.target.matches('input[type=text], input[type=url], input[type=date], input[type=time], #title')) return;
      e.preventDefault();
      if (!next.hidden) next.click();
    });

    // Start: a new entry with step 1; after saving with the summary; after an error with the step that needs a change.
    const notice = document.querySelector('.kn-error[data-kn-step]');
    let start = status === 'auto-draft' ? 0 : steps.length - 1;
    if (notice) { const index = steps.findIndex(step => step.key === notice.dataset.knStep); if (index >= 0) start = index; }
    show(start, false);
    // The message after saving is read out first: the error, or else the confirmation.
    const message = document.querySelector('.kn-error') || (done && !done.hidden ? done : null);
    if (message) { message.setAttribute('tabindex', '-1'); message.focus({ preventScroll: true }); }
  }

  // Network forms: after the first click the button waits, so a second click does not save or invite twice.
  document.querySelectorAll('form.kn-network-form').forEach(form => form.addEventListener('submit', () => {
    const button = form.querySelector('button[type=submit]');
    if (button) { button.dataset.knLabel = button.dataset.knLabel || button.textContent; window.setTimeout(() => { button.disabled = true; button.textContent = 'Wird gespeichert …'; }, 0); }
  }));
  // Back to the page with the browser's back button: the button works again.
  window.addEventListener('pageshow', e => { if (e.persisted) document.querySelectorAll('form.kn-network-form button[type=submit][disabled]').forEach(button => { button.disabled = false; if (button.dataset.knLabel) button.textContent = button.dataset.knLabel; }); });
  // Deleting asks first (network meetings).
  document.querySelectorAll('[data-kn-confirm]').forEach(link => link.addEventListener('click', e => { if (!window.confirm(link.dataset.knConfirm)) e.preventDefault(); }));

  // Help page: the print button prints the whole guide, with every "Mehr dazu" section opened.
  document.querySelectorAll('[data-kn-print]').forEach(button => { button.hidden = false; button.addEventListener('click', () => window.print()); });
  window.addEventListener('beforeprint', () => document.querySelectorAll('.kn-guide details:not([open])').forEach(more => { more.open = true; more.dataset.knPrintOpened = '1'; }));
  window.addEventListener('afterprint', () => document.querySelectorAll('.kn-guide details[data-kn-print-opened]').forEach(more => { more.open = false; delete more.dataset.knPrintOpened; }));

  // Started last: the steps above must be defined first.
  const wizard = document.querySelector('[data-kn-wizard]');
  if (wizard && body.classList.contains('kn-focus')) buildWizard(wizard);
})();
