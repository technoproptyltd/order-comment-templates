<?php
/**
 * Order Comment Templates for Zen Cart 2.2.x
 *
 * @copyright Copyright 2026 Technopro
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */
namespace Zencart\Plugins\Admin\OrderCommentTemplates;

/**
 * All database access for the templates.
 */
class TemplateRepository
{
    /** The sizes of the template_name and template_content columns. */
    public const NAME_MAX_LENGTH = 128;
    public const CONTENT_MAX_BYTES = 65535;

    public const SORT_ORDER_MAX = 999999;

    private const SORT_STEP = 10;

    public function __construct(private readonly \queryFactory $db)
    {
    }

    /**
     * Every template, grouped by language and in display order. The language name is empty
     * when that language has since been removed from the store.
     */
    public function findAll(): array
    {
        return $this->fetchAll(
            'SELECT t.*, l.name AS language_name
               FROM ' . TABLE_ORDER_COMMENT_TEMPLATES . ' t
                    LEFT JOIN ' . TABLE_LANGUAGES . ' l ON l.languages_id = t.languages_id
              ORDER BY l.sort_order, l.name, t.languages_id, t.sort_order, t.template_name, t.template_id'
        );
    }

    public function findActiveByLanguage(int $languageId): array
    {
        return $this->fetchAll(
            'SELECT template_id, template_name, template_content
               FROM ' . TABLE_ORDER_COMMENT_TEMPLATES . '
              WHERE languages_id = ' . $languageId . '
                AND status = 1
              ORDER BY sort_order, template_name, template_id'
        );
    }

    public function find(int $templateId): ?array
    {
        return $this->fetchAll('SELECT * FROM ' . TABLE_ORDER_COMMENT_TEMPLATES . ' WHERE template_id = ' . $templateId)[0] ?? null;
    }

    /**
     * Updates the template, or adds it when $templateId is 0.
     *
     * A null $sortOrder keeps the current position, or puts a new template at the end of its language.
     */
    public function save(int $templateId, int $languageId, string $name, string $content, bool $active, ?int $sortOrder): void
    {
        if ($sortOrder === null) {
            $current = $this->find($templateId);
            $sortOrder = ($current !== null && (int)$current['languages_id'] === $languageId)
                ? (int)$current['sort_order']
                : $this->nextSortOrder($languageId);
        }

        $values = sprintf(
            "languages_id = %d, template_name = '%s', template_content = '%s', status = %d, sort_order = %d",
            $languageId,
            $this->db->prepare_input($name),
            $this->db->prepare_input($content),
            (int)$active,
            $sortOrder
        );

        if ($templateId > 0) {
            $this->db->Execute('UPDATE ' . TABLE_ORDER_COMMENT_TEMPLATES . ' SET ' . $values . ', last_modified = now() WHERE template_id = ' . $templateId);
        } else {
            $this->db->Execute('INSERT INTO ' . TABLE_ORDER_COMMENT_TEMPLATES . ' SET ' . $values . ', date_added = now()');
        }
    }

    public function setActive(int $templateId, bool $active): void
    {
        $this->db->Execute('UPDATE ' . TABLE_ORDER_COMMENT_TEMPLATES . ' SET status = ' . (int)$active . ', last_modified = now() WHERE template_id = ' . $templateId);
    }

    public function delete(int $templateId): void
    {
        $this->db->Execute('DELETE FROM ' . TABLE_ORDER_COMMENT_TEMPLATES . ' WHERE template_id = ' . $templateId);
    }

    /**
     * Moves a template one place up (-1) or down (1) among the templates of its own language.
     */
    public function move(int $templateId, int $direction): void
    {
        $template = $this->find($templateId);
        if ($template === null) {
            return;
        }

        $rows = $this->fetchAll(
            'SELECT template_id
               FROM ' . TABLE_ORDER_COMMENT_TEMPLATES . '
              WHERE languages_id = ' . (int)$template['languages_id'] . '
              ORDER BY sort_order, template_name, template_id'
        );
        $ids = array_map(intval(...), array_column($rows, 'template_id'));
        $from = array_search($templateId, $ids, true);
        $to = $from + $direction;
        if (!isset($ids[$to])) {
            return;
        }
        [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

        // Renumber the whole language, because templates may share a sort order.
        foreach ($ids as $position => $id) {
            $this->db->Execute('UPDATE ' . TABLE_ORDER_COMMENT_TEMPLATES . ' SET sort_order = ' . (($position + 1) * self::SORT_STEP) . ' WHERE template_id = ' . $id);
        }
    }

    private function nextSortOrder(int $languageId): int
    {
        $result = $this->db->Execute('SELECT MAX(sort_order) AS highest FROM ' . TABLE_ORDER_COMMENT_TEMPLATES . ' WHERE languages_id = ' . $languageId);

        return min((int)$result->fields['highest'] + self::SORT_STEP, self::SORT_ORDER_MAX);
    }

    private function fetchAll(string $sql): array
    {
        $rows = [];
        foreach ($this->db->Execute($sql) as $row) {
            $rows[] = $row;
        }

        return $rows;
    }
}
