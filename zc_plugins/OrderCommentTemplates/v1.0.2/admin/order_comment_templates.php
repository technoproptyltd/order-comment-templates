<?php
/**
 * Order Comment Templates for Zen Cart 2.2.x
 *
 * @copyright Copyright 2026 Technopro
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */
require 'includes/application_top.php';

use Zencart\Plugins\Admin\OrderCommentTemplates\TemplateContent;
use Zencart\Plugins\Admin\OrderCommentTemplates\TemplateRepository;

$repository = new TemplateRepository($db);
$languageNames = array_column(zen_get_languages(), 'name', 'id');
$usesHtmlEditor = $editor_handler !== '';

// A request value can also arrive as an array, which counts as empty here.
$textFrom = static fn(array $source, string $key): string => is_string($source[$key] ?? null) ? trim($source[$key]) : '';

$action = $textFrom($_GET, 'action');
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST'; // Zen Cart has already checked the security token
$entry = null;

// -----
// Everything except "new" works on a template that must still exist.
//
$templateId = (int)$textFrom($_GET, 'tID');
if (in_array($action, ['edit', 'activate', 'deactivate', 'up', 'down', 'delete'], true) || ($action === 'save' && $templateId > 0)) {
    $entry = $repository->find($templateId);
    if ($entry === null) {
        $messageStack->add_session(ERROR_NOT_FOUND, 'error');
        zen_redirect(zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES));
    }
}

if ($isPost) {
    $successMessage = null;

    switch ($action) {
        case 'save':
            // "title" and "comments" are field names that Zen Cart's request sanitizer already knows, which means
            // that a template is sanitized in exactly the same way as a comment typed on an order.
            $entry = [
                'template_id' => $templateId,
                'template_name' => $textFrom($_POST, 'title'),
                'languages_id' => (int)$textFrom($_POST, 'lng_id'),
                'template_content' => TemplateContent::normaliseLineEndings($textFrom($_POST, 'comments')),
                'sort_order' => $textFrom($_POST, 'sort_order'),
                'status' => (int)isset($_POST['status']),
            ];

            $errors = [];
            if ($entry['template_name'] === '') {
                $errors[] = ERROR_NAME_REQUIRED;
            } elseif (!mb_check_encoding($entry['template_name'], 'UTF-8')) {
                $errors[] = ERROR_NAME_INVALID;
            } elseif (mb_strlen($entry['template_name']) > TemplateRepository::NAME_MAX_LENGTH) {
                $errors[] = sprintf(ERROR_NAME_TOO_LONG, TemplateRepository::NAME_MAX_LENGTH);
            }
            if (!isset($languageNames[$entry['languages_id']])) {
                $errors[] = ERROR_LANGUAGE_REQUIRED;
            }
            if (TemplateContent::isBlank($entry['template_content'])) {
                $errors[] = ERROR_CONTENT_REQUIRED;
            } elseif (strlen($entry['template_content']) > TemplateRepository::CONTENT_MAX_BYTES) {
                $errors[] = ERROR_CONTENT_TOO_LONG;
            }
            if ($entry['sort_order'] !== '' && (!ctype_digit($entry['sort_order']) || (int)$entry['sort_order'] > TemplateRepository::SORT_ORDER_MAX)) {
                $errors[] = sprintf(ERROR_SORT_ORDER_INVALID, TemplateRepository::SORT_ORDER_MAX);
            }

            if ($errors !== []) {
                foreach ($errors as $error) {
                    $messageStack->add($error, 'error');
                }
                break;
            }

            $repository->save(
                $templateId,
                $entry['languages_id'],
                $entry['template_name'],
                $entry['template_content'],
                $entry['status'] === 1,
                $entry['sort_order'] === '' ? null : (int)$entry['sort_order']
            );
            $successMessage = SUCCESS_SAVED;
            break;

        case 'activate':
        case 'deactivate':
            $repository->setActive($templateId, $action === 'activate');
            $successMessage = $action === 'activate' ? SUCCESS_ACTIVATED : SUCCESS_DEACTIVATED;
            break;

        case 'up':
        case 'down':
            $repository->move($templateId, $action === 'up' ? -1 : 1);
            zen_redirect(zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES));
            break;

        case 'delete':
            $repository->delete($templateId);
            $successMessage = SUCCESS_DELETED;
            break;
    }

    if ($successMessage !== null) {
        $messageStack->add_session(sprintf($successMessage, zen_output_string_protected($entry['template_name'])), 'success');
        zen_record_admin_activity('Order comment template "' . $entry['template_name'] . '": ' . $action . '.', 'info');
        zen_redirect(zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES));
    }
}

$showForm = in_array($action, ['new', 'edit', 'save'], true);
if ($showForm && $entry === null) {
    $entry = [
        'template_id' => 0,
        'template_name' => '',
        'languages_id' => (int)$_SESSION['languages_id'],
        'template_content' => '',
        'sort_order' => '',
        'status' => 1,
    ];
}

/**
 * A one-button form, because links must not change data.
 */
$actionButton = static function (string $action, array $entry, string $label, string $class, string $attributes = ''): string {
    return zen_draw_form($action . $entry['template_id'], FILENAME_ORDER_COMMENT_TEMPLATES, 'action=' . $action . '&tID=' . $entry['template_id'], 'post', 'class="oct-action"')
        . '<button type="submit" class="btn btn-sm ' . $class . '"' . $attributes . '>' . $label . '</button></form>';
};
?>
<!doctype html>
<html <?= HTML_PARAMS ?>>
<head>
    <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
<?php
if ($showForm && $usesHtmlEditor) {
    include $editor_handler;
}
?>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid">
<?php
if ($showForm) {
    $languageOptions = [];
    if (!isset($languageNames[$entry['languages_id']])) {
        $languageOptions[] = ['id' => '', 'text' => PLEASE_SELECT];
    }
    foreach ($languageNames as $languageId => $languageName) {
        $languageOptions[] = ['id' => $languageId, 'text' => $languageName];
    }
?>
    <h1><?= $entry['template_id'] > 0 ? HEADING_TITLE_EDIT : HEADING_TITLE_NEW ?></h1>
    <?= zen_draw_form('order_comment_template', FILENAME_ORDER_COMMENT_TEMPLATES, 'action=save' . ($entry['template_id'] > 0 ? '&tID=' . $entry['template_id'] : ''), 'post', 'class="form-horizontal"') ?>
        <div class="form-group">
            <?= zen_draw_label(ENTRY_NAME, 'title', 'class="col-sm-3 control-label"') ?>
            <div class="col-sm-9 col-md-6">
                <input type="text" name="title" id="title" class="form-control" maxlength="<?= TemplateRepository::NAME_MAX_LENGTH ?>" required value="<?= htmlspecialchars($entry['template_name'], ENT_QUOTES, CHARSET) ?>">
                <span class="help-block"><?= ENTRY_NAME_HELP ?></span>
            </div>
        </div>
<?php
    if (count($languageOptions) > 1) {
?>
        <div class="form-group">
            <?= zen_draw_label(ENTRY_LANGUAGE, 'lng_id', 'class="col-sm-3 control-label"') ?>
            <div class="col-sm-9 col-md-6">
                <?= zen_draw_pull_down_menu('lng_id', $languageOptions, $entry['languages_id'], 'id="lng_id" class="form-control"') ?>
                <span class="help-block"><?= ENTRY_LANGUAGE_HELP ?></span>
            </div>
        </div>
<?php
    } else {
        echo zen_draw_hidden_field('lng_id', $entry['languages_id']);
    }
?>
        <div class="form-group">
            <?= zen_draw_label(ENTRY_CONTENT, 'comments', 'class="col-sm-3 control-label"') ?>
            <div class="col-sm-9 col-md-6">
                <textarea name="comments" id="comments" class="editorHook form-control" rows="10"><?= htmlspecialchars(TemplateContent::forEditor($entry['template_content'], $usesHtmlEditor), ENT_QUOTES, CHARSET) ?></textarea>
                <span class="help-block"><?= $usesHtmlEditor ? ENTRY_CONTENT_HELP_HTML : ENTRY_CONTENT_HELP_TEXT ?></span>
            </div>
        </div>
        <div class="form-group">
            <?= zen_draw_label(ENTRY_SORT_ORDER, 'sort_order', 'class="col-sm-3 control-label"') ?>
            <div class="col-sm-9 col-md-6">
                <input type="number" name="sort_order" id="sort_order" class="form-control" min="0" max="<?= TemplateRepository::SORT_ORDER_MAX ?>" step="1" value="<?= htmlspecialchars((string)$entry['sort_order'], ENT_QUOTES, CHARSET) ?>">
                <span class="help-block"><?= ENTRY_SORT_ORDER_HELP ?></span>
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-9 col-sm-offset-3">
                <div class="checkbox">
                    <label><input type="checkbox" name="status" value="1"<?= (int)$entry['status'] === 1 ? ' checked' : '' ?>> <?= ENTRY_ACTIVE ?></label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-9 col-sm-offset-3">
                <button type="submit" class="btn btn-primary"><?= IMAGE_SAVE ?></button>
                <a href="<?= zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES) ?>" class="btn btn-default" role="button"><?= IMAGE_CANCEL ?></a>
            </div>
        </div>
    </form>
<?php
} else {
    $templates = $repository->findAll();
?>
    <h1><?= HEADING_TITLE ?></h1>
    <p><?= TEXT_INTRO ?></p>
    <p><a href="<?= zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES, 'action=new') ?>" class="btn btn-primary" role="button"><?= BUTTON_NEW_TEMPLATE ?></a></p>
<?php
    if ($templates === []) {
?>
    <p class="alert alert-info"><?= TEXT_EMPTY ?></p>
<?php
    } else {
?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr class="dataTableHeadingRow">
                    <th class="dataTableHeadingContent"><?= TABLE_HEADING_NAME ?></th>
                    <th class="dataTableHeadingContent"><?= TABLE_HEADING_LANGUAGE ?></th>
                    <th class="dataTableHeadingContent"><?= TABLE_HEADING_STATUS ?></th>
                    <th class="dataTableHeadingContent"><?= TABLE_HEADING_ORDER ?></th>
                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_ACTION ?></th>
                </tr>
            </thead>
            <tbody>
<?php
        foreach ($templates as $index => $row) {
            $name = htmlspecialchars($row['template_name'], ENT_QUOTES, CHARSET);
            $isActive = (int)$row['status'] === 1;
            $isFirst = ($templates[$index - 1]['languages_id'] ?? null) !== $row['languages_id'];
            $isLast = ($templates[$index + 1]['languages_id'] ?? null) !== $row['languages_id'];
?>
                <tr class="dataTableRow">
                    <td class="dataTableContent"><a href="<?= zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES, 'action=edit&tID=' . $row['template_id']) ?>"><?= $name ?></a></td>
                    <td class="dataTableContent"><?= $row['language_name'] !== null ? zen_output_string_protected($row['language_name']) : sprintf(TEXT_LANGUAGE_REMOVED, $row['languages_id']) ?></td>
                    <td class="dataTableContent"><span class="label <?= $isActive ? 'label-success' : 'label-default' ?>"><?= $isActive ? TEXT_STATUS_ACTIVE : TEXT_STATUS_INACTIVE ?></span></td>
                    <td class="dataTableContent">
                        <span class="oct-sort-order"><?= (int)$row['sort_order'] ?></span>
                        <?= $actionButton('up', $row, '<i class="fa-solid fa-arrow-up" aria-hidden="true"></i>', 'btn-default', ' aria-label="' . sprintf(BUTTON_MOVE_UP, $name) . '" title="' . sprintf(BUTTON_MOVE_UP, $name) . '"' . ($isFirst ? ' disabled' : '')) ?>
                        <?= $actionButton('down', $row, '<i class="fa-solid fa-arrow-down" aria-hidden="true"></i>', 'btn-default', ' aria-label="' . sprintf(BUTTON_MOVE_DOWN, $name) . '" title="' . sprintf(BUTTON_MOVE_DOWN, $name) . '"' . ($isLast ? ' disabled' : '')) ?>
                    </td>
                    <td class="dataTableContent text-right">
                        <a href="<?= zen_href_link(FILENAME_ORDER_COMMENT_TEMPLATES, 'action=edit&tID=' . $row['template_id']) ?>" class="btn btn-sm btn-primary" role="button"><?= IMAGE_EDIT ?></a>
                        <?= $isActive ? $actionButton('deactivate', $row, BUTTON_DEACTIVATE, 'btn-default') : $actionButton('activate', $row, BUTTON_ACTIVATE, 'btn-default') ?>
                        <?= $actionButton('delete', $row, IMAGE_DELETE, 'btn-danger', ' data-confirm="' . htmlspecialchars(sprintf(TEXT_CONFIRM_DELETE, $row['template_name']), ENT_QUOTES, CHARSET) . '" onclick="return confirm(this.dataset.confirm)"') ?>
                    </td>
                </tr>
<?php
        }
?>
            </tbody>
        </table>
    </div>
<?php
    }
}
?>
</div>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
</body>
</html>
<?php require DIR_WS_INCLUDES . 'application_bottom.php'; ?>
