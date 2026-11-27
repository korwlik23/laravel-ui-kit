<div data-slot="message-scroller"
     x-data="{
         atBottom: true,
         showJump: false,
         measure() {
             const v = this.$refs.viewport;
             this.atBottom = v.scrollHeight - v.scrollTop - v.clientHeight < 40;
             this.showJump = !this.atBottom;
         },
         toLatest(smooth) {
             const v = this.$refs.viewport;
             v.scrollTo({ top: v.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
             this.atBottom = true;
             this.showJump = false;
         },
         follow() {
             if (this.atBottom) {
                 this.$refs.viewport.scrollTop = this.$refs.viewport.scrollHeight;
             }
         },
     }"
     x-init="
         toLatest(false);
         new MutationObserver(() => follow()).observe($refs.content, { childList: true, subtree: true, characterData: true });
         new ResizeObserver(() => follow()).observe($refs.viewport);
     "
     {{ $attributes->class(['relative flex min-h-0 flex-col']) }}>
    <div x-ref="viewport"
         x-on:scroll="measure()"
         tabindex="0"
         role="region"
         aria-label="{{ __('ui-kit::ui.ui_chat_log') }}"
         data-slot="message-scroller-viewport"
         class="min-h-0 flex-1 overflow-y-auto overscroll-contain rounded-md outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50">
        {{ $slot }}
    </div>
    <x-ui.message-scroller-button />
</div>
