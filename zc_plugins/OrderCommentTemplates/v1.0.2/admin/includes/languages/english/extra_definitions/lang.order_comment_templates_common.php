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
    'BOX_CONFIGURATION_ORDER_COMMENT_TEMPLATES' => 'Order Comment Templates',

    // Shown on the order details page. %s is the name of the order's language.
    'ORDER_COMMENT_TEMPLATES_LABEL' => 'Comment Template',
    'ORDER_COMMENT_TEMPLATES_INSERT' => 'Insert',
    'ORDER_COMMENT_TEMPLATES_HELP' => 'Templates for this order\'s language: %s. The text is added to the comments below, where you can change it. Nothing is sent until you update the order.',
    'ORDER_COMMENT_TEMPLATES_NONE' => 'There are no active templates for this order\'s language: %s.',
    'ORDER_COMMENT_TEMPLATES_MANAGE' => 'Manage templates',
];
