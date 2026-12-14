<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * Classe Tasca (Model)
 *
 * Gestiona l'accés a les dades de la taula "tasques" mitjançant PDO,
 * sentències preparades i la instància Singleton de Database.
 */
class Tasca
{
    // Connexió PDO compartida obtinguda mitjançant el Singleton Database
    private PDO $db;

    /**
     * Constructor del model Tasca.
     * Obté la connexió única a la base de dades.
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnexio();
    }

    /**
     * Recupera totes les tasques ordenades per id descendent (les més recents primer).
     *
     * @return array<int, array{id: int, nom: string}>
     */
    public function getAll(): array
    {
        try {
            $sql = 'SELECT id, nom FROM tasques ORDER BY id DESC';
            $sentencia = $this->db->prepare($sql);
            $sentencia->execute();

            $resultats = $sentencia->fetchAll(PDO::FETCH_ASSOC);

            return is_array($resultats) ? $resultats : [];
        } catch (PDOException $e) {
            error_log('Error a Tasca::getAll(): ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Cerca una tasca pel seu identificador únic.
     *
     * @param int $id Identificador de la tasca
     * @return array{id: int, nom: string}|null Retorna la tasca o null si no existeix
     */
    public function find(int $id): ?array
    {
        try {
            $sql = 'SELECT id, nom FROM tasques WHERE id = :id LIMIT 1';
            $sentencia = $this->db->prepare($sql);
            $sentencia->bindValue(':id', $id, PDO::PARAM_INT);
            $sentencia->execute();

            $tasca = $sentencia->fetch(PDO::FETCH_ASSOC);

            return $tasca !== false ? $tasca : null;
        } catch (PDOException $e) {
            error_log('Error a Tasca::find(): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Crea una nova tasca a la base de dades i retorna el seu nou ID.
     *
     * @param string $nom Nom de la nova tasca
     * @return int|null Retorna l'ID inserit o null si hi ha hagut un error
     */
    public function create(string $nom): ?int
    {
        try {
            $sql = 'INSERT INTO tasques (nom) VALUES (:nom)';
            $sentencia = $this->db->prepare($sql);
            $sentencia->bindValue(':nom', $nom, PDO::PARAM_STR);
            $sentencia->execute();

            $nouId = (int) $this->db->lastInsertId();
            return $nouId > 0 ? $nouId : null;
        } catch (PDOException $e) {
            error_log('Error a Tasca::create(): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Actualitza el nom d'una tasca existent a partir del seu ID.
     *
     * @param int $id Identificador de la tasca a actualitzar
     * @param string $nom Nou nom de la tasca
     * @return bool Cert si l'actualització s'ha completat correctament
     */
    public function update(int $id, string $nom): bool
    {
        try {
            $sql = 'UPDATE tasques SET nom = :nom WHERE id = :id';
            $sentencia = $this->db->prepare($sql);
            $sentencia->bindValue(':nom', $nom, PDO::PARAM_STR);
            $sentencia->bindValue(':id', $id, PDO::PARAM_INT);

            return $sentencia->execute();
        } catch (PDOException $e) {
            error_log('Error a Tasca::update(): ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina una tasca de la base de dades a partir del seu ID.
     *
     * @param int $id Identificador de la tasca a eliminar
     * @return bool Cert si s'ha eliminat algun registre correctament
     */
    public function delete(int $id): bool
    {
        try {
            $sql = 'DELETE FROM tasques WHERE id = :id';
            $sentencia = $this->db->prepare($sql);
            $sentencia->bindValue(':id', $id, PDO::PARAM_INT);
            $sentencia->execute();

            return $sentencia->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('Error a Tasca::delete(): ' . $e->getMessage());
            return false;
        }
    }
}
