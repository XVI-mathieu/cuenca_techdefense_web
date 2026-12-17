/**
 * Ajax (fetch) : échanges avec le serveur sans recharger la page.
 *  1. Autocomplétion de la recherche de produits (liste « suggestions »).
 *  2. Vérification en direct qu'un e-mail n'est pas déjà utilisé par un autre client (formulaire de commande).
 * Les réponses viennent de ControleurAjax (JSON).
 */

/** Interroge ControleurAjax et retourne la réponse JSON décodée. */
function appelerAjax(action, parametres) {
    var url = 'index.php?controleur=Ajax&action=' + action + '&' + new URLSearchParams(parametres);
    return fetch(url).then(function (reponse) { return reponse.json(); });
}

/** Évite d'envoyer une requête à chaque touche : attend 250 ms sans frappe. */
function apresPause(fonction, delai) {
    var minuterie;
    return function () {
        clearTimeout(minuterie);
        minuterie = setTimeout(fonction, delai);
    };
}

document.addEventListener('DOMContentLoaded', function () {

    // region 1. Autocomplétion de la recherche
    var champRecherche = document.getElementById('terme-recherche');
    var suggestions    = document.getElementById('suggestions');
    if (champRecherche) {
        champRecherche.addEventListener('input', apresPause(function () {
            appelerAjax('suggererProduits', { terme: champRecherche.value }).then(function (noms) {
                suggestions.innerHTML = '';
                noms.forEach(function (nom) {
                    var option = document.createElement('option');
                    option.value = nom;
                    suggestions.appendChild(option);
                });
            });
        }, 250));
    }
    // endregion

    // region 2. Existence de l'e-mail (formulaire de commande)
    var champEmail = document.getElementById('etat-email');
    var email      = document.getElementById('email');
    if (champEmail && email) {
        email.addEventListener('blur', function () {
            if (!/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(email.value)) { champEmail.textContent = ''; return; }
            appelerAjax('verifierEmail', { email: email.value }).then(function (reponse) {
                champEmail.className = 'erreur-champ';
                champEmail.textContent = reponse.existe
                    ? '⚠ Cet e-mail est déjà utilisé par un autre client.'
                    : '';
            });
        });
    }
    // endregion

    // region 3. Disponibilité du login (formulaire d'inscription)
    var etatLogin  = document.getElementById('etat-login');
    var champLogin = document.getElementById('login');
    if (etatLogin && champLogin) {
        champLogin.addEventListener('blur', function () {
            if (!/^[A-Za-z0-9._-]{3,30}$/.test(champLogin.value)) { etatLogin.textContent = ''; return; }
            appelerAjax('verifierLogin', { login: champLogin.value }).then(function (reponse) {
                etatLogin.className = 'etat-champ';   // classe distincte de « erreur-champ » (réservée à validation.js)
                etatLogin.style.color = reponse.existe ? '#c0392b' : '';
                etatLogin.textContent = reponse.existe
                    ? '⚠ Ce login est déjà utilisé.'
                    : '✔ Login disponible.';
            });
        });
    }
    // endregion
});
