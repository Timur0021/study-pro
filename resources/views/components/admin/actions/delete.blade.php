<form
    action="{{ $action }}"
    method="POST"
    class="delete-form"
>
    @csrf
    @method('DELETE')

    <button
        type="button"
        class="action-item action-danger"
        data-delete-trigger
    >
        <i data-lucide="trash-2"></i>
        <span>Видалити</span>
    </button>
</form>
