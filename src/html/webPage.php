<?php


namespace html;

class WebPage
{
    private string $head = '';
    private string $title = '';
    private string $body = '';

    public function __construct(string $title = '')
    {
        $this->title = $title;
    }

    public function getHead(): string
    {
        return $this->head;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function appendToHead(string $content): void
    {
        $this->head .= $content;
    }

    public function appendCss(string $css): void
    {
        $this->appendToHead("<style>\n$css\n</style>\n");
    }

    public function appendCssUrl(string $url): void
    {
        $this->appendToHead("<link rel=\"stylesheet\" href=\"$url\">\n");
    }

    public function appendJs(string $js): void
    {
        $this->appendToHead("<script>\n$js\n</script>\n");
    }

    public function appendJsUrl(string $url): void
    {
        $this->appendToHead("<script src=\"$url\"></script>\n");
    }

    public function appendContent(string $content): void
    {
        $this->body .= $content;
    }

    public function toHTML(): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{$this->title}</title>
  {$this->head}
</head>
<body>
  {$this->body}
</body>
</html>
HTML;
    }

    public function escapeString(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public static function getLastModification(): string
    {
        return date("F d Y H:i:s.", getlastmod());
    }
}
