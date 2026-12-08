<?php

namespace App\Services;

use HTMLPurifier;
use HTMLPurifier_Config;

class HtmlSanitizerService
{
    private const APPROVED_VIDEO_IFRAME_REGEX = '%^https://(www\.youtube\.com/embed/|www\.youtube-nocookie\.com/embed/|player\.vimeo\.com/video/|www\.dailymotion\.com/embed/)%';

    protected HTMLPurifier $richTextPurifier;
    protected HTMLPurifier $videoEmbedPurifier;

    public function __construct()
    {
        $cachePath = storage_path('framework/cache/htmlpurifier');
        if (!is_dir($cachePath)) {
            @mkdir($cachePath, 0775, true);
        }

        $this->richTextPurifier = new HTMLPurifier($this->buildRichTextConfig($cachePath));
        $this->videoEmbedPurifier = new HTMLPurifier($this->buildVideoEmbedConfig($cachePath));
    }

    /**
     * Sanitize rich text HTML from TinyMCE / Word / external web paste using a strict allowlist.
     */
    public function sanitizeRichText(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $trimmed = trim($html);
        if ($trimmed === '') {
            return '';
        }

        return $this->richTextPurifier->purify($trimmed);
    }

    /**
     * Sanitize video embed HTML, allowing only iframes from explicitly approved HTTPS video domains.
     */
    public function sanitizeVideoEmbed(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $trimmed = trim($html);
        if ($trimmed === '') {
            return null;
        }

        $clean = trim($this->videoEmbedPurifier->purify($trimmed));
        if ($clean === '' || !preg_match('/<iframe\b[^>]*\bsrc="https:\/\/[^"]+"/i', $clean)) {
            return null;
        }

        return $clean;
    }

    /**
     * Check whether a video embed string contains an approved iframe after sanitization.
     */
    public function isApprovedVideoEmbed(?string $html): bool
    {
        if ($html === null || trim($html) === '') {
            return true;
        }

        return $this->sanitizeVideoEmbed($html) !== null;
    }

    protected function buildRichTextConfig(string $cachePath): HTMLPurifier_Config
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath', $cachePath);
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Doctype', 'HTML 4.01 Transitional');

        $config->set('HTML.Allowed', implode(',', [
            'p[style]',
            'br',
            'b',
            'strong',
            'i',
            'em',
            'u',
            's',
            'strike',
            'del',
            'ins',
            'sub',
            'sup',
            'h1[style]',
            'h2[style]',
            'h3[style]',
            'h4[style]',
            'h5[style]',
            'h6[style]',
            'ul[style]',
            'ol[style|start]',
            'li[style]',
            'blockquote[style]',
            'pre',
            'code',
            'hr',
            'div[style]',
            'span[style]',
            'a[href|title|target|rel]',
            'img[src|alt|title|width|height|style]',
            'table[border|cellpadding|cellspacing|style]',
            'thead',
            'tbody',
            'tfoot',
            'tr[style]',
            'th[colspan|rowspan|style]',
            'td[colspan|rowspan|style]',
            'iframe[src|width|height|frameborder|allowfullscreen|title]',
        ]));

        $config->set('CSS.AllowedProperties', implode(',', [
            'text-align',
            'color',
            'background-color',
            'font-weight',
            'font-style',
            'text-decoration',
            'margin',
            'margin-left',
            'margin-right',
            'padding',
            'padding-left',
            'width',
            'height',
            'max-width',
            'border',
            'border-collapse',
        ]));

        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
        ]);
        $config->set('Attr.AllowedFrameTargets', ['_blank', '_self']);
        $config->set('HTML.Nofollow', true);
        $config->set('HTML.TargetBlank', true);
        $config->set('HTML.SafeIframe', true);
        $config->set('URI.SafeIframeRegexp', self::APPROVED_VIDEO_IFRAME_REGEX);
        $config->set('HTML.DefinitionID', 'novel-rich-text');
        $config->set('HTML.DefinitionRev', 1);
        if ($def = $config->maybeGetRawHTMLDefinition()) {
            $def->addAttribute('iframe', 'allowfullscreen', 'Bool');
        }

        return $config;
    }

    protected function buildVideoEmbedConfig(string $cachePath): HTMLPurifier_Config
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath', $cachePath);
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Allowed', 'iframe[src|width|height|frameborder|allowfullscreen|title]');
        $config->set('URI.AllowedSchemes', ['https' => true]);
        $config->set('HTML.SafeIframe', true);
        $config->set('URI.SafeIframeRegexp', self::APPROVED_VIDEO_IFRAME_REGEX);
        $config->set('HTML.DefinitionID', 'novel-video-embed');
        $config->set('HTML.DefinitionRev', 1);
        if ($def = $config->maybeGetRawHTMLDefinition()) {
            $def->addAttribute('iframe', 'allowfullscreen', 'Bool');
        }

        return $config;
    }
}
