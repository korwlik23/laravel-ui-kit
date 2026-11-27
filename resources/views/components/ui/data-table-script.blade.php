<script>
    document.addEventListener('alpine:init', () => {
        const fill = (template, vars) => String(template).replace(/:(\w+)/g, (match, key) => (key in vars ? String(vars[key]) : match));
        const compare = (a, b) => {
            const x = a ?? '';
            const y = b ?? '';
            if (x !== '' && y !== '' && !Number.isNaN(Number(x)) && !Number.isNaN(Number(y))) {
                return Number(x) - Number(y);
            }
            return String(x).localeCompare(String(y), undefined, { numeric: true, sensitivity: 'base' });
        };

        window.Alpine.data('uiDataTable', (config) => ({
            rowCount: config.rowCount,
            pageSize: config.pageSize,
            labels: config.labels,
            query: '',
            sortKey: null,
            sortDir: 'asc',
            page: 1,
            pageCount: 1,
            matched: config.rowCount,
            filteredIndexes: [],
            selected: [],

            init() {
                this.render();
            },

            get rangeFrom() {
                return this.matched ? (this.page - 1) * this.pageSize + 1 : 0;
            },

            get rangeTo() {
                return Math.min(this.page * this.pageSize, this.matched);
            },

            fmt(template, vars) {
                return fill(template, vars);
            },

            // Sorting, filtering and paging reorder/hide the server-rendered rows in place.
            render() {
                const body = this.$root.querySelector('tbody');
                const empty = body.querySelector('[data-empty-row]');
                const key = this.sortKey;
                const direction = this.sortDir === 'desc' ? -1 : 1;
                const ordered = [...body.querySelectorAll('tr[data-row]')]
                    .map((row) => ({
                        row,
                        index: Number(row.dataset.index),
                        value: key ? JSON.parse(row.dataset.sort)[key] : null,
                    }))
                    .sort((a, b) => (key ? direction * compare(a.value, b.value) : a.index - b.index));
                ordered.forEach(({ row }) => body.insertBefore(row, empty));

                const q = this.query.trim().toLowerCase();
                const matches = ordered.map(({ row }) => row).filter((row) => !q || row.dataset.search.includes(q));
                this.matched = matches.length;
                this.pageCount = Math.max(1, Math.ceil(matches.length / this.pageSize));
                this.page = Math.min(this.page, this.pageCount);

                const start = (this.page - 1) * this.pageSize;
                const shown = new Set(matches.slice(start, start + this.pageSize));
                ordered.forEach(({ row }) => { row.hidden = !shown.has(row); });
                this.filteredIndexes = matches.map((row) => Number(row.dataset.index));
            },

            sortBy(key) {
                if (this.sortKey !== key) {
                    this.sortKey = key;
                    this.sortDir = 'asc';
                } else if (this.sortDir === 'asc') {
                    this.sortDir = 'desc';
                } else {
                    this.sortKey = null;
                    this.sortDir = 'asc';
                }
                this.render();
            },

            ariaSort(key) {
                if (this.sortKey !== key) return 'none';
                return this.sortDir === 'asc' ? 'ascending' : 'descending';
            },

            goTo(page) {
                this.page = Math.max(1, page);
                this.render();
            },

            allSelected() {
                return this.filteredIndexes.length > 0 && this.filteredIndexes.every((i) => this.selected.includes(i));
            },

            someSelected() {
                return this.selected.length > 0 && !this.allSelected();
            },

            toggleAll(on) {
                this.selected = on ? [...this.filteredIndexes] : [];
            },

            toggleRow(index, on) {
                this.selected = on
                    ? [...new Set([...this.selected, index])]
                    : this.selected.filter((i) => i !== index);
            },
        }));
    });
</script>
