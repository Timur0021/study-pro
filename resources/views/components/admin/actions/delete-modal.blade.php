<div class="modal-overlay" id="deleteModal">
    <div class="modal-card">
        <div class="modal-icon">
            <i data-lucide="alert-triangle"></i>
        </div>

        <h2>Підтвердження видалення</h2>

        <p>
            {{ $message ?? 'Ви впевнені, що хочете видалити цей запис?' }}
            <br>
            <strong>Цю дію неможливо буде скасувати.</strong>
        </p>

        <div class="modal-actions">
            <button type="button" class="button button-secondary" data-delete-cancel>
                Скасувати
            </button>

            <button type="button" class="button button-danger" data-delete-confirm>
                <i data-lucide="trash-2"></i>
                Видалити
            </button>
        </div>
    </div>
</div>
