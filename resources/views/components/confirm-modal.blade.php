<div x-data="{
        open: false,
        title: '',
        message: '',
        actionUrl: '',
        confirmLabel: 'Hapus Data',
        submitting: false,
        lastTrigger: null,
        close() {
            if (this.submitting) return;
            this.open = false;
            this.$nextTick(() => this.lastTrigger?.focus());
        },
        trapFocus(event) {
            const focusables = this.$refs.dialog.querySelectorAll('button:not([disabled]), a[href], input:not([type=hidden]):not([disabled])');
            if (!focusables.length) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
     }"
     @open-confirm.window="
        lastTrigger = document.activeElement;
        submitting = false;
        open = true;
        title = $event.detail.title;
        message = $event.detail.message;
        actionUrl = $event.detail.actionUrl;
        confirmLabel = $event.detail.confirmLabel || 'Hapus Data';
        $nextTick(() => $refs.cancelBtn?.focus());
     "
     x-show="open"
     x-cloak
     @keydown.escape.window="if (open) close()"
     @keydown.tab="trapFocus($event)"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
     role="dialog"
     aria-modal="true"
     aria-labelledby="confirm-modal-title"
     aria-describedby="confirm-modal-message">
    <div x-ref="dialog" @click.away="close()" class="bg-white rounded-2xl border border-slate-200 shadow-lg max-w-md w-full p-6 space-y-4">
        <h3 id="confirm-modal-title" class="text-lg font-semibold text-slate-900" x-text="title"></h3>
        <p id="confirm-modal-message" class="text-sm text-slate-600 leading-relaxed" x-text="message"></p>
        <div class="flex items-center justify-end gap-3 pt-2">
            <x-button variant="secondary" type="button" x-ref="cancelBtn" @click="close()" x-bind:disabled="submitting">Batal</x-button>
            <form :action="actionUrl" method="POST" @submit="submitting = true" @pageshow.window="submitting = false">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit" x-bind:disabled="submitting" x-bind:aria-busy="submitting.toString()"
                          x-text="submitting ? 'Memproses...' : confirmLabel"></x-button>
            </form>
        </div>
    </div>
</div>
