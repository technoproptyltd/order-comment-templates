/**
 * Order Comment Templates for Zen Cart 2.2.x
 *
 * Inserts the chosen template into the order comments field, whichever editor is in use.
 * Nothing is submitted: the administrator reviews the text and updates the order as usual.
 *
 * @copyright Copyright 2026 Technopro
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */
(() => {
    'use strict';

    /** CKEditor 5 keeps its instance on the editable element, not in a global list as CKEditor 4 did. */
    const findCkEditor = (textarea) =>
        textarea.parentElement.querySelector('.ck-editor__editable')?.ckeditorInstance;

    const findTinyMce = (textarea) => {
        const editor = window.tinymce?.get(textarea.id);
        return editor?.initialized ? editor : undefined;
    };

    /**
     * Always adds to the end, so that text which is already in the field is never lost.
     * An editor which is still loading picks the text up from the textarea.
     */
    const insert = (textarea, content) => {
        const ckEditor = findCkEditor(textarea);
        if (ckEditor) {
            const { model, data } = ckEditor;
            const root = model.document.getRoot();
            model.change((writer) => {
                const fragment = data.toModel(data.processor.toView(content));
                const isEmpty = data.get().trim() === '';
                model.insertContent(fragment, isEmpty ? writer.createRangeIn(root) : writer.createPositionAt(root, 'end'));
                writer.setSelection(root, 'end');
            });
            ckEditor.editing.view.scrollToTheSelection();
            ckEditor.editing.view.focus();
            return;
        }

        const tinyMce = findTinyMce(textarea);
        if (tinyMce) {
            tinyMce.undoManager.transact(() => tinyMce.setContent(tinyMce.getContent() + content));
            tinyMce.focus();
            tinyMce.selection.select(tinyMce.getBody(), true);
            tinyMce.selection.collapse(false);
            return;
        }

        const existing = textarea.value.trimEnd();
        textarea.value = existing === '' ? content : `${existing}\n\n${content}`;
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
        textarea.dispatchEvent(new Event('change', { bubbles: true }));
        textarea.focus();
    };

    document.addEventListener('DOMContentLoaded', () => {
        const picker = document.getElementById('orderCommentTemplates');
        const textarea = document.getElementById('comments');
        if (!picker || !textarea) {
            return;
        }

        // Zen Cart offers no place above the comments field, where choosing a template comes first.
        textarea.closest('.form-group').before(picker);

        const select = document.getElementById('orderCommentTemplate');
        const button = document.getElementById('orderCommentTemplateInsert');
        if (!select || !button) {
            return;
        }
        const contents = JSON.parse(document.getElementById('orderCommentTemplateContents').textContent);

        const updateButton = () => {
            button.disabled = select.value === '';
        };
        select.addEventListener('change', updateButton);
        updateButton();

        button.addEventListener('click', () => {
            insert(textarea, contents[select.value]);
            select.value = '';
            updateButton();
        });
    });
})();
