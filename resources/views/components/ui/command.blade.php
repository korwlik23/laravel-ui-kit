@once
<script>
    window.uiCommand = function () {
        return {
            active: 0,
            uid: 'cmd-' + Math.random().toString(36).slice(2, 8),
            init() {
                const list = this.$root.querySelector('[role="listbox"]');
                if (list) list.id = this.uid + "-list";
                if (list && this.input()) this.input().setAttribute("aria-controls", list.id);
                this.items().forEach((el, i) => { el.id = this.uid + '-' + i; });
                this.mark();
            },
            input() { return this.$root.querySelector('input[role="combobox"]'); },
            items() { return Array.from(this.$root.querySelectorAll('[data-command-item]')); },
            visible() { return this.items().filter((el) => !el.hidden); },
            filter(text) {
                const query = text.trim().toLowerCase();
                this.items().forEach((el) => {
                    el.hidden = query !== '' && !el.textContent.toLowerCase().includes(query);
                });
                this.$root.querySelectorAll('[data-command-group]').forEach((group) => {
                    group.hidden = !group.querySelector('[data-command-item]:not([hidden])');
                });
                const empty = this.$root.querySelector("[data-command-empty]");
                if (empty) empty.hidden = this.visible().length > 0;
                this.active = 0;
                this.mark();
            },
            move(step) {
                const count = this.visible().length;
                if (count) {
                    this.active = (this.active + step + count) % count;
                    this.mark();
                }
            },
            hover(el) {
                const index = this.visible().indexOf(el);
                if (index >= 0) {
                    this.active = index;
                    this.mark();
                }
            },
            mark() {
                const current = this.visible()[this.active];
                this.items().forEach((el) => {
                    el.dataset.active = 'false';
                    el.setAttribute('aria-selected', 'false');
                });
                if (current) {
                    current.dataset.active = 'true';
                    current.setAttribute('aria-selected', 'true');
                    current.scrollIntoView({ block: 'nearest' });
                    this.input().setAttribute('aria-activedescendant', current.id);
                } else {
                    this.input().removeAttribute('aria-activedescendant');
                }
            },
            keydown(event) {
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    this.move(event.key === 'ArrowDown' ? 1 : -1);
                }
                if (event.key === 'Enter') {
                    const current = this.visible()[this.active];
                    if (current) {
                        event.preventDefault();
                        this.select(current);
                    }
                }
            },
            select(el) { this.$dispatch('command-select', { value: el.dataset.value }); },
        };
    };
</script>
@endonce

<div data-slot="command" x-data="uiCommand()" x-on:keydown="keydown($event)" {{ $attributes->merge(['class' => 'flex h-full w-full flex-col overflow-hidden rounded-md bg-popover text-popover-foreground']) }}>
    {{ $slot }}
</div>
