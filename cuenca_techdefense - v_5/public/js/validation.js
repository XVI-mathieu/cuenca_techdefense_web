/**
 * Contrôles de saisie côté navigateur (JavaScript).
 * Un formulaire de classe « controle » est vérifié avant l'envoi ; chaque champ à contrôler porte
 * data-controle="texte|email|tel|cp|login|mdp|confirmation" (et data-optionnel s'il peut rester vide).
 * Un champ « confirmation » porte aussi data-identique="id du champ à répéter" (confirmation du mot de passe).
 * Ces contrôles améliorent le confort mais ne remplacent pas ceux du serveur (PHP).
 */

// Expression régulière et message d'erreur de chaque type de champ
var REGLES = {
    texte: { regex: /\S/,                                    message: 'Ce champ est obligatoire.' },
    email: { regex: /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i,         message: 'Adresse e-mail invalide (ex : nom@site.fr).' },
    tel:   { regex: /^(\+33|0)[1-9]([ .-]?\d{2}){4}$/,       message: 'Téléphone invalide (ex : 06 12 34 56 78).' },
    cp:    { regex: /^\d{5}$/,                                message: 'Le code postal comporte 5 chiffres.' },
    login: { regex: /^[A-Za-z0-9._-]{3,30}$/,                 message: 'Login : 3 à 30 caractères (lettres, chiffres, . - _).' },
    mdp:   { regex: /^.{6,}$/,                                message: 'Le mot de passe comporte au moins 6 caractères.' }
};

/** Vrai si la valeur du champ respecte sa règle (la confirmation doit être identique au champ désigné). */
function champValide(champ, valeur) {
    if (champ.dataset.controle === 'confirmation') {
        var original = document.getElementById(champ.dataset.identique);
        return original !== null && valeur !== '' && valeur === original.value;
    }
    return REGLES[champ.dataset.controle].regex.test(valeur);
}

/** Message affiché quand le champ est faux. */
function messageChamp(champ) {
    return champ.dataset.controle === 'confirmation'
        ? 'Les deux mots de passe ne sont pas identiques.'
        : REGLES[champ.dataset.controle].message;
}

/** Affiche (ou efface) le message d'erreur sous le champ. Retourne true si le champ est valide. */
function controlerChamp(champ) {
    var valeur = champ.value.trim();
    if (champ.type === 'password') { valeur = champ.value; }   // les espaces d'un mot de passe comptent
    var valide = (valeur === '' && champ.hasAttribute('data-optionnel')) || champValide(champ, valeur);

    var erreur = champ.nextElementSibling;
    if (!erreur || !erreur.classList.contains('erreur-champ')) {
        erreur = document.createElement('span');
        erreur.className = 'erreur-champ';
        champ.insertAdjacentElement('afterend', erreur);
    }
    erreur.textContent = valide ? '' : messageChamp(champ);
    champ.classList.toggle('champ-invalide', !valide);
    return valide;
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form.controle').forEach(function (formulaire) {
        var champs = formulaire.querySelectorAll('[data-controle]');

        // Contrôle dès que l'utilisateur quitte un champ
        champs.forEach(function (champ) {
            champ.addEventListener('blur', function () { controlerChamp(champ); });
        });

        // Contrôle de tous les champs à l'envoi : un seul champ faux bloque le formulaire
        formulaire.addEventListener('submit', function (evenement) {
            var toutValide = true;
            champs.forEach(function (champ) {
                // Un client existant choisi dans la liste rend les champs « nouveau client » inutiles
                var liste = formulaire.querySelector('#id_client');
                if (liste && liste.value !== '') { return; }
                toutValide = controlerChamp(champ) && toutValide;
            });
            if (!toutValide) { evenement.preventDefault(); }
        });
    });
});
