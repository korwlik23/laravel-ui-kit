<script>
    document.addEventListener('alpine:init', () => {
        const fill = (template, vars) => String(template).replace(/:(\w+)/g, (match, key) => (key in vars ? String(vars[key]) : match));

        window.Alpine.data('uiCarousel', (config) => ({
            vertical: config.vertical,
            labels: config.labels,
            index: 0,
            count: 0,

            init() {
                const items = [...this.$refs.track.children];
                this.count = items.length;
                items.forEach((item, i) => {
                    item.setAttribute('aria-label', fill(this.labels.slide, { current: i + 1, total: this.count }));
                });
            },

            show(i) {
                if (i < 0 || i >= this.count) return;
                const track = this.$refs.track;
                const item = track.children[i];
                const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
                track.scrollTo(this.vertical
                    ? { top: item.offsetTop, behavior }
                    : { left: item.offsetLeft, behavior });
                this.index = i;
            },

            prev() {
                this.show(this.index - 1);
            },

            next() {
                this.show(this.index + 1);
            },

            // Keeps the index in step with manual scrolling, swiping and snapping.
            sync() {
                const track = this.$refs.track;
                const position = this.vertical ? track.scrollTop : track.scrollLeft;
                let nearest = 0;
                let distance = Infinity;
                [...track.children].forEach((item, i) => {
                    const gap = Math.abs((this.vertical ? item.offsetTop : item.offsetLeft) - position);
                    if (gap < distance) {
                        distance = gap;
                        nearest = i;
                    }
                });
                this.index = nearest;
            },

            onKey(event) {
                const back = this.vertical ? 'ArrowUp' : 'ArrowLeft';
                const forward = this.vertical ? 'ArrowDown' : 'ArrowRight';
                if (event.key === back) {
                    event.preventDefault();
                    this.prev();
                } else if (event.key === forward) {
                    event.preventDefault();
                    this.next();
                }
            },
        }));
    });
</script>
