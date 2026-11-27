<script>
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('uiResizable', (config) => ({
            orientation: config.orientation,
            sizes: [],
            minSizes: [],

            init() {
                const panels = this.panels();
                this.minSizes = panels.map((panel) => Number(panel.dataset.minSize ?? 0));
                const fixed = panels.map((panel) => (panel.dataset.defaultSize === undefined ? null : Number(panel.dataset.defaultSize)));
                const used = fixed.reduce((total, size) => (size === null ? total : total + size), 0);
                const open = fixed.filter((size) => size === null).length;
                this.sizes = fixed.map((size) => (size === null ? (100 - used) / open : size));
            },

            panels() {
                return [...this.$root.children].filter((el) => el.dataset.slot === 'resizable-panel');
            },

            // Handle k sits between panel k and panel k + 1.
            handleIndex(handle) {
                return this.panels().filter((panel) => panel.compareDocumentPosition(handle) & Node.DOCUMENT_POSITION_FOLLOWING).length - 1;
            },

            sizeOf(panel) {
                return this.sizes[this.panels().indexOf(panel)] ?? 0;
            },

            valueOf(handle) {
                return Math.round(this.sizes[this.handleIndex(handle)] ?? 0);
            },

            // Moves the boundary between panels index and index + 1 by delta percent, respecting min sizes.
            adjust(index, base, delta) {
                const a = base[index];
                const b = base[index + 1];
                if (a === undefined || b === undefined) return;
                const minA = this.minSizes[index] ?? 0;
                const minB = this.minSizes[index + 1] ?? 0;
                const change = Math.min(Math.max(delta, minA - a), b - minB);
                const next = [...base];
                next[index] = a + change;
                next[index + 1] = b - change;
                this.sizes = next;
            },

            startDrag(event, handle) {
                if (event.button !== 0) return;
                const horizontal = this.orientation === 'horizontal';
                const size = horizontal ? this.$root.clientWidth : this.$root.clientHeight;
                if (size <= 0) return;
                event.preventDefault();

                const index = this.handleIndex(handle);
                const start = horizontal ? event.clientX : event.clientY;
                const base = [...this.sizes];
                handle.setPointerCapture(event.pointerId);

                const move = (e) => this.adjust(index, base, ((horizontal ? e.clientX : e.clientY) - start) / size * 100);
                const stop = () => {
                    handle.removeEventListener('pointermove', move);
                    handle.removeEventListener('pointerup', stop);
                    handle.removeEventListener('pointercancel', stop);
                };
                handle.addEventListener('pointermove', move);
                handle.addEventListener('pointerup', stop);
                handle.addEventListener('pointercancel', stop);
            },

            onKey(event, handle) {
                const horizontal = this.orientation === 'horizontal';
                const grow = horizontal ? 'ArrowRight' : 'ArrowDown';
                const shrink = horizontal ? 'ArrowLeft' : 'ArrowUp';
                if (event.key !== grow && event.key !== shrink) return;
                event.preventDefault();
                const step = event.shiftKey ? 10 : 5;
                this.adjust(this.handleIndex(handle), [...this.sizes], event.key === grow ? step : -step);
            },
        }));
    });
</script>
