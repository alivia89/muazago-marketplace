const countdownEl = document.querySelector("#deal-countdown");

if (countdownEl) {
    const endTime = Number(countdownEl.dataset.endTime) * 1000;

    const daysEl = countdownEl.querySelector("[data-countdown-days]");
    const hoursEl = countdownEl.querySelector("[data-countdown-hours]");
    const minutesEl = countdownEl.querySelector("[data-countdown-minutes]");
    const secondsEl = countdownEl.querySelector("[data-countdown-seconds]");

    function updateCountdown() {
        const difference = Math.max(0, endTime - Date.now());

        const days = Math.floor(difference / (1000 * 60 * 60 * 24));
        const hours = Math.floor((difference / (1000 * 60 * 60)) % 24);
        const minutes = Math.floor((difference / (1000 * 60)) % 60);
        const seconds = Math.floor((difference / 1000) % 60);

        daysEl.textContent = String(days).padStart(2, "0");
        hoursEl.textContent = String(hours).padStart(2, "0");
        minutesEl.textContent = String(minutes).padStart(2, "0");
        secondsEl.textContent = String(seconds).padStart(2, "0");

        if (difference <= 0) {
            clearInterval(countdownInterval);
        }
    }

    updateCountdown();

    const countdownInterval = setInterval(updateCountdown, 1000);
}