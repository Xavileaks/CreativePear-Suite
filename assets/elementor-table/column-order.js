(() => {
    const columnName = /^column_(\d+)_/;
    const gripClass = 'xw-table-column-grip';

    function setup(panel, model, elementView) {
        const view = panel.getCurrentPageView();
        if (view?.model !== model || view.xwTableColumnOrder) return;
        const collection = view.collection;
        const settings = model.get('settings');
        const originalIndexes = new Map();
        const columnIndexes = new Map();
        collection.models.forEach((control, index) => {
            originalIndexes.set(control.cid, index);
            const column = columnName.exec(control.get('name'))?.[1];
            if (column && control.get('type') === 'section') columnIndexes.set(column, index);
        });
        if (columnIndexes.size < 2) return;
        view.xwTableColumnOrder = true;

        const columns = [...columnIndexes.keys()];
        const strings = window.xwTableColumnOrder;
        const savedColumns = () => {
            const saved = String(settings.get('column_order') || '').split(',');
            return [...new Set([...saved.filter(column => columnIndexes.has(column)), ...columns])];
        };
        const activeColumns = () => {
            const visible = columns.slice(0, Number(settings.get('column_count')) || 2);
            return savedColumns().filter(column => visible.includes(column));
        };
        let dragColumn;
        let dragTarget;
        let order = [...columns];

        function decorate() {
            const visible = activeColumns();
            for (const column of visible) {
                const section = view.getControlViewByName('column_' + column + '_content')?.el;
                if (!section) continue;

                section.classList.add('xw-table-column-section');
                section.dataset.xwTableColumn = column;
                let grip = section.querySelector('.' + gripClass);
                if (!grip) {
                    grip = document.createElement('button');
                    grip.type = 'button';
                    grip.className = gripClass;
                    grip.draggable = true;
                    grip.title = strings.hint;
                    grip.setAttribute('aria-label', strings.move.replace('%s', view.getControlModel('column_' + column + '_content').get('label')));
                    grip.setAttribute('aria-keyshortcuts', 'ArrowUp ArrowDown');
                    const icon = document.createElement('i');
                    icon.className = 'eicon-drag-n-drop';
                    icon.setAttribute('aria-hidden', 'true');
                    grip.append(icon);
                    section.append(grip);
                }
                grip.hidden = visible.length < 2;
            }
        }

        const scale = collection.length + 1;
        collection.comparator = control => {
            const original = originalIndexes.get(control.cid);
            const column = columnName.exec(control.get('section') || control.get('name'))?.[1];
            const start = columnIndexes.get(column);
            if (start === undefined) return original * scale;
            const position = columns[order.indexOf(column)];
            return columnIndexes.get(position) * scale + original - start;
        };

        function applyOrder() {
            order = savedColumns();
            collection.sort({ silent: true });
            if (view.activeTab === 'content') view._renderChildren();
        }

        function move(source, target, after) {
            const visible = activeColumns();
            if (!visible.includes(source) || !visible.includes(target) || source === target) return;
            const reordered = visible.filter(column => column !== source);
            reordered.splice(reordered.indexOf(target) + Number(after), 0, source);
            if (reordered.join(',') === visible.join(',')) return;
            const nextOrder = savedColumns().map(column => visible.includes(column) ? reordered.shift() : column);
            window.$e.run('document/elements/settings', {
                container: elementView.getContainer(),
                settings: { column_order: nextOrder.join(',') }
            });
        }

        function clearTarget() {
            dragTarget?.classList.remove('xw-table-drop-before', 'xw-table-drop-after');
            dragTarget = null;
        }

        const sectionFor = target => target.closest('.xw-table-column-section');
        const afterMiddle = (event, section) => {
            const bounds = section.getBoundingClientRect();
            return event.clientY > bounds.top + bounds.height / 2;
        };

        view.el.addEventListener('click', event => {
            if (event.target.closest('.' + gripClass)) event.stopPropagation();
        }, true);
        view.el.addEventListener('keydown', event => {
            if (!event.target.closest('.' + gripClass) || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const column = sectionFor(event.target).dataset.xwTableColumn;
            const visible = activeColumns();
            const down = event.key === 'ArrowDown';
            const destination = visible[visible.indexOf(column) + (down ? 1 : -1)];
            if (destination) {
                move(column, destination, down);
                view.getControlViewByName('column_' + column + '_content')?.el.querySelector('.' + gripClass)?.focus();
            }
        });
        view.el.addEventListener('dragstart', event => {
            if (!event.target.closest('.' + gripClass)) return;
            event.stopPropagation();
            dragColumn = sectionFor(event.target).dataset.xwTableColumn;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', dragColumn);
        });
        view.el.addEventListener('dragover', event => {
            if (!dragColumn) return;
            const target = sectionFor(event.target);
            clearTarget();
            if (!target || target.dataset.xwTableColumn === dragColumn) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
            dragTarget = target;
            target.classList.add(afterMiddle(event, target) ? 'xw-table-drop-after' : 'xw-table-drop-before');
        });
        view.el.addEventListener('drop', event => {
            if (!dragColumn) return;
            const target = sectionFor(event.target);
            const source = dragColumn;
            dragColumn = null;
            clearTarget();
            if (!target) return;
            event.preventDefault();
            move(source, target.dataset.xwTableColumn, afterMiddle(event, target));
        });
        view.el.addEventListener('dragend', () => {
            dragColumn = null;
            clearTarget();
        });

        view.on('render:collection', decorate);
        view.listenTo(settings, 'change:column_order change:column_count', applyOrder);
        if (settings.get('column_order')) applyOrder();
        else decorate();
    }

    const register = () => window.elementor.hooks.addAction('panel/open_editor/widget/xw-table', setup);
    if (window.elementor?.hooks) register();
    else window.jQuery(window).one('elementor:loaded', register);
})();
