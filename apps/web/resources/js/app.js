import { Html5Qrcode, Html5QrcodeScanner } from 'html5-qrcode';
import jsQR from 'jsqr';

window.Html5Qrcode = Html5Qrcode;
window.Html5QrcodeScanner = Html5QrcodeScanner;
window.jsQR = jsQR;

/**
 * Universal multi-tiered QR code decoder from Image/File
 * Supports modern smartphone camera photos (12MP - 48MP) on iOS & Android
 */
window.decodeQrFromImage = async function (file) {
    if (!file) throw new Error('No file provided');

    // Tier 1: Hardware-accelerated BarcodeDetector (iOS Safari 17+, Android Chrome)
    if ('BarcodeDetector' in window) {
        try {
            const formats = await window.BarcodeDetector.getSupportedFormats();
            if (formats && formats.includes('qr_code')) {
                const detector = new window.BarcodeDetector({ formats: ['qr_code'] });
                // Try with createImageBitmap
                let source = null;
                if ('createImageBitmap' in window) {
                    try {
                        source = await createImageBitmap(file);
                    } catch (e) {}
                }
                if (!source) {
                    source = await loadImageFromFile(file);
                }
                const barcodes = await detector.detect(source);
                if (barcodes && barcodes.length > 0 && barcodes[0].rawValue) {
                    return barcodes[0].rawValue;
                }
            }
        } catch (e) {
            console.warn('Native BarcodeDetector pass failed, continuing to multi-scale software pipeline:', e);
        }
    }

    // Tier 2: Load Image for Canvas & jsQR
    const img = await loadImageFromFile(file);

    // Tier 3: Multi-resolution scanning
    // Phone cameras produce massive 4000x3000 images where QR finder patterns are too tiny.
    // Rescaling to scan-optimized bounding boxes (1200, 800, 1600, 600) makes detection rock-solid.
    const resolutions = [1200, 800, 1600, 600];
    for (const maxDim of resolutions) {
        const text = scanImageWithJsQr(img, maxDim, false);
        if (text) return text;
    }

    // Tier 4: Center-crop scan (when user holds ticket in the center frame)
    const croppedText = scanCenterCropWithJsQr(img, 1000);
    if (croppedText) return croppedText;

    // Tier 5: High-contrast binarization pass (for glare on screens or dim lighting)
    const contrastText = scanImageWithJsQr(img, 1000, true);
    if (contrastText) return contrastText;

    // Tier 6: Html5Qrcode scanFile fallback
    if (window.Html5Qrcode) {
        try {
            const tempDiv = document.createElement('div');
            tempDiv.id = 'temp-qr-decoding-region-' + Date.now();
            tempDiv.style.display = 'none';
            document.body.appendChild(tempDiv);
            const scanner = new window.Html5Qrcode(tempDiv.id, { verbose: false });
            const text = await scanner.scanFile(file, false);
            scanner.clear();
            tempDiv.remove();
            if (text) return text;
        } catch (e) {}
    }

    throw new Error('No QR code detected in the photo');
};

function loadImageFromFile(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('Failed to load image file'));
            img.src = e.target.result;
        };
        reader.onerror = () => reject(new Error('Failed to read file'));
        reader.readAsDataURL(file);
    });
}

function scanImageWithJsQr(img, maxDimension, enhanceContrast) {
    if (!window.jsQR) return null;

    let width = img.naturalWidth || img.width;
    let height = img.naturalHeight || img.height;

    if (width <= 0 || height <= 0) return null;

    if (width > maxDimension || height > maxDimension) {
        if (width > height) {
            height = Math.round((height * maxDimension) / width);
            width = maxDimension;
        } else {
            width = Math.round((width * maxDimension) / height);
            height = maxDimension;
        }
    }

    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    if (!ctx) return null;

    ctx.drawImage(img, 0, 0, width, height);
    const imgData = ctx.getImageData(0, 0, width, height);

    if (enhanceContrast) {
        const d = imgData.data;
        for (let i = 0; i < d.length; i += 4) {
            const gray = (d[i] * 0.299 + d[i + 1] * 0.587 + d[i + 2] * 0.114);
            const highContrast = gray > 128 ? Math.min(255, gray * 1.3) : Math.max(0, gray * 0.7);
            d[i] = highContrast;
            d[i + 1] = highContrast;
            d[i + 2] = highContrast;
        }
    }

    const code = window.jsQR(imgData.data, width, height, {
        inversionAttempts: 'attemptBoth',
    });

    return code ? code.data : null;
}

function scanCenterCropWithJsQr(img, targetDim) {
    if (!window.jsQR) return null;

    const naturalWidth = img.naturalWidth || img.width;
    const naturalHeight = img.naturalHeight || img.height;

    if (naturalWidth <= 0 || naturalHeight <= 0) return null;

    const cropWidth = Math.round(naturalWidth * 0.7);
    const cropHeight = Math.round(naturalHeight * 0.7);
    const startX = Math.round((naturalWidth - cropWidth) / 2);
    const startY = Math.round((naturalHeight - cropHeight) / 2);

    let outWidth = cropWidth;
    let outHeight = cropHeight;
    if (outWidth > targetDim || outHeight > targetDim) {
        if (outWidth > outHeight) {
            outHeight = Math.round((outHeight * targetDim) / outWidth);
            outWidth = targetDim;
        } else {
            outWidth = Math.round((outWidth * targetDim) / outHeight);
            outHeight = targetDim;
        }
    }

    const canvas = document.createElement('canvas');
    canvas.width = outWidth;
    canvas.height = outHeight;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    if (!ctx) return null;

    ctx.drawImage(img, startX, startY, cropWidth, cropHeight, 0, 0, outWidth, outHeight);
    const imgData = ctx.getImageData(0, 0, outWidth, outHeight);

    const code = window.jsQR(imgData.data, outWidth, outHeight, {
        inversionAttempts: 'attemptBoth',
    });

    return code ? code.data : null;
}
