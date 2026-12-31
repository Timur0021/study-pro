@if (session('success'))
    <div class="modal-overlay" id="successModal">
        <div class="modal-card">
            <div class="modal-icon">
                <i data-lucide="check-circle"></i>
            </div>

            <h2>Операцію успішно виконано</h2>

            <p>{{ session('success') }}</p>

            <div class="modal-actions">
                <button type="button" class="button button-primary" data-success-close>
                    Зрозуміло
                </button>
            </div>
        </div>
    </div>
@endif
