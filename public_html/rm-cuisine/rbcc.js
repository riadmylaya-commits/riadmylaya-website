(function () {
  'use strict';
  var I18N = {
    fr: {
      eyebrow: 'Expérience au riad', title: 'Cours de cuisine marocaine', perPerson: '/ personne', people: 'personnes',
      steps: ['Entrées', 'Plat', 'Dessert', 'Réservation', 'Récapitulatif'],
      starters: 'Choisissez vos entrées', mains: 'Choisissez votre plat principal', desserts: 'Choisissez votre dessert',
      pick: function (n) { return n > 1 ? 'Sélectionnez exactement ' + n + ' salades marocaines.' : 'Sélectionnez 1 proposition.'; },
      maxReached: 'Maximum atteint : décochez un plat pour en choisir un autre.',
      next: 'Continuer', back: 'Retour', review: 'Voir le récapitulatif', send: 'Envoyer ma demande', sending: 'Envoi…',
      details: 'Vos informations', participants: 'Nombre de participants', date: 'Date souhaitée', time: 'Horaire',
      chooseDate: 'Choisissez d\'abord une date.', noDates: 'Aucune date disponible pour le moment. Écrivez-nous sur WhatsApp.',
      placesLeft: function (n) { return n + ' place' + (n > 1 ? 's' : '') + ' restante' + (n > 1 ? 's' : ''); },
      firstName: 'Prénom', lastName: 'Nom', whatsapp: 'Numéro WhatsApp', whatsappPh: '+33 6 12 34 56 78', email: 'E-mail',
      allergies: 'Allergies ou restrictions alimentaires', allergiesPh: 'Ex. : végétarien, sans gluten, allergie aux fruits à coque…',
      total: 'Total', summary: 'Votre demande', edit: 'Modifier',
      pending: 'Votre demande sera en attente de confirmation : nous vérifions la disponibilité et vous répondons rapidement. Le cours se règle sur place en espèces.',
      okTitle: 'Demande enregistrée', okRef: 'Référence', okMail: function (e) { return 'Un récapitulatif a été envoyé à ' + e + '.'; },
      okWa: 'Dernière étape : envoyez-nous votre demande sur WhatsApp. Le message est déjà rédigé, il vous suffit d\'appuyer sur « Envoyer ».',
      waBtn: 'Envoyer sur WhatsApp', again: 'Nouvelle demande',
      months: ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
      dows: ['lun', 'mar', 'mer', 'jeu', 'ven', 'sam', 'dim'],
      required: 'Merci de compléter les champs indiqués.', test: 'Mode test – page privée, non visible des clients',
      errors: {
        fields: 'Merci de compléter les champs indiqués.', people: 'Nombre de participants non valide.',
        menu_starters: 'Le choix des entrées n\'est plus valide, merci de le refaire.', menu_mains: 'Le choix du plat n\'est plus valide, merci de le refaire.', menu_desserts: 'Le choix du dessert n\'est plus valide, merci de le refaire.',
        slot_unavailable: 'Ce créneau vient d\'être pris ou n\'est plus disponible. Merci d\'en choisir un autre.', not_enough_places: 'Il ne reste plus assez de places sur ce créneau.', sync_unavailable: 'Vérification des disponibilités momentanément indisponible. Merci de réessayer dans quelques instants ou de nous contacter par WhatsApp.',
        duplicate: 'Vous avez déjà une demande pour ce créneau.', rate: 'Trop de demandes envoyées. Merci de réessayer plus tard ou de nous écrire sur WhatsApp.',
        too_fast: 'Merci de vérifier votre demande puis de réessayer.', generic: 'Une erreur est survenue. Merci de réessayer ou de nous écrire sur WhatsApp.'
      }
    },
    en: {
      eyebrow: 'At the riad', title: 'Moroccan cooking class', perPerson: '/ person', people: 'people',
      steps: ['Starters', 'Main', 'Dessert', 'Booking', 'Summary'],
      starters: 'Choose your starters', mains: 'Choose your main course', desserts: 'Choose your dessert',
      pick: function (n) { return n > 1 ? 'Select exactly ' + n + ' Moroccan salads.' : 'Select 1 option.'; },
      maxReached: 'Maximum reached: untick a dish to choose another one.',
      next: 'Continue', back: 'Back', review: 'Review my request', send: 'Send my request', sending: 'Sending…',
      details: 'Your details', participants: 'Number of participants', date: 'Preferred date', time: 'Time',
      chooseDate: 'Please choose a date first.', noDates: 'No dates available at the moment. Message us on WhatsApp.',
      placesLeft: function (n) { return n + ' place' + (n > 1 ? 's' : '') + ' left'; },
      firstName: 'First name', lastName: 'Last name', whatsapp: 'WhatsApp number', whatsappPh: '+44 7700 900123', email: 'E-mail',
      allergies: 'Allergies or dietary restrictions', allergiesPh: 'E.g. vegetarian, gluten-free, nut allergy…',
      total: 'Total', summary: 'Your request', edit: 'Edit',
      pending: 'Your request will be awaiting confirmation: we check availability and get back to you quickly. The class is paid on site in cash.',
      okTitle: 'Request received', okRef: 'Reference', okMail: function (e) { return 'A summary has been sent to ' + e + '.'; },
      okWa: 'Last step: send us your request on WhatsApp. The message is ready, just tap “Send”.',
      waBtn: 'Send on WhatsApp', again: 'New request',
      months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      dows: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
      required: 'Please fill in the highlighted fields.', test: 'Test mode – private page, not visible to guests',
      errors: {
        fields: 'Please fill in the highlighted fields.', people: 'Invalid number of participants.',
        menu_starters: 'Your starters are no longer valid, please choose again.', menu_mains: 'Your main course is no longer valid, please choose again.', menu_desserts: 'Your dessert is no longer valid, please choose again.',
        slot_unavailable: 'This time slot has just been taken or is no longer available. Please choose another one.', not_enough_places: 'Not enough places left on this time slot.', sync_unavailable: 'Availability check is temporarily unavailable. Please try again shortly or contact us via WhatsApp.',
        duplicate: 'You already have a request for this time slot.', rate: 'Too many requests. Please try again later or message us on WhatsApp.',
        too_fast: 'Please check your request and try again.', generic: 'Something went wrong. Please try again or message us on WhatsApp.'
      }
    },
    es: {
      eyebrow: 'Experiencia en el riad', title: 'Clase de cocina marroquí', perPerson: '/ persona', people: 'personas',
      steps: ['Entrantes', 'Plato', 'Postre', 'Reserva', 'Resumen'],
      starters: 'Elija sus entrantes', mains: 'Elija su plato principal', desserts: 'Elija su postre',
      pick: function (n) { return n > 1 ? 'Seleccione exactamente ' + n + ' ensaladas marroquíes.' : 'Seleccione 1 opción.'; },
      maxReached: 'Máximo alcanzado: desmarque un plato para elegir otro.',
      next: 'Continuar', back: 'Volver', review: 'Ver el resumen', send: 'Enviar mi solicitud', sending: 'Enviando…',
      details: 'Sus datos', participants: 'Número de participantes', date: 'Fecha deseada', time: 'Horario',
      chooseDate: 'Elija primero una fecha.', noDates: 'No hay fechas disponibles por el momento. Escríbanos por WhatsApp.',
      placesLeft: function (n) { return n + ' plaza' + (n > 1 ? 's' : '') + ' libre' + (n > 1 ? 's' : ''); },
      firstName: 'Nombre', lastName: 'Apellidos', whatsapp: 'Número de WhatsApp', whatsappPh: '+34 612 34 56 78', email: 'E-mail',
      allergies: 'Alergias o restricciones alimentarias', allergiesPh: 'Ej.: vegetariano, sin gluten, alergia a los frutos secos…',
      total: 'Total', summary: 'Su solicitud', edit: 'Modificar',
      pending: 'Su solicitud quedará pendiente de confirmación: comprobamos la disponibilidad y le respondemos rápidamente. La clase se paga en el riad en efectivo.',
      okTitle: 'Solicitud registrada', okRef: 'Referencia', okMail: function (e) { return 'Hemos enviado un resumen a ' + e + '.'; },
      okWa: 'Último paso: envíenos su solicitud por WhatsApp. El mensaje ya está redactado, solo tiene que pulsar «Enviar».',
      waBtn: 'Enviar por WhatsApp', again: 'Nueva solicitud',
      months: ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'],
      dows: ['lun', 'mar', 'mié', 'jue', 'vie', 'sáb', 'dom'],
      required: 'Complete los campos indicados.', test: 'Modo de prueba – página privada, no visible para los clientes',
      errors: {
        fields: 'Complete los campos indicados.', people: 'Número de participantes no válido.',
        menu_starters: 'Su elección de entrantes ya no es válida, elija de nuevo.', menu_mains: 'Su plato principal ya no es válido, elija de nuevo.', menu_desserts: 'Su postre ya no es válido, elija de nuevo.',
        slot_unavailable: 'Este horario acaba de reservarse o ya no está disponible. Elija otro.', not_enough_places: 'No quedan suficientes plazas en este horario.', sync_unavailable: 'La verificación de disponibilidad no está disponible temporalmente. Inténtelo de nuevo en unos instantes o contáctenos por WhatsApp.',
        duplicate: 'Ya tiene una solicitud para este horario.', rate: 'Demasiadas solicitudes. Inténtelo más tarde o escríbanos por WhatsApp.',
        too_fast: 'Revise su solicitud y vuelva a intentarlo.', generic: 'Se ha producido un error. Inténtelo de nuevo o escríbanos por WhatsApp.'
      }
    }
  };
  var CATS = ['starters', 'mains', 'desserts'];
  var ICONS = { starters: '<svg class="rb-ico" viewBox="0 0 24 24" width="20" height="20" style="width:1em;height:1em;vertical-align:middle" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 21h10" /><path d="M12 21a9 9 0 0 0 9-9H3a9 9 0 0 0 9 9Z" /><path d="M11.38 12a2.4 2.4 0 0 1-.4-4.77 2.4 2.4 0 0 1 3.2-2.77 2.4 2.4 0 0 1 3.47-.63 2.4 2.4 0 0 1 3.37 3.37 2.4 2.4 0 0 1-1.1 3.7 2.51 2.51 0 0 1 .03 1.1" /><path d="m13 12 4-4" /><path d="M10.9 7.25A3.99 3.99 0 0 0 4 10c0 .73.2 1.41.54 2" /></svg>', mains: '<svg class="rb-ico" viewBox="0 0 24 24" width="20" height="20" style="width:1em;height:1em;vertical-align:middle" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21a9 9 0 0 0 9-9H3a9 9 0 0 0 9 9Z" /><path d="M7 21h10" /><path d="M19.5 12 22 6" /><path d="M16.25 3c.27.1.8.53.75 1.36-.06.83-.93 1.2-1 2.02-.05.78.34 1.24.73 1.62" /><path d="M11.25 3c.27.1.8.53.74 1.36-.05.83-.93 1.2-.98 2.02-.06.78.33 1.24.72 1.62" /><path d="M6.25 3c.27.1.8.53.75 1.36-.06.83-.93 1.2-1 2.02-.05.78.34 1.24.74 1.62" /></svg>', desserts: '<svg class="rb-ico" viewBox="0 0 24 24" width="20" height="20" style="width:1em;height:1em;vertical-align:middle" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="4" r="2" /><path d="M10.2 3.2C5.5 4 2 8.1 2 13a2 2 0 0 0 4 0v-1a2 2 0 0 1 4 0v4a2 2 0 0 0 4 0v-4a2 2 0 0 1 4 0v1a2 2 0 0 0 4 0c0-4.9-3.5-9-8.2-9.8" /><path d="M3.2 14.8a9 9 0 0 0 17.6 0" /></svg>' };

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function money(v, cur) { var n = Math.round(v * 100) / 100; return (n % 1 ? n.toFixed(2).replace('.', ',') : String(n)) + ' ' + cur; }
  function pad(n) { return (n < 10 ? '0' : '') + n; }
  function ymd(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }

  function App(root) {
    this.root = root;
    this.opt = JSON.parse(root.getAttribute('data-rbcc'));
    this.t = I18N[this.opt.lang] || I18N.fr;
    this.started = Date.now();
    this.step = 0;
    this.sel = { starters: [], mains: [], desserts: [] };
    this.form = { first_name: '', last_name: '', whatsapp: '', email: '', allergies: '' };
    this.err = '';
    this.badFields = [];
    this.load();
  }

  App.prototype.load = function () {
    var self = this;
    fetch(this.opt.api + 'config.php?lang=' + this.opt.lang, { cache: 'no-store', credentials: 'same-origin', headers: this.opt.nonce ? { 'X-WP-Nonce': this.opt.nonce } : {} })
      .then(function (r) { return r.json(); })
      .then(function (c) {
        self.c = c;
        self.people = c.min_people;
        var first = Object.keys(c.availability)[0];
        self.month = first ? first.slice(0, 7) : c.today.slice(0, 7);
        self.render();
      })
      .catch(function () { self.root.innerHTML = '<div class="rbcc-err">' + esc(self.t.errors.generic) + '</div>'; });
  };

  App.prototype.quota = function (cat) { return this.c.quota[cat] || 0; };
  App.prototype.catOk = function (cat) { return this.sel[cat].length === this.quota(cat); };
  App.prototype.find = function (cat, id) { var l = this.c.menu[cat]; for (var i = 0; i < l.length; i++) if (l[i].id === id) return l[i]; return null; };
  App.prototype.total = function () { return this.c.price * this.people; };

  App.prototype.render = function () {
    var t = this.t, c = this.c, h = '';
    if (this.opt.test) h += '<div class="rbcc-test">' + esc(t.test) + '</div>';
    if (!this.opt.nolang) h += '<div class="rbcc-lang">' + ['fr', 'en', 'es'].map(function (l) {
      var u = new URL(location.href); u.searchParams.set('rbcc_lang', l);
      return '<a href="' + esc(u.toString()) + '" class="' + (l === this.opt.lang ? 'is-on' : '') + '" hreflang="' + l + '">' + l.toUpperCase() + '</a>';
    }, this).join('') + '</div>';
    h += '<div class="rbcc-hero" style="background-image:url(\'' + esc(this.opt.hero) + '\')"><div class="rbcc-hero__in">'
      + '<div class="rbcc-hero__eyebrow">' + esc(t.eyebrow) + '</div><h2>' + esc(t.title) + '</h2><div class="rbcc-chips">'
      + '<span class="rbcc-chip">' + esc(money(c.price, c.currency)) + ' ' + esc(t.perPerson) + '</span>'
      + '<span class="rbcc-chip">' + c.min_people + '–' + c.max_people + ' ' + esc(t.people) + '</span>'
      + (c.duration ? '<span class="rbcc-chip"><svg class="rb-ico" viewBox="0 0 24 24" width="20" height="20" style="width:1.15em;height:1.15em;vertical-align:-.2em" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 22h14" /><path d="M5 2h14" /><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22" /><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2" /></svg> ' + esc(c.duration) + '</span>' : '')
      + '<span class="rbcc-chip"><svg class="rb-ico" viewBox="0 0 24 24" width="20" height="20" style="width:1.15em;height:1.15em;vertical-align:-.2em" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg> ' + esc(c.slots.join(' · ')) + '</span></div></div></div>';
    h += '<div class="rbcc-frame"><div class="rbcc-zellige"></div><ol class="rbcc-steps">';
    for (var i = 0; i < t.steps.length; i++) h += '<li class="' + (i === this.step ? 'is-on' : (i < this.step ? 'is-done' : '')) + '">' + esc(t.steps[i]) + '</li>';
    h += '</ol>';
    if (this.done) h += this.viewDone();
    else if (this.step < 3) h += this.viewCat(CATS[this.step]);
    else if (this.step === 3) h += this.viewDetails();
    else h += this.viewReview();
    h += '</div>';
    this.root.innerHTML = h;
    this.bind();
  };

  App.prototype.viewCat = function (cat) {
    var t = this.t, q = this.quota(cat), n = this.sel[cat].length, full = n >= q, self = this;
    var h = '<div class="rbcc-head"><h3>' + esc(t[cat]) + '</h3><span class="rbcc-count' + (n === q ? ' is-full' : '') + '" aria-live="polite">' + n + ' / ' + q + '</span></div>'
      + '<p class="rbcc-hint">' + esc(t.pick(q)) + (full && q > 1 ? ' ' + esc(t.maxReached) : '') + '</p><div class="rbcc-grid" role="group">';
    this.c.menu[cat].forEach(function (it) {
      var on = self.sel[cat].indexOf(it.id) >= 0, dis = !on && full && q > 1;
      h += '<button type="button" class="rbcc-card' + (q === 1 ? ' rbcc-card--radio' : '') + (on ? ' is-on' : '') + '" data-pick="' + esc(it.id) + '" role="' + (q === 1 ? 'radio' : 'checkbox') + '" aria-checked="' + on + '" aria-disabled="' + dis + '">'
        + (it.photo && it.alt
          ? '<span class="rbcc-card__img"><img class="rbcc-card__photo" src="' + esc(it.photo) + '" alt="' + esc(it.alt) + '" width="768" height="576" loading="lazy" decoding="async"></span>'
          : '<span class="rbcc-card__img"' + (it.photo ? ' style="background-image:url(\'' + esc(it.photo) + '\')"' : '') + '>' + (it.photo ? '' : ICONS[cat]) + '</span>')
        + '<span class="rbcc-card__body"><span class="rbcc-box" aria-hidden="true"></span><span><span class="rbcc-card__name">' + esc(it.name) + '</span>'
        + (it.desc ? '<span class="rbcc-card__desc" style="display:block">' + esc(it.desc) + '</span>' : '') + '</span></span></button>';
    });
    h += '</div>' + this.nav(this.catOk(cat), t.next);
    return h;
  };

  App.prototype.nav = function (canNext, label) {
    return '<div class="rbcc-nav' + (this.step === 3 ? ' rbcc-nav--static' : '') + '">' + (this.step > 0 ? '<button type="button" class="rbcc-btn rbcc-btn--ghost" data-go="-1">← ' + esc(this.t.back) + '</button>' : '<span></span>')
      + '<button type="button" class="rbcc-btn" data-go="1"' + (canNext ? '' : ' disabled') + '>' + esc(label) + ' →</button></div>';
  };

  App.prototype.viewCalendar = function () {
    var t = this.t, av = this.c.availability, keys = Object.keys(av);
    if (!keys.length) return '<div class="rbcc-note">' + esc(t.noDates) + '</div>';
    var y = +this.month.slice(0, 4), m = +this.month.slice(5, 7) - 1;
    var first = new Date(y, m, 1), lead = (first.getDay() + 6) % 7, days = new Date(y, m + 1, 0).getDate();
    var minM = this.c.today.slice(0, 7), maxM = keys[keys.length - 1].slice(0, 7);
    var h = '<div class="rbcc-cal"><div class="rbcc-cal__head"><button type="button" data-month="-1" aria-label="‹"' + (this.month <= minM ? ' disabled' : '') + '>‹</button>'
      + '<span class="rbcc-cal__m">' + esc(t.months[m]) + ' ' + y + '</span><button type="button" data-month="1" aria-label="›"' + (this.month >= maxM ? ' disabled' : '') + '>›</button></div><div class="rbcc-cal__g">';
    t.dows.forEach(function (d) { h += '<span class="rbcc-cal__dow">' + esc(d) + '</span>'; });
    for (var i = 0; i < lead; i++) h += '<span></span>';
    for (var d = 1; d <= days; d++) {
      var key = y + '-' + pad(m + 1) + '-' + pad(d), ok = !!av[key] && this.fits(key);
      h += '<button type="button" class="rbcc-cal__d' + (ok ? ' is-av' : '') + (key === this.date ? ' is-on' : '') + '"' + (ok ? ' data-date="' + key + '"' : ' disabled') + '>' + d + '</button>';
    }
    return h + '</div></div>';
  };

  App.prototype.fits = function (date) {
    var s = this.c.availability[date] || {};
    for (var k in s) if (s[k] >= this.people) return true;
    return false;
  };

  App.prototype.viewDetails = function () {
    var t = this.t, c = this.c, self = this;
    var h = '<div class="rbcc-head"><h3>' + esc(t.details) + '</h3></div>';
    h += '<div class="rbcc-field"><span class="rbcc-label">' + esc(t.participants) + '</span><div class="rbcc-people">'
      + '<button type="button" data-people="-1" aria-label="−"' + (this.people <= c.min_people ? ' disabled' : '') + '>−</button>'
      + '<output aria-live="polite">' + this.people + '</output>'
      + '<button type="button" data-people="1" aria-label="+"' + (this.people >= c.max_people ? ' disabled' : '') + '>+</button>'
      + '<span class="rbcc-hint" style="margin:0">' + c.min_people + '–' + c.max_people + ' ' + esc(t.people) + '</span></div></div>';
    h += '<div class="rbcc-field' + (this.bad('date') ? ' is-err' : '') + '"><span class="rbcc-label">' + esc(t.date) + '</span>' + this.viewCalendar() + '</div>';
    h += '<div class="rbcc-field' + (this.bad('time') ? ' is-err' : '') + '"><span class="rbcc-label">' + esc(t.time) + '</span>';
    if (!this.date) h += '<p class="rbcc-hint">' + esc(t.chooseDate) + '</p>';
    else {
      h += '<div class="rbcc-slots">';
      var slots = this.c.availability[this.date] || {};
      c.slots.forEach(function (s) {
        var left = slots[s] || 0, ok = left >= self.people;
        h += '<button type="button" class="rbcc-slot' + (s === self.time ? ' is-on' : '') + '" data-time="' + s + '"' + (ok ? '' : ' disabled') + ' title="' + esc(t.placesLeft(left)) + '">' + s + '</button>';
      });
      h += '</div>';
    }
    h += '</div>';
    h += '<div class="rbcc-row">' + this.input('first_name', t.firstName, 'text', 'given-name') + this.input('last_name', t.lastName, 'text', 'family-name') + '</div>';
    h += '<div class="rbcc-row">' + this.input('whatsapp', t.whatsapp, 'tel', 'tel', t.whatsappPh) + this.input('email', t.email, 'email', 'email') + '</div>';
    h += '<div class="rbcc-field"><label for="rbcc-allergies">' + esc(t.allergies) + '</label><textarea id="rbcc-allergies" data-f="allergies" rows="3" maxlength="1000" placeholder="' + esc(t.allergiesPh) + '">' + esc(this.form.allergies) + '</textarea></div>';
    h += '<div class="rbcc-hp" aria-hidden="true"><input type="text" tabindex="-1" autocomplete="off" data-hp></div>';
    h += '<div class="rbcc-total"><span>' + esc(t.total) + ' · ' + this.people + ' × ' + esc(money(c.price, c.currency)) + '</span><strong>' + esc(money(this.total(), c.currency)) + '</strong></div>';
    if (this.err) h += '<div class="rbcc-err" role="alert">' + esc(this.err) + '</div>';
    return h + this.nav(true, t.review);
  };

  App.prototype.bad = function (f) { return this.badFields.indexOf(f) >= 0; };

  App.prototype.input = function (name, label, type, ac, ph) {
    return '<div class="rbcc-field' + (this.bad(name) ? ' is-err' : '') + '"><label for="rbcc-' + name + '">' + esc(label) + ' *</label><input id="rbcc-' + name + '" type="' + type + '" data-f="' + name + '" autocomplete="' + ac + '" value="' + esc(this.form[name]) + '"' + (ph ? ' placeholder="' + esc(ph) + '"' : '') + ' required></div>';
  };

  App.prototype.summaryRows = function () {
    var t = this.t, self = this, rows = [];
    rows.push([t.steps[0], this.sel.starters]);
    rows.push([t.steps[1], this.sel.mains]);
    rows.push([t.steps[2], this.sel.desserts]);
    rows = rows.map(function (r, i) { return [r[0], r[1].map(function (id) { var it = self.find(CATS[i], id); return it ? it.name : id; })]; });
    rows.push([t.date, this.fmtDate(this.date)], [t.time, this.time], [t.participants, String(this.people)],
      [t.firstName + ' / ' + t.lastName, this.form.first_name + ' ' + this.form.last_name], [t.whatsapp, this.form.whatsapp], [t.email, this.form.email],
      [t.allergies, this.form.allergies || '—'], [t.total, money(this.total(), this.c.currency) + ' (' + this.people + ' × ' + money(this.c.price, this.c.currency) + ')']);
    return rows;
  };

  App.prototype.fmtDate = function (key) {
    if (!key) return '';
    var d = new Date(+key.slice(0, 4), +key.slice(5, 7) - 1, +key.slice(8, 10));
    return d.getDate() + ' ' + this.t.months[d.getMonth()] + ' ' + d.getFullYear();
  };

  App.prototype.table = function (rows) {
    return '<table class="rbcc-sum">' + rows.map(function (r) {
      var v = Array.isArray(r[1]) ? '<ul>' + r[1].map(function (n) { return '<li>' + esc(n) + '</li>'; }).join('') + '</ul>' : esc(r[1]);
      return '<tr><th scope="row">' + esc(r[0]) + '</th><td>' + v + '</td></tr>';
    }).join('') + '</table>';
  };

  App.prototype.viewReview = function () {
    var t = this.t;
    var h = '<div class="rbcc-head"><h3>' + esc(t.summary) + '</h3></div>' + this.table(this.summaryRows())
      + '<div class="rbcc-note">' + esc(t.pending) + '</div>';
    if (this.err) h += '<div class="rbcc-err" role="alert">' + esc(this.err) + '</div>';
    return h + '<div class="rbcc-nav"><button type="button" class="rbcc-btn rbcc-btn--ghost" data-go="-1">← ' + esc(t.edit) + '</button>'
      + '<button type="button" class="rbcc-btn" data-send' + (this.sending ? ' disabled' : '') + '>' + esc(this.sending ? t.sending : t.send) + '</button></div>';
  };

  App.prototype.viewDone = function () {
    var t = this.t, r = this.done;
    var rows = r.summary.filter(function (x) { return x.key !== 'ref'; }).map(function (x) { return [x.label, x.value]; });
    return '<div class="rbcc-ok"><div class="rbcc-ok__ico">✓</div><h3>' + esc(t.okTitle) + '</h3><p>' + esc(t.okRef) + (this.opt.lang === 'fr' ? ' : ' : ': ') + '<strong>' + esc(r.ref) + '</strong><br>' + esc(t.okMail(r.email)) + '</p></div>'
      + '<p class="rbcc-note">' + esc(t.okWa) + '</p><p><a class="rbcc-btn rbcc-btn--wa" href="' + esc(r.whatsapp_url) + '" target="_blank" rel="noopener"><svg class="rb-ico" viewBox="0 0 24 24" width="20" height="20" style="width:1.25em;height:1.25em;vertical-align:-.25em" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" /></svg> ' + esc(t.waBtn) + '</a></p>'
      + this.table(rows) + '<div class="rbcc-note">' + esc(r.pending_note) + '</div>'
      + '<p style="text-align:center"><button type="button" class="rbcc-btn rbcc-btn--ghost" data-again>' + esc(t.again) + '</button></p>';
  };

  App.prototype.validate = function () {
    var f = this.form, bad = [];
    if (!this.date) bad.push('date');
    if (!this.time) bad.push('time');
    if (!f.first_name.trim()) bad.push('first_name');
    if (!f.last_name.trim()) bad.push('last_name');
    if (f.whatsapp.replace(/\D/g, '').length < 8) bad.push('whatsapp');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email.trim())) bad.push('email');
    this.badFields = bad;
    return !bad.length;
  };

  App.prototype.top = function () {
    var y = this.root.getBoundingClientRect().top + window.pageYOffset - 20;
    if (window.pageYOffset > y) window.scrollTo({ top: y, behavior: 'smooth' });
  };

  App.prototype.bind = function () {
    var self = this, root = this.root;
    root.querySelectorAll('[data-pick]').forEach(function (b) {
      b.addEventListener('click', function () {
        var cat = CATS[self.step], id = b.getAttribute('data-pick'), l = self.sel[cat], q = self.quota(cat), i = l.indexOf(id);
        if (i >= 0) l.splice(i, 1);
        else if (q === 1) self.sel[cat] = [id];
        else if (l.length < q) l.push(id);
        self.render();
        var again = root.querySelector('[data-pick="' + id.replace(/"/g, '') + '"]');
        if (again) again.focus();
      });
    });
    root.querySelectorAll('[data-go]').forEach(function (b) {
      b.addEventListener('click', function () {
        var d = +b.getAttribute('data-go');
        self.err = '';
        if (d > 0 && self.step === 3 && !self.validate()) { self.err = self.t.required; self.render(); return; }
        self.step = Math.max(0, Math.min(4, self.step + d));
        self.render(); self.top();
      });
    });
    root.querySelectorAll('[data-f]').forEach(function (inp) {
      inp.addEventListener('input', function () { self.form[inp.getAttribute('data-f')] = inp.value; });
    });
    root.querySelectorAll('[data-people]').forEach(function (b) {
      b.addEventListener('click', function () {
        self.people = Math.max(self.c.min_people, Math.min(self.c.max_people, self.people + (+b.getAttribute('data-people'))));
        if (self.date && !self.fits(self.date)) { self.date = ''; self.time = ''; }
        if (self.date && self.time && ((self.c.availability[self.date] || {})[self.time] || 0) < self.people) self.time = '';
        self.render();
      });
    });
    root.querySelectorAll('[data-month]').forEach(function (b) {
      b.addEventListener('click', function () {
        var y = +self.month.slice(0, 4), m = +self.month.slice(5, 7) - 1 + (+b.getAttribute('data-month'));
        var d = new Date(y, m, 1); self.month = d.getFullYear() + '-' + pad(d.getMonth() + 1); self.render();
      });
    });
    root.querySelectorAll('[data-date]').forEach(function (b) {
      b.addEventListener('click', function () {
        self.date = b.getAttribute('data-date');
        var s = self.c.availability[self.date] || {}, ok = Object.keys(s).filter(function (k) { return s[k] >= self.people; });
        self.time = ok.length === 1 ? ok[0] : (s[self.time] >= self.people ? self.time : '');
        self.render();
      });
    });
    root.querySelectorAll('[data-time]').forEach(function (b) {
      b.addEventListener('click', function () { self.time = b.getAttribute('data-time'); self.render(); });
    });
    var send = root.querySelector('[data-send]');
    if (send) send.addEventListener('click', function () { self.submit(); });
    var again = root.querySelector('[data-again]');
    if (again) again.addEventListener('click', function () {
      self.done = null; self.step = 0; self.sel = { starters: [], mains: [], desserts: [] }; self.date = ''; self.time = ''; self.load(); self.top();
    });
  };

  App.prototype.submit = function () {
    var self = this, hp = this.root.querySelector('[data-hp]');
    var body = {
      lang: this.opt.lang, people: this.people, date: this.date, time: this.time,
      starters: this.sel.starters, mains: this.sel.mains, desserts: this.sel.desserts,
      first_name: this.form.first_name.trim(), last_name: this.form.last_name.trim(), whatsapp: this.form.whatsapp.trim(),
      email: this.form.email.trim(), allergies: this.form.allergies.trim(),
      website: hp ? hp.value : '', elapsed: Math.round((Date.now() - this.started) / 1000)
    };
    this.sending = true; this.err = ''; this.render();
    var hd = { 'Content-Type': 'application/json' }; if (this.opt.nonce) hd['X-WP-Nonce'] = this.opt.nonce;
    fetch(this.opt.api + 'request.php', { method: 'POST', headers: hd, body: JSON.stringify(body), credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'generic' }; }); })
      .then(function (res) {
        self.sending = false;
        if (res && res.ok) { self.done = res; self.render(); self.top(); return; }
        var code = res && res.error ? res.error : 'generic';
        self.err = self.t.errors[code] || self.t.errors.generic;
        if (res && res.availability) { self.c.availability = res.availability; self.time = ''; self.step = 3; }
        if (code === 'fields' && res.fields) { self.badFields = res.fields; self.step = 3; }
        if (/^menu_/.test(code)) { self.step = CATS.indexOf(code.slice(5)); self.load(); return; }
        self.render();
      })
      .catch(function () { self.sending = false; self.err = self.t.errors.generic; self.render(); });
  };

  function init() { document.querySelectorAll('.rbcc[data-rbcc]').forEach(function (el) { if (!el._rbcc) el._rbcc = new App(el); }); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
