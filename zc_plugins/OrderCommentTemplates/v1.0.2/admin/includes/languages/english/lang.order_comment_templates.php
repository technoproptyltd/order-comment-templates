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

return [
    'HEADING_TITLE' => 'Order Comment Templates',
    'HEADING_TITLE_NEW' => 'New Template',
    'HEADING_TITLE_EDIT' => 'Edit Template',
    'TEXT_INTRO' => 'These comments can be inserted when you update an order. Changing or deleting a template never changes comments that are already recorded on an order.',
    'TEXT_EMPTY' => 'There are no templates yet. Create the first one to start using it on your orders.',

    'TABLE_HEADING_NAME' => 'Name',
    'TABLE_HEADING_LANGUAGE' => 'Language',
    'TABLE_HEADING_ORDER' => 'Display Order',

    'BUTTON_NEW_TEMPLATE' => 'New Template',
    'BUTTON_MOVE_UP' => 'Move up: %s',
    'BUTTON_MOVE_DOWN' => 'Move down: %s',
    'BUTTON_ACTIVATE' => 'Activate',
    'BUTTON_DEACTIVATE' => 'Deactivate',
    'TEXT_STATUS_ACTIVE' => 'Active',
    'TEXT_STATUS_INACTIVE' => 'Inactive',
    'TEXT_LANGUAGE_REMOVED' => 'Removed language (id %d)',
    'TEXT_CONFIRM_DELETE' => 'Delete the template "%s"? This cannot be undone.',

    'ENTRY_NAME' => 'Name',
    'ENTRY_NAME_HELP' => 'Only administrators see this name, in the list of templates on an order.',
    'ENTRY_LANGUAGE' => 'Language',
    'ENTRY_LANGUAGE_HELP' => 'The template is offered on orders placed in this language.',
    'ENTRY_CONTENT' => 'Message',
    'ENTRY_CONTENT_HELP_TEXT' => 'You are using the plain text editor. Line breaks are kept. To format text with buttons, choose an HTML editor in Configuration &gt; My Store &gt; HTML Editor.',
    'ENTRY_CONTENT_HELP_HTML' => 'Formatting is kept in the order comments and in HTML emails. Customers who receive plain text emails see the text without formatting or links.',
    'ENTRY_SORT_ORDER' => 'Display Order',
    'ENTRY_SORT_ORDER_HELP' => 'Lower numbers come first. Leave blank to add the template at the end.',
    'ENTRY_ACTIVE' => 'Active: offer this template when updating orders',

    'ERROR_NAME_REQUIRED' => 'Please enter a name for the template.',
    'ERROR_NAME_TOO_LONG' => 'The name can have at most %d characters.',
    'ERROR_NAME_INVALID' => 'The name contains characters that cannot be read. Please type it again.',
    'ERROR_LANGUAGE_REQUIRED' => 'Please choose one of the store\'s languages.',
    'ERROR_CONTENT_REQUIRED' => 'Please enter the message.',
    'ERROR_CONTENT_TOO_LONG' => 'The message is too long to be recorded as an order comment.',
    'ERROR_SORT_ORDER_INVALID' => 'The display order must be a whole number from 0 to %d.',
    'ERROR_NOT_FOUND' => 'That template no longer exists.',

    'SUCCESS_SAVED' => 'The template "%s" has been saved.',
    'SUCCESS_ACTIVATED' => 'The template "%s" is now active.',
    'SUCCESS_DEACTIVATED' => 'The template "%s" is now inactive.',
    'SUCCESS_DELETED' => 'The template "%s" has been deleted.',
];
