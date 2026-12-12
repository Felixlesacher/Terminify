/* KonstAnth – Gutenberg-Blöcke mit Live-Vorschau. Dynamische Blöcke: Die Ausgabe erzeugt der Server, wie beim Shortcode. */
(function (blocks, element, blockEditor, components, ServerSideRender) {
  'use strict';
  if (!blocks || !ServerSideRender) { return; }
  var el = element.createElement;
  var data = window.knBlocks || { institutions: [] };
  var defs = [
    { name: 'events', title: 'KonstAnth: Veranstaltungen', icon: 'calendar-alt', description: 'Veranstaltungen mit Filtern, Liste und Monatskalender.', layout: 'list' },
    { name: 'jobs', title: 'KonstAnth: Stellen', icon: 'id-alt', description: 'Offene Stellen der Einrichtungen, mit Suchleiste.', layout: 'grid', search: true },
    { name: 'institutions', title: 'KonstAnth: Einrichtungen', icon: 'groups', description: 'Verzeichnis der Einrichtungen, mit Suchleiste.', layout: 'grid', search: true },
    { name: 'news', title: 'KonstAnth: Nachrichten', icon: 'megaphone', description: 'Nachrichten der Einrichtungen.', layout: 'grid' },
    { name: 'donations', title: 'KonstAnth: Fördern', icon: 'heart', description: 'Förder- und Spendenangaben der Einrichtungen, mit Suchleiste.', layout: 'grid', search: true },
    { name: 'upcoming', title: 'KonstAnth: Aktuelle Veranstaltungen', icon: 'calendar', description: 'Die nächsten Veranstaltungen nebeneinander, etwa für die Startseite, mit Knopf zu allen Veranstaltungen.', upcoming: true },
    { name: 'network-donation', title: 'KonstAnth: Spendenaufruf des Netzwerks', icon: 'heart', description: 'Zeigt den Spendenaufruf des Netzwerks mit Spendenziel. Läuft keiner, steht der allgemeine Text da. Der Knopf führt zur Seite „Fördern“.', networkDonation: true },
    { name: 'newsletter', title: 'KonstAnth: Rundmail-Anmeldung', icon: 'email-alt', description: 'Anmeldung zu Themen, Einrichtungen oder „Alles erhalten“, mit Bestätigung per E-Mail.', newsletter: true }
  ];
  var institutions = [{ label: 'Alle Einrichtungen', value: 0 }].concat((data.institutions || []).map(function (item) { return { label: item.title, value: item.id }; }));

  defs.forEach(function (def) {
    var attributes = def.networkDonation ? { link: { type: 'string', default: '' } } : { institution: { type: 'number', default: 0 } };
    if (def.networkDonation) {
      // Only the target of the button; the text comes from "Spenden für das Netzwerk" in the backend.
    } else if (def.upcoming) {
      attributes.limit = { type: 'number', default: 3 };
      attributes.heading = { type: 'string', default: 'Unsere aktuellen Veranstaltungen' };
      attributes.button = { type: 'string', default: 'Alle Veranstaltungen' };
      attributes.link = { type: 'string', default: '' };
    } else if (!def.newsletter) {
      attributes.limit = { type: 'number', default: 12 };
      attributes.layout = { type: 'string', default: def.layout };
      attributes.heading = { type: 'string', default: '' };
      if (def.search) { attributes.search = { type: 'boolean', default: true }; }
      if (def.name === 'donations') { attributes.network = { type: 'boolean', default: true }; }
    }
    blocks.registerBlockType('konstanth/' + def.name, {
      apiVersion: 3,
      title: def.title,
      description: def.description,
      icon: def.icon,
      category: 'konstanth',
      attributes: attributes,
      supports: { html: false },
      edit: function (props) {
        var a = props.attributes, set = props.setAttributes;
        var controls = def.networkDonation ? [] : [
          el(components.SelectControl, { key: 'institution', label: 'Einrichtung', value: a.institution, options: institutions, onChange: function (v) { set({ institution: parseInt(v, 10) || 0 }); } })
        ];
        if (def.networkDonation) {
          controls.push(el(components.TextControl, { key: 'link', label: 'Ziel des Knopfs', help: 'Wenn Sie nichts eintragen, führt der Knopf zur Seite „Fördern“. Sonst tragen Sie eine Adresse wie /foerdern/ ein.', value: a.link, onChange: function (v) { set({ link: v }); } }));
        } else if (def.upcoming) {
          controls.push(
            el(components.RangeControl, { key: 'limit', label: 'Anzahl Veranstaltungen', min: 1, max: 12, value: a.limit, onChange: function (v) { set({ limit: v || 3 }); } }),
            el(components.TextControl, { key: 'heading', label: 'Überschrift (leer = keine)', value: a.heading, onChange: function (v) { set({ heading: v }); } }),
            el(components.TextControl, { key: 'button', label: 'Text des Knopfs (leer = kein Knopf)', value: a.button, onChange: function (v) { set({ button: v }); } }),
            el(components.TextControl, { key: 'link', label: 'Ziel des Knopfs', help: 'Leer lassen: automatisch die Seite mit der Veranstaltungsliste. Sonst z. B. /veranstaltungen/', value: a.link, onChange: function (v) { set({ link: v }); } })
          );
        } else if (!def.newsletter) {
          controls.push(
            el(components.RangeControl, { key: 'limit', label: 'Einträge pro Seite', min: 1, max: 100, value: a.limit, onChange: function (v) { set({ limit: v || 12 }); } }),
            el(components.SelectControl, { key: 'layout', label: 'Anordnung', value: a.layout, options: [{ label: 'Liste', value: 'list' }, { label: 'Raster', value: 'grid' }], onChange: function (v) { set({ layout: v }); } }),
            el(components.TextControl, { key: 'heading', label: 'Überschrift (optional)', value: a.heading, onChange: function (v) { set({ heading: v }); } })
          );
          if (def.search) { controls.push(el(components.ToggleControl, { key: 'search', label: 'Suchleiste anzeigen', checked: a.search !== false, onChange: function (v) { set({ search: !!v }); } })); }
          if (def.name === 'donations') { controls.push(el(components.ToggleControl, { key: 'network', label: 'Spendenaufruf des Netzwerks darüber zeigen', checked: a.network !== false, onChange: function (v) { set({ network: !!v }); } })); }
        }
        return el('div', blockEditor.useBlockProps(),
          el(blockEditor.InspectorControls, null, el(components.PanelBody, { title: 'Einstellungen', initialOpen: true }, controls)),
          // The preview is inert so clicks select the block instead of following links.
          el('div', { style: { pointerEvents: 'none' } }, el(ServerSideRender, { block: 'konstanth/' + def.name, attributes: a }))
        );
      },
      save: function () { return null; }
    });
  });
})(window.wp && window.wp.blocks, window.wp && window.wp.element, window.wp && window.wp.blockEditor, window.wp && window.wp.components, window.wp && window.wp.serverSideRender);
