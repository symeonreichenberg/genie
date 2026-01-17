<?php

class DokuWikiRenderer
{
    private string $dokuwikiPath;

    public function __construct(string $dokuwikiPath)
    {
        $this->dokuwikiPath = rtrim($dokuwikiPath, '/');
        $this->bootstrap();
    }

    private function bootstrap(): void
    {
        if (!defined('DOKU_INC')) {
            define('DOKU_INC', $this->dokuwikiPath . '/');
            define('DOKU_CONF', DOKU_INC . 'conf/');
            define('DOKU_PLUGIN', DOKU_INC . 'lib/plugins/');
            define('DOKU_LANG', DOKU_INC . 'inc/lang/');
            define('DOKU_TEMPLATE', DOKU_INC . 'lib/tpl/');
        }

        require_once DOKU_INC . 'inc/init.php';

        // toto zajistí, že HTML se nebude escapovat
        global $conf;
        $conf['allowhtml'] = 1;
    }

    public function renderPage(string $pagePath): string
    {
        if (!file_exists($pagePath)) {
            return '<!-- DokuWiki page not found -->';
        }

        $text = file_get_contents($pagePath);

        $instructions = p_get_instructions($text);
        $renderer = new Doku_Renderer_xhtml();

        foreach ($instructions as $instruction) {
            if (!method_exists($renderer, $instruction[0])) {
                continue;
            }

            call_user_func_array(
                [$renderer, $instruction[0]],
                $instruction[1]
            );
        }

        return $renderer->doc;
    }
}
