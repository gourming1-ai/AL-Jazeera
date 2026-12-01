// Catalogue (maquette) : filtres, recherche, tri et pagination côté navigateur.
// À l'intégration, ces traitements pourront passer en PHP (mêmes noms de champs).
(() => {
  const PAR_PAGE = 12;
  const GROUPES = ['famille', 'marque', 'eau', 'fragrance', 'contenance'];

  const $ = (id) => document.getElementById(id);
  const form = $('filtres');
  if (!form) return; // ce script ne concerne que la page des parfums
  const liste = $('liste');
  const recherche = $('q');
  const tri = $('tri');
  const panneau = $('panneau');

  // "Cèdre" et "cedre" doivent correspondre
  const normaliser = (t) => t.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();

  const produits = [...liste.children].map((el) => ({
    el,
    nom: el.querySelector('.produit__nom').textContent,
    prix: Number(el.dataset.prix),
    valeurs: Object.fromEntries(GROUPES.map((g) => [g, el.dataset[g].split(' ')])),
  }));

  const cases = [...form.querySelectorAll('input[type="checkbox"]')];
  const groupeDe = (c) => c.name.replace('[]', '');
  let page = 1;

  const selection = () => Object.fromEntries(
    GROUPES.map((g) => [g, cases.filter((c) => c.checked && groupeDe(c) === g).map((c) => c.value)])
  );

  // Dans un groupe : "ou". Entre les groupes : "et".
  const correspond = (p, choix, texte, ignorer) =>
    normaliser(p.nom).includes(texte) &&
    GROUPES.every((g) => g === ignorer || !choix[g].length || choix[g].some((v) => p.valeurs[g].includes(v)));

  function afficher() {
    const choix = selection();
    const texte = normaliser(recherche.value);

    const trouves = produits.filter((p) => correspond(p, choix, texte));
    trouves.sort((a, b) =>
      tri.value === 'prix-asc' ? a.prix - b.prix :
      tri.value === 'prix-desc' ? b.prix - a.prix :
      a.nom.localeCompare(b.nom, 'fr'));

    const nbPages = Math.max(1, Math.ceil(trouves.length / PAR_PAGE));
    page = Math.min(page, nbPages);
    const visibles = new Set(trouves.slice((page - 1) * PAR_PAGE, page * PAR_PAGE));

    produits.forEach((p) => { p.el.hidden = !visibles.has(p); });
    trouves.forEach((p) => liste.appendChild(p.el));

    const libelle = trouves.length > 1 ? `${trouves.length} parfums` : `${trouves.length} parfum`;
    $('compte').textContent = libelle;
    $('voir').textContent = trouves.length ? `Voir ${libelle}` : 'Aucun résultat';
    $('vide').hidden = trouves.length > 0;

    // Nombre de résultats que donnerait chaque option
    cases.forEach((c) => {
      const g = groupeDe(c);
      const n = produits.filter((p) => correspond(p, choix, texte, g) && p.valeurs[g].includes(c.value)).length;
      const label = c.closest('label');
      label.querySelector('small').textContent = n;
      label.classList.toggle('sans-resultat', n === 0 && !c.checked);
    });

    dessinerPuces();
    dessinerPages(nbPages);
    memoriser(choix);
  }

  function bouton(texte, classe, action) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = classe;
    b.textContent = texte;
    b.addEventListener('click', action);
    return b;
  }

  function dessinerPuces() {
    const zone = $('actifs');
    zone.textContent = '';
    const coches = cases.filter((c) => c.checked);
    $('nb-filtres').textContent = coches.length ? `(${coches.length})` : '';
    coches.forEach((c) => {
      const nom = c.nextElementSibling.textContent;
      const puce = bouton(`${nom}  ×`, 'puce', () => { c.checked = false; relancer(); });
      puce.setAttribute('aria-label', `Retirer le filtre ${nom}`);
      zone.appendChild(puce);
    });
    if (coches.length) zone.appendChild(bouton('Tout effacer', 'effacer', effacer));
  }

  function dessinerPages(nb) {
    const nav = $('pages');
    nav.textContent = '';
    if (nb < 2) return;
    const aller = (n) => () => { page = n; afficher(); $('resultats').scrollIntoView(); };
    const precedent = bouton('Précédent', '', aller(page - 1));
    precedent.disabled = page === 1;
    nav.appendChild(precedent);
    for (let i = 1; i <= nb; i++) {
      const b = bouton(String(i), '', aller(i));
      if (i === page) b.setAttribute('aria-current', 'page');
      nav.appendChild(b);
    }
    const suivant = bouton('Suivant', '', aller(page + 1));
    suivant.disabled = page === nb;
    nav.appendChild(suivant);
  }

  // Garde les filtres dans l'adresse : la page peut être partagée ou rechargée
  function memoriser(choix) {
    const params = new URLSearchParams();
    GROUPES.forEach((g) => choix[g].forEach((v) => params.append(g, v)));
    if (recherche.value.trim()) params.set('q', recherche.value.trim());
    if (tri.value !== 'nom') params.set('tri', tri.value);
    const suite = params.toString();
    try {
      history.replaceState(null, '', location.pathname + (suite ? `?${suite}` : '') + location.hash);
    } catch (e) { /* certains navigateurs le refusent sur un fichier local */ }
  }

  function lireAdresse() {
    const params = new URLSearchParams(location.search);
    cases.forEach((c) => {
      const g = groupeDe(c);
      c.checked = [...params.getAll(g), ...params.getAll(`${g}[]`)].includes(c.value);
      if (c.checked) c.closest('details').open = true;
    });
    recherche.value = params.get('q') || '';
    if ([...tri.options].some((o) => o.value === params.get('tri'))) tri.value = params.get('tri');
  }

  function relancer() { page = 1; afficher(); }

  function effacer() {
    cases.forEach((c) => { c.checked = false; });
    recherche.value = '';
    relancer();
  }

  // Panneau de filtres sur mobile
  const ailleurs = () => [document.querySelector('.header'), document.querySelector('.tete'),
    document.querySelector('.barre'), $('resultats'), document.querySelector('.footer')];

  function ouvrir(oui) {
    panneau.classList.toggle('ouvert', oui);
    document.body.classList.toggle('filtres-ouverts', oui);
    $('ouvrir').setAttribute('aria-expanded', String(oui));
    ailleurs().forEach((el) => { el.inert = oui; });
    (oui ? $('fermer') : $('ouvrir')).focus();
  }

  form.addEventListener('change', relancer);
  form.addEventListener('submit', (e) => { e.preventDefault(); relancer(); });
  recherche.addEventListener('input', relancer);
  tri.addEventListener('change', relancer);
  document.querySelector('[data-effacer]').addEventListener('click', effacer);
  $('ouvrir').addEventListener('click', () => ouvrir(true));
  $('fermer').addEventListener('click', () => ouvrir(false));
  $('voir').addEventListener('click', () => ouvrir(false));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && panneau.classList.contains('ouvert')) ouvrir(false);
  });
  matchMedia('(min-width: 861px)').addEventListener('change', (m) => {
    if (m.matches && panneau.classList.contains('ouvert')) ouvrir(false);
  });

  lireAdresse();
  afficher();
  if (location.hash === '#q') recherche.focus();
})();
