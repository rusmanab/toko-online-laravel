export default function initStepper(selector) {
    const stepperEl = document.querySelector(selector);
    if (!stepperEl || typeof KTStepper === 'undefined') return null;

    return new KTStepper(stepperEl); // gunakan global KTStepper
}