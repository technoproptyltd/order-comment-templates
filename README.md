# Order Comment Templates for Zen Cart 2.2.x

Write your common order messages once, then insert them into the comments field when you update an order. You can change the text before you send it.

This is an encapsulated plugin: it is installed from the Plugin Manager and changes no core files.

![Choosing a template on an order](docs/order.png)

## Requirements

- Zen Cart 2.2.2. The installer accepts 2.2.0 and later, but only 2.2.2 has been tested.
- PHP 8.2 to 8.5

## What it does

- **Templates page** (Configuration > Order Comment Templates): create, edit, activate, deactivate, delete and reorder templates.
- **Order page**: choose a template, select **Insert**, and the text is added to the comments. Text that is already there is kept.
- **Languages**: each template belongs to one language. An order only offers the active templates of its own language. If the order's language is no longer in the store, the default language is used.
- **Editors**: works with the plain text editor, CKEditor 5 and TinyMCE, as supplied with Zen Cart.

It never submits the order form, sends an email or changes an order status. Updating the order works exactly as it did before. Changing or deleting a template does not change comments already recorded on orders.

![The templates page](docs/list.png)

## Install

1. Back up your files and database.
2. Unzip the download and upload the `zc_plugins/OrderCommentTemplates` folder into your store's existing `zc_plugins` folder. You should end up with `zc_plugins/OrderCommentTemplates/v1.0.2/`.
3. In your admin, go to **Modules > Plugin Manager**, select **Order Comment Templates** and then **Install**.
4. Go to **Configuration > Order Comment Templates** and create your first template.

### Permissions

Anyone who can open an order can insert templates. To let an admin profile manage the templates too, tick **Order Comment Templates** for it in **Admins > Admin Profiles**.

## Use

1. Open an order (**Customers > Orders**, then **Edit** or **Details**).
2. Choose a template next to **Comment Template** and select **Insert**.
3. Check the text and change it if you need to.
4. Choose the status and notification options, then select **Update** as usual.

## Formatting and emails

- Templates written in plain text keep their line breaks, including when you use them in an HTML editor.
- To format text with buttons, choose an HTML editor in **Configuration > My Store > HTML Editor**.
- With the plain text editor, a formatted template is inserted with its HTML tags visible. Leave the tags in place: they are shown as formatting in HTML emails.
- Zen Cart removes HTML tags from the plain text version of an email. Link addresses are lost, and lines made with an HTML editor can run together. This happens to any formatted order comment, with or without this plugin. If your customers receive plain text emails, use the plain text editor and write web addresses out in full.
- Write email addresses without angle brackets: `sales@example.com`, not `<sales@example.com>`. Zen Cart takes text in angle brackets for an HTML tag, so it is missing from plain text emails and from the order's comment history. The same happens to a comment typed by hand.

## Upgrade

1. Upload the new version's folder next to the old one, inside `zc_plugins/OrderCommentTemplates/`.
2. In the Plugin Manager, select the plugin, then **Upgrade Available**, and follow the steps. Your templates are kept.
3. Optionally, use **Clean Up** to remove the old version's files.

## Disable or uninstall

- **Disable** hides the plugin and keeps your templates.
- **Un-Install deletes all your templates**, along with the plugin's table (`order_comment_templates`) and menu entry. Order comments and order history are not touched. Afterwards you can delete `zc_plugins/OrderCommentTemplates/` from the server.

## Translate

Copy these two files from `admin/includes/languages/english/` to the same place under your own language's folder, and translate the text on the right-hand side:

- `lang.order_comment_templates.php`
- `extra_definitions/lang.order_comment_templates_common.php`

Until then, the English text is shown.

## Support

Please ask questions and report problems in the [Order Comment Templates support thread](https://www.zen-cart.com/threads/207575) on the Zen Cart forum.

## Credits and licence

By Technopro. Inspired by the discussion of the older [Order Comments Boilerplate](https://www.zen-cart.com/threads/196788) plugin by design75 (Zen4All); this is a new plugin and shares no code with it.

Released under the GNU General Public License, version 2. See [license.txt](license.txt).
