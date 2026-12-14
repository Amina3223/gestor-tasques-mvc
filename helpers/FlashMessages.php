<?php

/**
 * Classe FlashMessages
 *
 * Gestiona missatges temporals (flash) guardats a la sessió que es mostren
 * un sol cop a l'usuari i s'esborren automàticament després de llegir-los.
 */
class FlashMessages
{
    // Clau utilitzada dins de $_SESSION per emmagatzemar els missatges
    private const CLAU_SESSIO = 'missatges_flash';

    // Tipus permesos i la seva correspondència amb les classes d'alerta de Bootstrap 5
    private const TIPUS_BOOTSTRAP = [
        'success' => 'alert-success',
        'error'   => 'alert-danger',
        'warning' => 'alert-warning',
        'info'    => 'alert-info',
    ];

    // Icones de Bootstrap Icons associades a cada tipus de missatge
    private const ICONES_BOOTSTRAP = [
        'success' => 'bi-check-circle-fill',
        'error'   => 'bi-exclamation-triangle-fill',
        'warning' => 'bi-exclamation-circle-fill',
        'info'    => 'bi-info-circle-fill',
    ];

    /**
     * Assegura que la sessió PHP estigui iniciada abans d'accedir a $_SESSION.
     */
    private static function assegurarSessio(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION[self::CLAU_SESSIO]) || !is_array($_SESSION[self::CLAU_SESSIO])) {
            $_SESSION[self::CLAU_SESSIO] = [];
        }
    }

    /**
     * Afegeix un nou missatge flash a la sessió.
     *
     * @param string $tipus Tipus de missatge (success, error, warning, info)
     * @param string $missatge Text del missatge a mostrar
     */
    public static function afegir(string $tipus, string $missatge): void
    {
        self::assegurarSessio();

        // Si es passa un tipus no reconegut, es normalitza a 'info'
        $tipusValid = array_key_exists($tipus, self::TIPUS_BOOTSTRAP) ? $tipus : 'info';

        $_SESSION[self::CLAU_SESSIO][] = [
            'tipus'    => $tipusValid,
            'missatge' => $missatge,
        ];
    }

    /**
     * Obté i elimina tots els missatges flash emmagatzemats perquè es mostrin un sol cop.
     *
     * @return array<int, array{tipus: string, missatge: string}>
     */
    public static function obtenirINetejar(): array
    {
        self::assegurarSessio();

        $missatges = $_SESSION[self::CLAU_SESSIO];
        unset($_SESSION[self::CLAU_SESSIO]);

        return $missatges;
    }

    /**
     * Renderitza en HTML totes les alertes de Bootstrap 5 corresponents als missatges flash.
     *
     * @return string
     */
    public static function renderitzar(): string
    {
        $missatges = self::obtenirINetejar();

        if (empty($missatges)) {
            return '';
        }

        $html = '<div class="flash-contenidor mb-4">';

        foreach ($missatges as $element) {
            $tipus = $element['tipus'];
            $classeAlerta = self::TIPUS_BOOTSTRAP[$tipus] ?? 'alert-info';
            $classeIcona = self::ICONES_BOOTSTRAP[$tipus] ?? 'bi-info-circle-fill';
            $textSegur = htmlspecialchars($element['missatge'], ENT_QUOTES, 'UTF-8');

            $html .= '<div class="alert ' . $classeAlerta . ' alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">';
            $html .= '<i class="bi ' . $classeIcona . ' me-2 fs-5"></i>';
            $html .= '<div>' . $textSegur . '</div>';
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>';
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }
}
