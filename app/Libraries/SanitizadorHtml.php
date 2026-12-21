<?php

declare(strict_types=1);

namespace App\Libraries;

use DOMDocument;
use DOMElement;
use DOMNode;

class SanitizadorHtml
{

    private const TAGS = [
        'p', 'br', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li', 'a', 'blockquote', 'img', 'figure', 'figcaption',
        'span', 'div', 'hr',
    ];

    private const ATTRS = [
        'a'      => ['href', 'title', 'target', 'rel'],
        'img'    => ['src', 'alt'],
        'iframe' => ['src', 'allow', 'allowfullscreen', 'width', 'height', 'frameborder', 'title'],
    ];

    private const IFRAME_HOSTS = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com'];

    public function limpiar(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);

        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="bt-raiz">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();

        $raiz = $doc->getElementById('bt-raiz');
        if (! $raiz) {
            return '';
        }

        $this->limpiarNodo($raiz);

        $salida = '';
        foreach (iterator_to_array($raiz->childNodes) as $hijo) {
            $salida .= $doc->saveHTML($hijo);
        }

        return trim($salida);
    }

    private function limpiarNodo(DOMNode $nodo): void
    {

        foreach (iterator_to_array($nodo->childNodes) as $hijo) {
            if (! $hijo instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($hijo->nodeName);

            if ($tag === 'iframe') {
                if (! $this->iframeValido($hijo)) {
                    $hijo->parentNode?->removeChild($hijo);
                    continue;
                }
                $this->filtrarAtributos($hijo, self::ATTRS['iframe']);
                continue;
            }

            if (! in_array($tag, self::TAGS, true)) {

                $this->limpiarNodo($hijo);
                while ($hijo->firstChild) {
                    $nodo->insertBefore($hijo->firstChild, $hijo);
                }
                $hijo->parentNode?->removeChild($hijo);
                continue;
            }

            $this->filtrarAtributos($hijo, self::ATTRS[$tag] ?? []);
            $this->limpiarNodo($hijo);
        }
    }

    private function filtrarAtributos(DOMElement $el, array $permitidos): void
    {
        foreach (iterator_to_array($el->attributes ?? []) as $attr) {
            $nombre = strtolower($attr->nodeName);
            $valor  = (string) $attr->nodeValue;

            if (! in_array($nombre, $permitidos, true)) {
                $el->removeAttribute($attr->nodeName);
                continue;
            }

            if (in_array($nombre, ['href', 'src'], true) && preg_match('/^\s*(javascript|vbscript|data):/i', $valor)) {
                $el->removeAttribute($attr->nodeName);
            }
        }

        if (strtolower($el->nodeName) === 'a' && $el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private function iframeValido(DOMElement $el): bool
    {
        $src  = $el->getAttribute('src');
        $host = strtolower((string) parse_url($src, PHP_URL_HOST));

        return $host !== '' && in_array($host, self::IFRAME_HOSTS, true)
            && str_starts_with($src, 'https://');
    }
}
