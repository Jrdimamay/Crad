<div 
    x-data="{ show: false, message: '', type: 'success' }"
    x-show="show"
    x-text="message"
    x-transition
    :class="{
        'bg-green-500': type === 'success',
        'bg-red-500': type === 'error',
        'bg-yellow-500': type === 'warning'
    }"
    class="fixed top-5 right-5 text-white px-4 py-2 rounded-lg shadow-lg z-50"
    x-cloak
    @notify.window="
        message = $event.detail.message;
        type = $event.detail.type ?? 'success';
        show = true;
        setTimeout(() => show = false, 3000);
    "
>
</div>
