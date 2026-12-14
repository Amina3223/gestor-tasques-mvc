<?php

/**
 * Classe Validator
 *
 * Centralitza la validació de dades d'entrada (tant de formularis com de paràmetres
 * de ruta) i la conservació temporal dels valors introduïts quan hi ha errors.
 */
class Validator
{
    // Clau a $_SESSION per guardar temporalment els valors previs del formulari
    private const CLAU_DADES_PREVIES = 'dades_anteriors_formulari';

    // Longitud màxima permesa per al nom d'una tasca segons la base de dades
    public const LONGITUD_MAXIMA_NOM = 255;

    // Llista d'errors de validació acumulats en una comprovació
    private array $errors = [];

    /**
     * Valida el camp "nom" d'una tasca.
     * Ha de ser obligatori un cop aplicat trim() i no superar els 255 caràcters.
     *
     * @param mixed $nom Valor rebut del formulari
     * @return string|null Retorna el nom netejat si és vàlid, o null si no ho és
     */
    public function validarNomTasca($nom): ?string
    {
        // Converteix a cadena de text i elimina espais en blanc als extrems
        $nomNet = trim((string) ($nom ?? ''));

        if ($nomNet === '') {
            $this->errors['nom'] = 'El nom de la tasca és obligatori.';
            return null;
        }

        // Utilitza mb_strlen per comptar correctament caràcters accentuats en UTF-8
        $longitud = function_exists('mb_strlen') ? mb_strlen($nomNet, 'UTF-8') : strlen($nomNet);

        if ($longitud > self::LONGITUD_MAXIMA_NOM) {
            $this->errors['nom'] = 'El nom de la tasca no pot superar els ' . self::LONGITUD_MAXIMA_NOM . ' caràcters.';
            return null;
        }

        return $nomNet;
    }

    /**
     * Comprova si un identificador de ruta és un enter positiu vàlid (> 0).
     *
     * @param mixed $id Valor rebut des de la URL dinàmica
     * @return int|null Retorna l'enter positiu si és vàlid, o null altrament
     */
    public static function validarIdPositiu($id): ?int
    {
        if ($id === null || $id === '') {
            return null;
        }

        // Només accepta dígits per evitar cadenes com "12abc" o "-5" o "0"
        if (is_string($id) && !preg_match('/^[1-9][0-9]*$/', $id)) {
            return null;
        }

        $enter = filter_var($id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if ($enter === false || $enter <= 0) {
            return null;
        }

        return (int) $enter;
    }

    /**
     * Indica si s'ha produït algun error durant la validació.
     *
     * @return bool
     */
    public function teErrors(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Retorna tots els missatges d'error acumulats.
     *
     * @return array<string, string>
     */
    public function obtenirErrors(): array
    {
        return $this->errors;
    }

    /**
     * Retorna el primer missatge d'error disponible, si n'hi ha.
     *
     * @return string|null
     */
    public function primerError(): ?string
    {
        if (empty($this->errors)) {
            return null;
        }

        $primeraClau = array_key_first($this->errors);
        return $this->errors[$primeraClau] ?? null;
    }

    /**
     * Guarda a la sessió les dades del formulari perquè es puguin repoblar si falla la validació.
     *
     * @param array<string, mixed> $dades
     */
    public static function guardarDadesAnteriors(array $dades): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION[self::CLAU_DADES_PREVIES] = $dades;
    }

    /**
     * Recupera i esborra de la sessió les dades prèvies del formulari.
     *
     * @return array<string, mixed>
     */
    public static function obtenirINetejarDadesAnteriors(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $dades = $_SESSION[self::CLAU_DADES_PREVIES] ?? [];
        unset($_SESSION[self::CLAU_DADES_PREVIES]);

        return is_array($dades) ? $dades : [];
    }
}
