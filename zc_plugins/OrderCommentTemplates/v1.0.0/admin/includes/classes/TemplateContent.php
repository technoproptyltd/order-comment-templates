<?php
/**
 * Order Comment Templates for Zen Cart 2.2.x
 *
 * @copyright Copyright 2026 Technopro
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */
namespace Zencart\Plugins\Admin\OrderCommentTemplates;

/**
 * Converts template text for the editor it is about to be shown in.
 *
 * A template can be written in plain text and used in an HTML editor, where line breaks and
 * characters such as "&" and "<" would otherwise be lost.
 */
class TemplateContent
{
    /** The same test that zen_update_orders_history() uses when it decides whether to add line breaks. */
    private const BLOCK_TAGS = '/(<br|<p|<div|<dd|<li|<span)/i';

    /** Any real tag, but not "<name@example.com>" or "a < b". */
    private const ANY_TAG = '~</?[a-z][a-z0-9]*(\s[^<>]*)?/?>~i';

    public static function forEditor(string $content, bool $htmlEditor): string
    {
        return $htmlEditor ? self::toHtml($content) : $content;
    }

    public static function toHtml(string $content): string
    {
        if (preg_match(self::ANY_TAG, $content) !== 1) {
            $paragraphs = preg_split('/\n\s*\n/', self::normaliseLineEndings(trim($content)));
            $paragraphs = array_map(
                static fn(string $text): string => '<p>' . str_replace("\n", '<br>', htmlspecialchars($text, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8', false)) . '</p>',
                $paragraphs
            );

            return implode('', $paragraphs);
        }

        if (preg_match(self::BLOCK_TAGS, $content) !== 1) {
            return str_replace("\n", '<br>', self::normaliseLineEndings($content));
        }

        return $content;
    }

    /**
     * True when there is nothing a customer could read, for example the "<p>&nbsp;</p>" of an emptied HTML editor.
     */
    public static function isBlank(string $content): bool
    {
        $text = html_entity_decode(strip_tags($content, '<img><hr>'), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return preg_match('/[^\s\x{00A0}]/u', $text) !== 1;
    }

    public static function normaliseLineEndings(string $content): string
    {
        return str_replace(["\r\n", "\r"], "\n", $content);
    }
}
