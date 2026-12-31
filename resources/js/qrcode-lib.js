import QRCode from 'qrcode';

window.QRCode = QRCode;
window.dispatchEvent(new Event('qrcode:ready'));
