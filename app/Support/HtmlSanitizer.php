<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Membersihkan HTML dari editor teks admin: hanya tag format dasar yang diizinkan,
 * semua atribut dibuang kecuali href (http/https/mailto/tel/#/ relatif) pada <a>.
 */
class HtmlSanitizer
{
    private const ALLOWED = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'a', 'h3', 'h4', 'blockquote'];

    public static function clean(?string $html): ?string
    {
        $html = trim((string) $html);
        if ($html === '' || trim(strip_tags($html)) === '' && !str_contains($html, '<li')) {
            return null;
        }

        $doc = new DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $doc->getElementById('root');
        if (!$root) {
            return strip_tags($html);
        }
        self::walk($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        // Rapikan paragraf kosong
        $out = preg_replace('~<p>(\s|&nbsp;|<br>)*</p>~i', '', $out);

        return trim($out) ?: null;
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed'])) {
                    $node->removeChild($child);
                    continue;
                }
                self::walk($child);
                if (!in_array($tag, self::ALLOWED)) {
                    // Pertahankan isi, buang tag-nya (mis. <span>, <div>, <font>)
                    $isBlock = in_array($tag, ['div', 'section', 'article', 'h1', 'h2', 'h5', 'h6']);
                    if ($isBlock) {
                        $p = $child->ownerDocument->createElement($tag === 'div' ? 'p' : 'h4');
                        while ($child->firstChild) {
                            $p->appendChild($child->firstChild);
                        }
                        $node->replaceChild($p, $child);
                    } else {
                        while ($child->firstChild) {
                            $node->insertBefore($child->firstChild, $child);
                        }
                        $node->removeChild($child);
                    }
                    continue;
                }
                $href = $tag === 'a' ? $child->getAttribute('href') : null;
                foreach (iterator_to_array($child->attributes) as $attr) {
                    $child->removeAttribute($attr->name);
                }
                if ($tag === 'a') {
                    if ($href && preg_match('~^(https?://|mailto:|tel:|/|#)~i', trim($href))) {
                        $child->setAttribute('href', trim($href));
                        if (preg_match('~^https?://~i', trim($href))) {
                            $child->setAttribute('target', '_blank');
                            $child->setAttribute('rel', 'noopener');
                        }
                    }
                }
            } elseif ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
            }
        }
    }
}
