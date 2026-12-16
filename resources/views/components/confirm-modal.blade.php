<div x-data="{ open: false, title: '', message: '', actionUrl: '', confirmLabel: 'Hapus Data' }"
     @open-confirm.window="
        open = true;
        title = $event.detail.title;
        message = $event.detail.message;
        actionUrl = $event.detail.actionUrl;
        confirmLabel = $event.detail.confirmLabel || 'Hapus Data';
     "
     x-show="open"
     x-cloak
     @keydown.escape.window="open = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
     role="dialog"
     aria-modal="true">
    <div @click.away="open = false" class="bg-white rounded-2xl border border-slate-200 shadow-lg max-w-md w-full p-6 space-y-4">
        <h3 class="text-lg font-semibold text-slate-900" x-text="title"></h3>
        <p class="text-sm text-slate-600 leading-relaxed" x-text="message"></p>
        <div class="flex items-center justify-end gap-3 pt-2">
            <x-button variant="secondary" type="button" @click="open = false">Batal</x-button>
            <form :action="actionUrl" method="POST">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="submit" x-text="confirmLabel"></x-button>
            </form>
        </div>
    </div>
</div>
