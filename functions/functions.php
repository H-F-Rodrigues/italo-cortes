<?php

/**
 * Monta uma página completa: header + view + footer.
 *
 * Argumentos opcionais (além dos dados da view):
 *  - layout    (string) 'site' (padrão) ou 'dashboard'. Define qual pacote de CSS/JS é carregado.
 *  - navbar    (bool)   inclui components/navbar.php (navbar do site público). Padrão: false.
 *  - footer    (bool)   inclui o rodapé do site público. Padrão: false.
 *  - bodyClass (string) classes extras no <body>.
 *  - styles    (array)  CSS extras, relativos a /assets (ex.: 'css/site/extra.css').
 *  - scripts   (array)  JS extras, relativos a /assets.
 */
function makePage(string $page, array $args): void {
    $args += [
        'layout'    => 'site',
        'navbar'    => false,
        'footer'    => false,
        'bodyClass' => '',
        'styles'    => [],
        'scripts'   => [],
        'erros'     => [],
    ];

    extract($args);

    require_once COMPONENTS . 'header.php';

    require_once VIEWS . $page . '.php';

    require_once COMPONENTS . 'footer.php';
}

/**
 * Escapa texto para uso seguro em HTML.
 */
function esc(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/**
 * URL de um arquivo em public/assets, com cache-busting pela data de modificação.
 * Ex.: asset('css/site/site.css') => /assets/css/site/site.css?v=1730000000
 */
function asset(string $caminho): string
{
    $caminho = ltrim(str_replace('\\', '/', $caminho), '/');
    $arquivo = BASE_PATH . DIRECTORY_SEPARATOR . PUB . DIRECTORY_SEPARATOR . 'assets'
        . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $caminho);

    if (!is_file($arquivo)) {
        $arquivo = BASE_PATH . DIRECTORY_SEPARATOR . 'assets'
            . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $caminho);
    }

    return '/assets/' . $caminho . (is_file($arquivo) ? '?v=' . filemtime($arquivo) : '');
}

/**
 * URL pública de um arquivo em public/storage.
 * Ex.: storageUrl('portifolios/1', 'capa.jpg') => /storage/portifolios/1/capa.jpg
 */
function storageUrl(string ...$partes): string
{
    $segmentos = [];

    foreach ($partes as $parte) {
        foreach (explode('/', str_replace('\\', '/', $parte)) as $segmento) {
            if ($segmento !== '') {
                $segmentos[] = rawurlencode($segmento);
            }
        }
    }

    return '/storage/' . implode('/', $segmentos);
}

/**
 * Verifica se um arquivo existe em /assets.
 * Útil para exibir espaços reservados quando uma mídia ainda não foi enviada.
 */
function mediaExists(string $path): bool
{
    $path = ltrim(str_replace('\\', '/', $path), '/');

    return $path !== ''
        && is_file(BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path));
}

/**
 * Ícone SVG inline (traços no estilo Lucide, o mesmo do wireframe).
 *
 * @param string $nome   Nome do ícone.
 * @param int    $tamanho Largura/altura em px.
 * @param array  $attrs  Atributos extras do <svg> (ex.: ['fill' => 'currentColor', 'stroke-width' => 1.5]).
 */
function icon(string $nome, int $tamanho = 16, array $attrs = []): string
{
    static $paths = [
        'arrow-up-right' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
        'arrow-left'     => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
        'arrow-right'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
        'chevron-left'   => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right'  => '<path d="m9 18 6-6-6-6"/>',
        'check'          => '<path d="M20 6 9 17l-5-5"/>',
        'filter'         => '<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>',
        'film'           => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 3v18"/><path d="M3 7.5h4"/><path d="M3 12h18"/><path d="M3 16.5h4"/><path d="M17 3v18"/><path d="M17 7.5h4"/><path d="M17 16.5h4"/>',
        'globe'          => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'lightbulb'      => '<path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/>',
        'lock'           => '<circle cx="12" cy="16" r="1"/><rect x="3" y="10" width="18" height="12" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/>',
        'mail'           => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'map-pin'        => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'menu'           => '<path d="M4 12h16"/><path d="M4 6h16"/><path d="M4 18h16"/>',
        'message-circle' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'palette'        => '<circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>',
        'play'           => '<polygon points="6 3 20 12 6 21 6 3"/>',
        'quote'          => '<path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>',
        'sparkles'       => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/><path d="M4 17v2"/><path d="M5 18H3"/>',
        'target'         => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'x'              => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'zap'            => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
    ];

    $attrs += [
        'fill'            => 'none',
        'stroke'          => 'currentColor',
        'stroke-width'    => 2,
        'stroke-linecap'  => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden'     => 'true',
    ];

    $html = '';
    foreach ($attrs as $chave => $valor) {
        $html .= ' ' . $chave . '="' . esc($valor) . '"';
    }

    return sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24"%2$s>%3$s</svg>',
        $tamanho,
        $html,
        $paths[$nome] ?? ''
    );
}
