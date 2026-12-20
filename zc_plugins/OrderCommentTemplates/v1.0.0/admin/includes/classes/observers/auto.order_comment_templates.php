<?php
/**
 * Order Comment Templates for Zen Cart 2.2.x
 *
 * @copyright Copyright 2026 Technopro
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

use Zencart\Plugins\Admin\OrderCommentTemplates\TemplateContent;
use Zencart\Plugins\Admin\OrderCommentTemplates\TemplateRepository;

/**
 * Adds the template picker to the comments form of an individual order.
 *
 * The picker's own controls have no "name", so they are never submitted: the order update
 * that Zen Cart receives is the same with or without this plugin.
 */
class zcObserverOrderCommentTemplates extends base
{
    private string $orderLanguageCode = '';

    public function __construct()
    {
        $this->attach($this, [
            'NOTIFY_ADMIN_ORDERS_EDIT_BEGIN',
            'NOTIFY_ADMIN_ORDERS_ADDL_HISTORY_INPUTS',
        ]);
    }

    public function updateNotifyAdminOrdersEditBegin(&$class, $eventID, $orderId, &$order): void
    {
        $this->orderLanguageCode = (string)($order->info['language_code'] ?? '');
    }

    public function updateNotifyAdminOrdersAddlHistoryInputs(&$class, $eventID): void
    {
        global $db, $editor_handler;

        $language = $this->getOrderLanguage();
        $templates = (new TemplateRepository($db))->findActiveByLanguage($language['id']);

        $contents = [];
        foreach ($templates as $template) {
            $contents[$template['template_id']] = TemplateContent::forEditor($template['template_content'], !empty($editor_handler));
        }

        $canManage = zen_is_superuser() || check_page(FILENAME_ORDER_COMMENT_TEMPLATES);
        $languageName = zen_output_string_protected($language['name']);
?>
                        <div class="form-group" id="orderCommentTemplates">
                            <?= zen_draw_label(ORDER_COMMENT_TEMPLATES_LABEL, 'orderCommentTemplate', 'class="col-sm-3 control-label"') ?>
                            <div class="col-sm-9">
<?php
        if ($templates === []) {
?>
                                <p class="form-control-static"><?= sprintf(ORDER_COMMENT_TEMPLATES_NONE, $languageName) ?></p>
<?php
        } else {
?>
                                <div class="input-group">
                                    <select id="orderCommentTemplate" class="form-control">
                                        <option value=""><?= PLEASE_SELECT ?></option>
<?php
            foreach ($templates as $template) {
?>
                                        <option value="<?= (int)$template['template_id'] ?>"><?= htmlspecialchars($template['template_name'], ENT_QUOTES, CHARSET) ?></option>
<?php
            }
?>
                                    </select>
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-primary" id="orderCommentTemplateInsert" disabled><?= ORDER_COMMENT_TEMPLATES_INSERT ?></button>
                                    </span>
                                </div>
                                <span class="help-block"><?= sprintf(ORDER_COMMENT_TEMPLATES_HELP, $languageName) ?></span>
                                <script type="application/json" id="orderCommentTemplateContents"><?= json_encode((object)$contents, JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<?php
        }
        if ($canManage) {
?>
                                <a href="<?= zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES) ?>"><?= ORDER_COMMENT_TEMPLATES_MANAGE ?></a>
<?php
        }
?>
                            </div>
                        </div>
<?php
    }

    /**
     * The order's own language or, when the order has none or it was removed from the store, the default language.
     */
    private function getOrderLanguage(): array
    {
        global $db;

        $sql = 'SELECT languages_id, name
                  FROM ' . TABLE_LANGUAGES . '
                 WHERE code IN (:orderCode:, :defaultCode:)
                 ORDER BY (code = :orderCode:) DESC';
        $sql = $db->bindVars($sql, ':orderCode:', $this->orderLanguageCode, 'stringIgnoreNull');
        $sql = $db->bindVars($sql, ':defaultCode:', DEFAULT_LANGUAGE, 'stringIgnoreNull');
        $language = $db->Execute($sql, 1);

        return ['id' => (int)($language->fields['languages_id'] ?? 0), 'name' => $language->fields['name'] ?? ''];
    }
}
