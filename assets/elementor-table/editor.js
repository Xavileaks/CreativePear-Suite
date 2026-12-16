(() => {
    const prefix = 'xw-table-rich-v1:';
    const inlineTags = { B: 'b', STRONG: 'b', I: 'i', EM: 'i', U: 'u' };

    // Figma can include its clipboard data even in the plain-text payload.
    const figmaClipboardSpan = /(?:<|&(?:amp;)*lt;)span\s+data-(?:metadata|buffer)\s*=\s*(?:"|'|&(?:amp;)*(?:quot|#0?39|#34);)(?:<|&(?:amp;)*lt;)!--\((figmeta|figma)\)[A-Za-z0-9+/=\s]*\(\/\1\)--(?:>|&(?:amp;)*gt;)(?:"|'|&(?:amp;)*(?:quot|#0?39|#34);)(?:>|&(?:amp;)*gt;)\s*(?:<|&(?:amp;)*lt;)\/span\s*(?:>|&(?:amp;)*gt;)/gi;
    const stripFigmaClipboard = text => text.replace(figmaClipboardSpan, '');

    function copyText(source, target) {
        for (const node of source.childNodes) {
            if (node.nodeType === Node.TEXT_NODE) {
                target.append(document.createTextNode(node.data));
                continue;
            }
            const tag = inlineTags[node.nodeName];
            if (tag) {
                const formatted = document.createElement(tag);
                copyText(node, formatted);
                if (formatted.hasChildNodes()) target.append(formatted);
            } else if (node.nodeName === 'BR') {
                if (node.nextSibling || node.previousSibling) target.append(document.createElement('br'));
            } else if (node.nodeName === 'DIV' || node.nodeName === 'P') {
                if (node.previousSibling && node.previousSibling.nodeName !== 'BR') {
                    target.append(document.createElement('br'));
                }
                copyText(node, target);
                if (node.nextSibling && !['DIV', 'P', 'BR'].includes(node.nextSibling.nodeName)) {
                    target.append(document.createElement('br'));
                }
            } else if (node.nodeName === 'SPAN') {
                copyText(node, target);
            }
        }
    }

    function loadText(value, target) {
        value = stripFigmaClipboard(value);
        if (!value.startsWith(prefix)) {
            target.textContent = value;
            return;
        }
        const template = document.createElement('template');
        template.innerHTML = value.slice(prefix.length);
        copyText(template.content, target);
    }

    function plainText(source) {
        source.querySelectorAll('br').forEach(line => line.replaceWith('\n'));
        return source.textContent;
    }

    window.xwTableEditorTitle = value => {
        const text = document.createElement('div');
        loadText(String(value ?? ''), text);
        return plainText(text).trim();
    };

    function registerTextControl() {
        const editor = window.elementor;
        const BaseData = editor?.modules?.controls?.BaseData;
        if (!BaseData || typeof editor.addControlView !== 'function') return false;

        editor.addControlView('xw_table_text', BaseData.extend({
            events() {
                return {
                    'input .xw-table-text-input': 'saveText',
                    'compositionend .xw-table-text-input': 'saveText',
                    'paste .xw-table-text-input': 'pasteText',
                    'drop .xw-table-text-input': 'pasteText',
                    'mousedown .xw-table-text-button': 'keepSelection',
                    'click .xw-table-text-button': 'formatText'
                };
            },

            applySavedValue() {
                const field = this.el.querySelector('.xw-table-text-input');
                if (!field) return;
                field.replaceChildren();
                loadText(String(this.getControlValue() ?? ''), field);
                this.range = null;
                this.updateButtons(false);
            },

            onReady() {
                if (this.model.get('show_formatting') === false || this.selectionChanged) return;
                this.selectionChanged = () => {
                    const selection = document.getSelection();
                    const field = this.el.querySelector('.xw-table-text-input');
                    if (field && selection.rangeCount && field.contains(selection.getRangeAt(0).commonAncestorContainer)) {
                        this.range = selection.getRangeAt(0).cloneRange();
                        this.updateButtons(true);
                    }
                };
                document.addEventListener('selectionchange', this.selectionChanged);
            },

            onBeforeDestroy() {
                document.removeEventListener('selectionchange', this.selectionChanged);
            },

            updateButtons(hasSelection) {
                this.el.querySelectorAll('.xw-table-text-button').forEach(button => {
                    button.setAttribute('aria-pressed', String(hasSelection && document.queryCommandState(button.dataset.format)));
                });
            },

            keepSelection(event) {
                event.preventDefault();
                this.selectionChanged();
            },

            formatText(event) {
                const field = this.el.querySelector('.xw-table-text-input');
                const range = this.range;
                field.focus();
                if (range && field.contains(range.commonAncestorContainer)) {
                    const selection = document.getSelection();
                    selection.removeAllRanges();
                    selection.addRange(range);
                }
                document.execCommand('styleWithCSS', false, false);
                document.execCommand(event.currentTarget.dataset.format);
                this.saveText();
                this.selectionChanged();
            },

            pasteText(event) {
                event.preventDefault();
                const transfer = event.originalEvent.clipboardData || event.originalEvent.dataTransfer;
                if (!transfer) return;

                const raw = transfer.getData('text/plain');
                let text = stripFigmaClipboard(raw);
                if ((!raw || text !== raw) && !text.trim()) {
                    const template = document.createElement('template');
                    template.innerHTML = stripFigmaClipboard(transfer.getData('text/html'));
                    const visible = document.createElement('div');
                    copyText(template.content, visible);
                    text = plainText(visible);
                }
                if (text) document.execCommand('insertText', false, text);
            },

            saveText(event) {
                if (event?.originalEvent?.isComposing) return;
                const field = this.el.querySelector('.xw-table-text-input');
                const snapshot = document.createElement('div');
                copyText(field, snapshot);
                const value = snapshot.querySelector('b, i, u')
                    ? prefix + snapshot.innerHTML
                    : plainText(snapshot);
                if (value !== this.getControlValue()) this.setValue(value);
            }
        }));
        return true;
    }

    // The editor script is a dependency. Register before its panel creates a view.
    if (!registerTextControl()) {
        const editorWindow = window.jQuery(window);
        const editorEvents = 'elementor:loaded.xwTableText elementor:init.xwTableText';
        editorWindow.on(editorEvents, () => {
            if (registerTextControl()) editorWindow.off(editorEvents);
        });
    }
})();
