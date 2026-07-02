<?php
/**
 * Fonctions métier de l'application Bibliothèque.
 * Toutes les requêtes utilisent des requêtes préparées PDO (protection anti-injection SQL).
 */

// -------------------------------------------------------------------------
// LIVRES
// -------------------------------------------------------------------------

function getAllBooks(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM livres ORDER BY titre ASC");
    return $stmt->fetchAll();
}

function searchBooks(PDO $pdo, string $query, string $critere = 'all'): array
{
    $query = trim($query);
    if ($query === '') {
        return getAllBooks($pdo);
    }

    $like = '%' . $query . '%';

    if ($critere === 'titre') {
        $sql = "SELECT * FROM livres WHERE titre LIKE :q ORDER BY titre ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['q' => $like]);
    } elseif ($critere === 'auteur') {
        $sql = "SELECT * FROM livres WHERE auteur LIKE :q ORDER BY titre ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['q' => $like]);
    } else {
        $sql = "SELECT * FROM livres WHERE titre LIKE :q OR auteur LIKE :q ORDER BY titre ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['q' => $like]);
    }

    return $stmt->fetchAll();
}

function getBookById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function addBook(PDO $pdo, string $titre, string $auteur, string $description, string $maisonEdition, int $nombreExemplaire): void
{
    if ($nombreExemplaire < 0) {
        throw new InvalidArgumentException("Le nombre d'exemplaires ne peut pas être négatif.");
    }

    $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
            VALUES (:titre, :auteur, :description, :maison_edition, :nombre_exemplaire)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'titre'             => $titre,
        'auteur'            => $auteur,
        'description'       => $description,
        'maison_edition'    => $maisonEdition,
        'nombre_exemplaire' => $nombreExemplaire,
    ]);
}

function updateBook(PDO $pdo, int $id, string $titre, string $auteur, string $description, string $maisonEdition, int $nombreExemplaire): void
{
    if ($nombreExemplaire < 0) {
        throw new InvalidArgumentException("Le nombre d'exemplaires ne peut pas être négatif.");
    }

    $sql = "UPDATE livres
            SET titre = :titre, auteur = :auteur, description = :description,
                maison_edition = :maison_edition, nombre_exemplaire = :nombre_exemplaire
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id'                => $id,
        'titre'             => $titre,
        'auteur'            => $auteur,
        'description'       => $description,
        'maison_edition'    => $maisonEdition,
        'nombre_exemplaire' => $nombreExemplaire,
    ]);
}

function deleteBook(PDO $pdo, int $id): void
{
    // ON DELETE CASCADE côté SQL supprime automatiquement les emprunts liés
    $stmt = $pdo->prepare("DELETE FROM livres WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

// -------------------------------------------------------------------------
// LECTEURS
// -------------------------------------------------------------------------

function getAllReaders(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM lecteurs ORDER BY nom ASC");
    return $stmt->fetchAll();
}

function getReaderById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM lecteurs WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function addReader(PDO $pdo, string $nom, string $prenom, string $email): void
{
    $sql = "INSERT INTO lecteurs (nom, prenom, email) VALUES (:nom, :prenom, :email)";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'email' => $email]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            throw new Exception("Cette adresse e-mail est déjà utilisée par un autre lecteur.");
        }
        throw $e;
    }
}

function deleteReader(PDO $pdo, int $id): void
{
    // ON DELETE CASCADE côté SQL supprime automatiquement les emprunts liés
    $stmt = $pdo->prepare("DELETE FROM lecteurs WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

// -------------------------------------------------------------------------
// LISTE DE LECTURE (EMPRUNTS)
// -------------------------------------------------------------------------

function getWishlist(PDO $pdo): array
{
    $sql = "SELECT ll.id_livre, ll.id_lecteur, ll.date_emprunt, ll.date_retour,
                   l.titre, l.auteur,
                   r.nom, r.prenom, r.email
            FROM liste_lecture ll
            JOIN livres l ON ll.id_livre = l.id
            JOIN lecteurs r ON ll.id_lecteur = r.id
            ORDER BY ll.date_retour ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Ajoute un emprunt : vérifie le stock, insère la ligne, décrémente le stock.
 * Le tout dans une transaction pour garantir la cohérence.
 */
function addToWishlist(PDO $pdo, int $idLivre, int $idLecteur, string $dateEmprunt, string $dateRetour): void
{
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT titre, nombre_exemplaire FROM livres WHERE id = :id FOR UPDATE");
        $stmt->execute(['id' => $idLivre]);
        $livre = $stmt->fetch();

        if (!$livre) {
            throw new Exception("Ce livre n'existe pas.");
        }
        if ((int)$livre['nombre_exemplaire'] <= 0) {
            throw new Exception("Le livre \"{$livre['titre']}\" n'est plus disponible en stock.");
        }

        $stmt = $pdo->prepare("INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour)
                                VALUES (:id_livre, :id_lecteur, :date_emprunt, :date_retour)");
        $stmt->execute([
            'id_livre'     => $idLivre,
            'id_lecteur'   => $idLecteur,
            'date_emprunt' => $dateEmprunt,
            'date_retour'  => $dateRetour,
        ]);

        $stmt = $pdo->prepare("UPDATE livres SET nombre_exemplaire = nombre_exemplaire - 1 WHERE id = :id");
        $stmt->execute(['id' => $idLivre]);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() === '23000') {
            throw new Exception("Ce lecteur a déjà emprunté ce livre.");
        }
        throw $e;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Retire un livre de la liste de lecture (retour) et réincrémente le stock.
 */
function removeFromWishlist(PDO $pdo, int $idLivre, int $idLecteur): void
{
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("DELETE FROM liste_lecture WHERE id_livre = :id_livre AND id_lecteur = :id_lecteur");
        $stmt->execute(['id_livre' => $idLivre, 'id_lecteur' => $idLecteur]);

        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("UPDATE livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = :id");
            $stmt->execute(['id' => $idLivre]);
        }

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// -------------------------------------------------------------------------
// UTILITAIRES
// -------------------------------------------------------------------------

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
