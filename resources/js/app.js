import './bootstrap';
import QRCode from 'qrcode';

const renderTotpQrCode = () => {
    const container = document.querySelector('#qrcode');
    if (!container || !container.dataset.otpauth) return;

    const canvas = document.createElement('canvas');
    container.replaceChildren(canvas);

    QRCode.toCanvas(canvas, container.dataset.otpauth, {
        width: 220,
        margin: 3,
        errorCorrectionLevel: 'M',
        color: { dark: '#102a43', light: '#ffffff' },
    }).catch(() => {
        container.innerHTML = '<p class="qr-error">Impossible de générer le QR code. Utilisez la clé manuelle ci-dessous.</p>';
    });
};

const installPasswordToggles = () => {
    document.querySelectorAll('input[type="password"]').forEach((input) => {
        if (input.dataset.toggleReady) return;
        input.dataset.toggleReady = 'true';
        const wrapper = document.createElement('span');
        wrapper.className = 'password-toggle-wrap';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'password-toggle';
        button.textContent = 'Afficher';
        button.setAttribute('aria-label', 'Afficher le mot de passe');
        button.addEventListener('click', () => {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Masquer' : 'Afficher';
            button.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            input.focus();
        });
        wrapper.appendChild(button);
    });
};

document.addEventListener('DOMContentLoaded', () => {
    renderTotpQrCode();
    installPasswordToggles();
});
