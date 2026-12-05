<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

/**
 * Splits a service's rich-text body into the parts the service page lays out separately:
 *
 *  - intro:    everything before the first <h2> (usually one paragraph)
 *  - sections: each <h2> with the content that follows it, until the next <h2>
 *  - notice:   a closing paragraph that starts with bold text ("Get urgent help …"), if any
 *
 * The body is sanitised first, so every returned fragment is safe to print unescaped.
 * When the body has no <h2> at all, everything stays in the intro and the page falls back
 * to a plain article.
 */
final class ServiceBody
{
    /**
     * @return array{intro: string, sections: list<array{title: string, html: string}>, notice: ?string}
     */
    public static function split(?string $html): array
    {
        $clean = Str::sanitizeHtml((string) $html);
        $empty = ['intro' => '', 'sections' => [], 'notice' => null];

        if (trim(strip_tags($clean)) === '') {
            return $empty;
        }

        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8"><div id="body-root">'.$clean.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $loaded ? $dom->getElementById('body-root') : null;
        if (! $root) {
            return ['intro' => $clean] + $empty;
        }

        $nodes = array_values(array_filter(
            iterator_to_array($root->childNodes),
            fn (DOMNode $n) => ! ($n->nodeType === XML_TEXT_NODE && trim($n->textContent) === ''),
        ));

        // A closing "notice" paragraph: <p><strong>…</strong> …</p> as the very last block.
        $notice = null;
        $last = end($nodes);
        if ($last instanceof DOMElement && strtolower($last->nodeName) === 'p' && self::startsWithStrong($last)) {
            $notice = self::inner($dom, $last);
            array_pop($nodes);
        }

        $intro = '';
        $sections = [];
        $current = null;

        foreach ($nodes as $node) {
            if ($node instanceof DOMElement && strtolower($node->nodeName) === 'h2') {
                if ($current) {
                    $sections[] = $current;
                }
                $current = ['title' => trim($node->textContent), 'html' => ''];

                continue;
            }

            $html = $dom->saveHTML($node);
            if ($current) {
                $current['html'] .= $html;
            } else {
                $intro .= $html;
            }
        }

        if ($current) {
            $sections[] = $current;
        }

        // Without sections there is nothing to lay out separately: keep the notice in the article.
        if ($sections === [] && $notice !== null) {
            return ['intro' => $clean, 'sections' => [], 'notice' => null];
        }

        return ['intro' => trim($intro), 'sections' => $sections, 'notice' => $notice];
    }

    private static function startsWithStrong(DOMElement $p): bool
    {
        foreach ($p->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE && trim($child->textContent) === '') {
                continue;
            }

            return $child instanceof DOMElement && in_array(strtolower($child->nodeName), ['strong', 'b'], true);
        }

        return false;
    }

    private static function inner(DOMDocument $dom, DOMElement $el): string
    {
        $html = '';
        foreach ($el->childNodes as $child) {
            $html .= $dom->saveHTML($child);
        }

        return trim($html);
    }
}
