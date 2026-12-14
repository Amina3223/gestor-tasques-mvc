<?php

/**
 * Classe Database
 *
 * Implementa el patró Singleton per gestionar una única instància de connexió PDO
 * a la base de dades MySQL de l'aplicació.
 */
class Database
{
    // Instància única de la classe Database (patró Singleton)
    private static ?Database $instancia = null;

    // Objecte de connexió PDO
    private PDO $connexio;

    // Configuració de connexió a la base de dades
    private string $host = 'localhost';
    private string $nomBaseDades = 'mini_mvc';
    private string $usuari = 'usuari_mvc';
    private string $contrasenya = 'clau_mvc_2026';
    private string $charset = 'utf8mb4';

    /**
     * Constructor privat per impedir la creació directa d'objectes amb "new Database()".
     * Estableix la connexió PDO i gestiona els possibles errors amb try/catch.
     */
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->nomBaseDades};charset={$this->charset}";

        // Opcions recomanades per a PDO amb sentències preparades segures
        $opcions = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connexio = new PDO($dsn, $this->usuari, $this->contrasenya, $opcions);
        } catch (PDOException $e) {
            // Atura l'execució i mostra un missatge d'error controlat si falla la connexió
            die('Error de connexió a la base de dades: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
    }

    /**
     * Evita la clonació de la instància Singleton.
     */
    private function __clone()
    {
    }

    /**
     * Evita la deserialització de la instància Singleton.
     *
     * @throws Exception
     */
    public function __wakeup()
    {
        throw new Exception('No es pot deserialitzar una instància Singleton de Database.');
    }

    /**
     * Retorna la instància única de Database, creant-la si encara no existeix.
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    /**
     * Retorna l'objecte PDO actiu per executar consultes preparades.
     *
     * @return PDO
     */
    public function getConnexio(): PDO
    {
        return $this->connexio;
    }
}
