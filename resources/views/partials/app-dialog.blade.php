<style>
    #appDialog {
        position: fixed;
        inset: 0;
        box-sizing: border-box;
        width: min(420px, calc(100vw - 32px));
        max-height: min(90vh, 640px);
        margin: auto;
        padding: 0;
        overflow: auto;
        color: var(--text-900, var(--ink, #24324b));
        background: var(--surface, #fff);
        border: 1px solid var(--line, #dfe3ec);
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(20, 34, 64, .25);
        animation: appDialogIn .16s ease-out;
    }

    #appDialog::backdrop { background: rgba(18, 27, 44, .56); }
    @keyframes appDialogIn {
        from { opacity: 0; transform: translateY(8px) scale(.985); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .app-dialog-content { padding: 20px; }
    .app-dialog-head {
        margin: 0 0 10px;
        color: var(--text-900, var(--ink, #24324b));
        font-size: 17px;
        font-weight: 700;
        text-align: center;
    }
    .app-dialog-message {
        margin: 0;
        padding: 0 0 18px;
        color: var(--text-600, var(--muted, #65728a));
        font-size: 13px;
        line-height: 1.55;
        text-align: center;
        white-space: pre-line;
    }
    .app-dialog-input {
        display: block;
        width: 100%;
        margin: 0 0 18px;
        padding: 10px 12px;
        color: var(--text-900, var(--ink, #24324b));
        background: var(--surface, #fff);
        border: 1px solid var(--line, #dfe3ec);
        border-radius: 5px;
        font: inherit;
    }
    .app-dialog-input[hidden] { display: none; }
    .app-dialog-input:focus { outline: 2px solid rgba(106, 132, 194, .2); border-color: var(--blue-500, #526fb0); }
    .app-dialog-actions { display: flex; justify-content: center; gap: 8px; }
    .app-dialog-actions button {
        min-width: 88px;
        min-height: 38px;
        padding: 9px 13px;
        color: var(--text-900, var(--ink, #34425b));
        background: var(--surface, #fff);
        border: 1px solid var(--line, #dfe3ec);
        border-radius: 4px;
        font: inherit;
        font-size: 12.5px;
        font-weight: 650;
        cursor: pointer;
    }
    .app-dialog-actions button:focus-visible { outline: 3px solid rgba(112, 136, 200, .55); outline-offset: 2px; }
    .app-dialog-actions .app-dialog-primary {
        color: #fff;
        background: var(--blue-500, var(--purple, #74639c));
        border-color: var(--blue-500, var(--purple, #74639c));
    }
    @media (max-width: 420px) {
        .app-dialog-content { padding: 18px; }
        .app-dialog-actions { flex-direction: column-reverse; }
        .app-dialog-actions button { width: 100%; }
    }
</style>

<dialog id="appDialog" aria-labelledby="appDialogTitle" aria-describedby="appDialogMessage">
    <div class="app-dialog-content">
        <h2 class="app-dialog-head" id="appDialogTitle"></h2>
        <p class="app-dialog-message" id="appDialogMessage"></p>
        <input class="app-dialog-input" id="appDialogInput" type="text" hidden>
        <div class="app-dialog-actions">
            <button type="button" id="appDialogCancel">Annuler</button>
            <button type="button" class="app-dialog-primary" id="appDialogConfirm">Confirmer</button>
        </div>
    </div>
</dialog>

<script>
    (function () {
        const dialog = document.getElementById('appDialog');
        if (!dialog) return;

        const title = document.getElementById('appDialogTitle');
        const message = document.getElementById('appDialogMessage');
        const input = document.getElementById('appDialogInput');
        const cancel = document.getElementById('appDialogCancel');
        const confirm = document.getElementById('appDialogConfirm');
        const translate = function (text) {
            return typeof window.translateFiscalTrack === 'function'
                ? window.translateFiscalTrack(String(text))
                : String(text);
        };

        window.appDialog = function (kind, text, initialValue, confirmLabel) {
            const isPrompt = kind === 'prompt';
            title.textContent = translate(isPrompt ? 'Saisie requise' : 'Confirmation');
            message.textContent = translate(text);
            input.hidden = !isPrompt;
            input.value = initialValue == null ? '' : initialValue;
            cancel.textContent = translate('Annuler');
            confirm.textContent = translate(confirmLabel || (isPrompt ? 'Valider' : 'Confirmer'));

            return new Promise(function (resolve) {
                let settled = false;
                const finish = function (accepted) {
                    if (settled) return;
                    settled = true;
                    cancel.removeEventListener('click', onCancel);
                    confirm.removeEventListener('click', onConfirm);
                    dialog.removeEventListener('close', onClose);
                    dialog.removeEventListener('click', onBackdrop);
                    document.removeEventListener('keydown', onKeydown);
                    if (dialog.open) dialog.close();
                    resolve(isPrompt ? (accepted ? input.value : null) : accepted);
                };
                const onCancel = function () { finish(false); };
                const onConfirm = function () { finish(true); };
                const onClose = function () { finish(dialog.returnValue === 'confirm'); };
                const onBackdrop = function (event) {
                    if (event.target === dialog) finish(false);
                };
                const onKeydown = function (event) {
                    if (isPrompt && event.key === 'Enter') {
                        event.preventDefault();
                        finish(true);
                    }
                };

                cancel.addEventListener('click', onCancel);
                confirm.addEventListener('click', onConfirm);
                dialog.addEventListener('close', onClose);
                dialog.addEventListener('click', onBackdrop);
                document.addEventListener('keydown', onKeydown);
                dialog.showModal();
                (isPrompt ? input : cancel).focus();
            });
        };
        window.appConfirm = function (text, confirmLabel) {
            return window.appDialog('confirm', text, null, confirmLabel);
        };
        window.appPrompt = function (text, value) {
            return window.appDialog('prompt', text, value);
        };

        const bindLogoutForms = function () {
            document.querySelectorAll('form[data-logout-confirm]').forEach(function (form) {
                form.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    if (await window.appConfirm('Voulez-vous vraiment vous déconnecter ?', 'Se déconnecter')) {
                        if (typeof window.showGlobalLoading === 'function') {
                            window.showGlobalLoading('Déconnexion en cours…');
                        }
                        form.submit();
                    }
                });
            });
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindLogoutForms, { once: true });
        } else {
            bindLogoutForms();
        }
    })();
</script>
