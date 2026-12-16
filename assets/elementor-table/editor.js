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
                    'mousedown [data-format]': 'keepSelection',
                    'click [data-format]': 'formatText',
                    'click .xw-table-image-choose': 'chooseImage',
                    'click .xw-table-image-remove': 'removeImage'
                };
            },

            applySavedValue() {
                const field = this.el.querySelector('.xw-table-text-input');
                if (!field) return;
                field.replaceChildren();
                loadText(String(this.getControlValue() ?? ''), field);
                this.range = null;
                this.updateButtons(false);
                this.updateImage();
            },

            onReady() {
                if (this.model.get('show_image') && !this.imageListening) {
                    this.listenTo(this.container.settings, 'change:image change:external:image', this.updateImage);
                    this.imageListening = true;
                }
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
                this.imageFrame?.remove();
            },

            updateButtons(hasSelection) {
                this.el.querySelectorAll('[data-format]').forEach(button => {
                    button.setAttribute('aria-pressed', String(hasSelection && document.queryCommandState(button.dataset.format)));
                });
            },

            updateImage() {
                const button = this.el.querySelector('.xw-table-image-choose');
                if (!button) return;
                const image = this.container.settings.get('image');
                const preview = this.el.querySelector('.xw-table-image-preview');
                const thumbnail = preview.querySelector('img');
                const url = image?.url;
                preview.hidden = !url;
                if (url) thumbnail.src = url;
                else thumbnail.removeAttribute('src');
                const label = url ? button.dataset.replace : button.dataset.add;
                button.setAttribute('aria-label', label);
                button.title = label;
            },

            chooseImage(event) {
                const button = event.currentTarget;
                const media = window.wp.media;
                if (!this.imageFrame) {
                    this.imageFrame = media({
                        title: button.dataset.add,
                        button: { text: button.dataset.insert },
                        library: { type: 'image' },
                        multiple: false
                    });
                    this.imageFrame.on('open', () => {
                        const id = this.container.settings.get('image')?.id;
                        const selection = this.imageFrame.state().get('selection');
                        selection.reset(id ? [media.attachment(id)] : []);
                    });
                    this.imageFrame.on('select', () => {
                        const image = this.imageFrame.state().get('selection').first()?.toJSON();
                        if (image?.id && image.url) this.setImage({ id: image.id, url: image.url });
                    });
                }
                this.imageFrame.open();
            },

            removeImage() {
                this.setImage({ id: '', url: '' });
                this.el.querySelector('.xw-table-image-choose')?.focus();
            },

            setImage(image) {
                window.$e.run('document/elements/settings', {
                    container: this.options.container,
                    settings: { image }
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
