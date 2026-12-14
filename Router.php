<?php

/**
 * Classe Router
 *
 * Gestiona el registre i el despatx de rutes HTTP (GET i POST), calcula
 * automàticament el basePath de l'aplicació i dona suport a paràmetres dinàmics
 * comprovant sempre primer les rutes fixes.
 */
class Router
{
    // Rutes fixes registrades per mètode HTTP: [METODE => [ruta => callback]]
    private array $rutesFixes = [
        'GET'  => [],
        'POST' => [],
    ];

    // Rutes dinàmiques registrades per mètode HTTP: [METODE => [ ['patro' => ..., 'regex' => ..., 'nomsParams' => ..., 'callback' => ...] ]]
    private array $rutesDinamiques = [
        'GET'  => [],
        'POST' => [],
    ];

    // Callback encarregat de renderitzar la pàgina d'error 404
    private $callback404 = null;

    // Ruta base detectada automàticament (per exemple "/gestor-tasques" o "")
    private string $basePath = '';

    /**
     * Constructor del Router.
     * Calcula automàticament el basePath a partir de $_SERVER['SCRIPT_NAME'].
     */
    public function __construct()
    {
        $this->basePath = $this->calcularBasePath();
    }

    /**
     * Calcula el basePath on està allotjada l'aplicació perquè funcioni
     * a qualsevol subcarpeta de localhost sense modificar codi.
     *
     * @return string
     */
    public function calcularBasePath(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $directori = str_replace('\\', '/', dirname($scriptName));

        // Si l'aplicació està a l'arrel del servidor ("/" o "."), no hi ha prefix base
        if ($directori === '/' || $directori === '.' || $directori === '\\') {
            return '';
        }

        return rtrim($directori, '/');
    }

    /**
     * Retorna el basePath calculat (útil per construir enllaços i rutes d'actius).
     *
     * @return string
     */
    public function getBasePath(): string
    {
        return $this->basePath;
    }

    /**
     * Registra una ruta per al mètode GET.
     *
     * @param string $ruta
     * @param callable $callback
     */
    public function get(string $ruta, callable $callback): void
    {
        $this->registrarRuta('GET', $ruta, $callback);
    }

    /**
     * Registra una ruta per al mètode POST.
     *
     * @param string $ruta
     * @param callable $callback
     */
    public function post(string $ruta, callable $callback): void
    {
        $this->registrarRuta('POST', $ruta, $callback);
    }

    /**
     * Defineix la funció que es cridarà quan no es trobi cap ruta o calgui mostrar un 404.
     *
     * @param callable $callback
     */
    public function setNotFound(callable $callback): void
    {
        $this->callback404 = $callback;
    }

    /**
     * Classifica i guarda una ruta com a fixa o dinàmica segons si conté "{parametre}".
     *
     * @param string $metode
     * @param string $ruta
     * @param callable $callback
     */
    private function registrarRuta(string $metode, string $ruta, callable $callback): void
    {
        $metodeNet = strtoupper($metode);
        $rutaNormalitzada = $this->normalitzarRuta($ruta);

        // Si no conté claus "{...}", és una ruta fixa i es comprovarà abans que les dinàmiques
        if (strpos($rutaNormalitzada, '{') === false) {
            $this->rutesFixes[$metodeNet][$rutaNormalitzada] = $callback;
            return;
        }

        $nomsParams = [];

        // Substitueix cada segment {nom} per un grup de captura segur
        $regexPart = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($coincidencia) use (&$nomsParams) {
            $nomsParams[] = $coincidencia[1];
            return '([^/]+)';
        }, $rutaNormalitzada);

        $regexCompleta = '#^' . $regexPart . '$#';

        $this->rutesDinamiques[$metodeNet][] = [
            'patro'      => $rutaNormalitzada,
            'regex'      => $regexCompleta,
            'nomsParams' => $nomsParams,
            'callback'   => $callback,
        ];
    }

    /**
     * Normalitza una ruta perquè sempre comenci per "/" i no tingui barra final (excepte "/").
     *
     * @param string $ruta
     * @return string
     */
    private function normalitzarRuta(string $ruta): string
    {
        $rutaNeta = '/' . ltrim(trim($ruta), '/');
        if ($rutaNeta !== '/') {
            $rutaNeta = rtrim($rutaNeta, '/');
        }
        return $rutaNeta;
    }

    /**
     * Extreu la ruta relativa a l'aplicació a partir de REQUEST_URI i el basePath.
     *
     * @return string
     */
    private function obtenirRutaActual(): string
    {
        $uriCompleta = $_SERVER['REQUEST_URI'] ?? '/';
        $camí = parse_url($uriCompleta, PHP_URL_PATH) ?? '/';
        $camí = rawurldecode($camí);

        // Elimina el prefix basePath si la petició comença per ell
        if ($this->basePath !== '' && strpos($camí, $this->basePath) === 0) {
            $camí = substr($camí, strlen($this->basePath));
            if ($camí === false || $camí === '') {
                $camí = '/';
            }
        }

        return $this->normalitzarRuta($camí);
    }

    /**
     * Executa el callback associat a la ruta coincident o mostra la pàgina 404.
     */
    public function resoldre(): void
    {
        $metode = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $rutaActual = $this->obtenirRutaActual();

        // 1. Primer es comproven sempre les rutes fixes (ex: /tasques/create abans de /tasques/{id})
        if (isset($this->rutesFixes[$metode][$rutaActual])) {
            $callbackFix = $this->rutesFixes[$metode][$rutaActual];
            call_user_func($callbackFix);
            return;
        }

        // 2. Després es comproven les rutes dinàmiques amb paràmetres
        foreach ($this->rutesDinamiques[$metode] ?? [] as $rutaDinamica) {
            if (preg_match($rutaDinamica['regex'], $rutaActual, $coincidencies)) {
                array_shift($coincidencies); // Elimina la coincidència completa

                $valorsParams = [];
                foreach ($rutaDinamica['nomsParams'] as $index => $nomParam) {
                    $valorsParams[$nomParam] = $coincidencies[$index] ?? null;
                }

                call_user_func_array($rutaDinamica['callback'], array_values($valorsParams));
                return;
            }
        }

        // 3. Si cap ruta no coincideix, es mostra la pàgina 404
        $this->mostrar404();
    }

    /**
     * Invoca el controlador o callback configurat per a la resposta HTTP 404.
     */
    public function mostrar404(): void
    {
        http_response_code(404);

        if (is_callable($this->callback404)) {
            call_user_func($this->callback404);
            return;
        }

        echo '<h1>404 - Pàgina no trobada</h1>';
    }
}
