// UC06 étape « Places » : limite de sièges, tarif réduit (− / +) et total mis à jour à chaque choix.
// Le serveur refait tous les contrôles (PlacesRequest, Reservation_DAO) : ce script n'est qu'un confort.
(() => {
  const form = document.querySelector('[data-reservation]');
  if (!form) return;

  const max = Number(form.dataset.max);                 // CFA-RES-004
  const prixPlein = Number(form.dataset.prixPlein);      // en centimes
  const prixReduit = Number(form.dataset.prixReduit);
  const plan = form.querySelector('[data-plan]');
  const message = form.querySelector('[data-message-plan]');
  const champReduit = form.querySelector('input[name="reduit"]');
  const continuer = form.querySelector('#continuer');
  const champ = (nom) => form.querySelector(`[data-champ="${nom}"]`);
  const euros = (centimes) => (centimes / 100).toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' });
  const choisis = () => [...plan.querySelectorAll('.siege:checked')];

  let reduit = Number(champReduit.value) || 0;

  function majAffichage() {
    const sieges = choisis();
    reduit = Math.min(reduit, sieges.length);
    const plein = sieges.length - reduit;

    champReduit.value = reduit;
    champ('sieges').textContent = sieges.length ? sieges.map((s) => s.dataset.libelle).join(', ') : 'Aucun siège choisi';
    champ('quantitePlein').textContent = plein;
    champ('quantiteReduit').textContent = reduit;
    champ('total').textContent = euros(plein * prixPlein + reduit * prixReduit);   // CFA-RES-005
    continuer.disabled = sieges.length === 0;

    // aria-disabled plutôt que disabled : le focus clavier reste sur le bouton à la limite
    form.querySelector('[data-pas="-1"]').setAttribute('aria-disabled', String(reduit <= 0));
    form.querySelector('[data-pas="1"]').setAttribute('aria-disabled', String(reduit >= sieges.length));
  }

  plan.addEventListener('change', (e) => {
    if (!e.target.matches('.siege')) return;
    if (e.target.checked && choisis().length > max) {
      e.target.checked = false;
      message.textContent = `${max} places maximum par réservation.`;
    } else {
      message.textContent = '';
    }
    majAffichage();
  });

  form.querySelectorAll('[data-pas]').forEach((bouton) => {
    bouton.addEventListener('click', () => {
      if (bouton.getAttribute('aria-disabled') === 'true') return;
      reduit += Number(bouton.dataset.pas);
      majAffichage();
    });
  });

  majAffichage();
})();
