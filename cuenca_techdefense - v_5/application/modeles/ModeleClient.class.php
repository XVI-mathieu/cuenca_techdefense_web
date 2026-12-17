<?php
/** Clients (hérite de ModelePDO : getLesTuples, getById, getNb, supprimer). */
class ModeleClient extends ModelePDO
{
    const TABLE = 'client';
    const ORDRE = 'nom, prenom';

    /**
     * @param array $c Champs : nom, prenom, rue, codePostal, ville, tel, email
     * @return string Identifiant du client créé
     */
    public static function ajouter($c)
    {
        return self::executerAction(
            'INSERT INTO client(nom, prenom, rue, codePostal, ville, tel, email)
             VALUES(:nom, :prenom, :rue, :codePostal, :ville, :tel, :email)', $c);
    }

    /** @param array $c Champs : nom, prenom, rue, codePostal, ville, tel, email, id */
    public static function modifier($c)
    {
        self::executerAction(
            'UPDATE client SET nom = :nom, prenom = :prenom, rue = :rue, codePostal = :codePostal,
             ville = :ville, tel = :tel, email = :email WHERE id = :id', $c);
    }

    /**
     * Surcharge de supprimer() : le client part avec ses commandes (et leurs lignes) et son compte de connexion,
     * dans une seule transaction.
     */
    public static function supprimer($id)
    {
        self::commencerTransaction();
        try {
            foreach (self::getTuples('SELECT id FROM commande WHERE idClient = :id', ['id' => (int)$id]) as $commande) {
                ModeleCommande::supprimer($commande->id);
            }
            self::avecRepli(
                function () use ($id) {
                    self::executerAction("DELETE FROM utilisateur WHERE idClient = :id AND typeCompte = 'client'", ['id' => (int)$id]);
                },
                function () { /* ancienne table utilisateur sans lien avec les clients : rien à supprimer */ });
            parent::supprimer($id);
            self::validerTransaction();
        } catch (Exception $e) {
            self::annulerTransaction();
            throw $e;
        }
    }

    /** @return array Clients dont le nom, le prénom, la ville, l'e-mail ou le téléphone contient $terme */
    public static function rechercher($terme)
    {
        $motif = '%' . $terme . '%';
        return self::getTuples(
            'SELECT * FROM client
             WHERE nom LIKE :t1 OR prenom LIKE :t2 OR ville LIKE :t3 OR email LIKE :t4 OR tel LIKE :t5
             ORDER BY nom, prenom LIMIT 100',
            ['t1' => $motif, 't2' => $motif, 't3' => $motif, 't4' => $motif, 't5' => $motif]);
    }

    /**
     * Sert à l'Ajax « cet e-mail est-il déjà utilisé ? ».
     * @param int $sauf Identifiant du client à ignorer (le client connecté peut garder son propre e-mail)
     */
    public static function emailExiste($email, $sauf = 0)
    {
        return self::getUnTuple('SELECT id FROM client WHERE email = :email AND id <> :sauf',
            ['email' => $email, 'sauf' => $sauf]) !== false;
    }
}
?>
