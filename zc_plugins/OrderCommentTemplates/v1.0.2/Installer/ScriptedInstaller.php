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

use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;

class ScriptedInstaller extends ScriptedInstallBase
{
    /** Unchanged since v1.0.0, when the page was on the Customers menu, because admin profiles refer to it. */
    private const ADMIN_PAGE_KEY = 'customersOrderCommentTemplates';

    protected function executeInstall()
    {
        return $this->requirementsMet() && $this->createTable() && $this->registerAdminPage();
    }

    /**
     * Every step is safe to repeat, so any older version is brought up to date the same way.
     */
    protected function executeUpgrade($oldVersion)
    {
        return $this->requirementsMet() && $this->createTable() && $this->registerAdminPage();
    }

    protected function executeUninstall()
    {
        zen_deregister_admin_pages([self::ADMIN_PAGE_KEY]);
        $this->executeInstallerSql('DROP TABLE IF EXISTS ' . DB_PREFIX . 'order_comment_templates');

        return !$this->errorContainer->hasErrors();
    }

    /**
     * Zen Cart ignores the return values of the execute methods; only addError() stops an installation.
     */
    private function requirementsMet(): bool
    {
        if (version_compare(zen_get_zcversion(), '2.2.0', '<')) {
            $this->errorContainer->addError(0, 'Order Comment Templates: Zen Cart 2.2.0+ required', false, ORDER_COMMENT_TEMPLATES_ERROR_ZC_VERSION);
        }
        if (PHP_VERSION_ID < 80200) {
            $this->errorContainer->addError(0, 'Order Comment Templates: PHP 8.2+ required', false, ORDER_COMMENT_TEMPLATES_ERROR_PHP_VERSION);
        }

        return !$this->errorContainer->hasErrors();
    }

    private function createTable(): bool
    {
        // template_content matches the type of orders_status_history.comments, where it ends up.
        $this->executeInstallerSql(
            'CREATE TABLE IF NOT EXISTS ' . DB_PREFIX . "order_comment_templates (
                template_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                languages_id INT NOT NULL,
                template_name VARCHAR(128) NOT NULL,
                template_content TEXT NOT NULL,
                status TINYINT(1) NOT NULL DEFAULT 1,
                sort_order INT NOT NULL DEFAULT 0,
                date_added DATETIME NOT NULL,
                last_modified DATETIME DEFAULT NULL,
                PRIMARY KEY (template_id),
                KEY idx_oct_language_status_sort (languages_id, status, sort_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
        );

        return !$this->errorContainer->hasErrors();
    }

    private function registerAdminPage(): bool
    {
        if (!zen_page_key_exists(self::ADMIN_PAGE_KEY)) {
            zen_register_admin_page(self::ADMIN_PAGE_KEY, 'BOX_CONFIGURATION_ORDER_COMMENT_TEMPLATES', 'FILENAME_ORDER_COMMENT_TEMPLATES', '', 'configuration', 'Y');
        } else {
            // v1.0.0 used the Customers menu. Updating the entry, instead of registering it again, keeps
            // the permissions that were given to admin profiles.
            $this->executeInstallerSql(
                'UPDATE ' . TABLE_ADMIN_PAGES . "
                    SET menu_key = 'configuration', language_key = 'BOX_CONFIGURATION_ORDER_COMMENT_TEMPLATES'
                  WHERE page_key = '" . self::ADMIN_PAGE_KEY . "'"
            );
        }

        return !$this->errorContainer->hasErrors();
    }
}
