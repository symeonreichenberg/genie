<?php

require_once __DIR__ . '/../vendor/parsedown/Parsedown.php';

class MarkdownRenderer
{
    private Parsedown $parser;
    private string $contentDir;

    public function __construct(string $contentDir)
    {
        $this->parser = new Parsedown();
        $this->parser->setSafeMode(true);
        $this->contentDir = rtrim($contentDir, '/');
    }

    public function render(string $file): string
    {
        $path = $this->contentDir . '/' . $file;

        if (!file_exists($path)) {
            return "<!-- Content file not found: {$file} -->";
        }

        $markdown = file_get_contents($path);

        return $this->parser->text($markdown);
    }
}
