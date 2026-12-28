<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class Html
{
    /**
     * Clean rich-text HTML from the admin editor before it is stored and shown on the site.
     * Keeps formatting (headings, lists, links, tables...) and strips scripts, event handlers and styles.
     */
    public static function clean(?string $html): string
    {
        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->blockElement('img')
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowRelativeLinks()
            ->forceAttribute('a', 'rel', 'noopener noreferrer');

        return trim((new HtmlSanitizer($config))->sanitize((string) $html));
    }
}
