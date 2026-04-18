import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const horizontalTracks = document.querySelectorAll('[data-horizontal-scroll]');
    const revealItems = document.querySelectorAll('.reveal');

    if (revealItems.length) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                });
            },
            {
                threshold: 0.18,
                rootMargin: '0px 0px -70px 0px',
            },
        );

        revealItems.forEach((item) => revealObserver.observe(item));
    }

    horizontalTracks.forEach((track) => {
        track.addEventListener(
            'wheel',
            (event) => {
                const canScroll = track.scrollWidth > track.clientWidth;

                if (!canScroll || Math.abs(event.deltaY) <= Math.abs(event.deltaX)) {
                    return;
                }

                event.preventDefault();
                track.scrollLeft += event.deltaY;
            },
            { passive: false },
        );
    });

    const form = document.querySelector('[data-ticket-purchase]');

    if (!form) {
        return;
    }

    const lineSelect = form.querySelector('[data-line-select]');
    const boardingSelect = form.querySelector('[data-boarding-select]');
    const destinationSelect = form.querySelector('[data-destination-select]');
    const ticketTypeSelect = form.querySelector('[data-ticket-type-select]');
    const paymentMethodSelect = form.querySelector('[data-payment-method-select]');
    const lineStops = JSON.parse(form.dataset.lineStops || '[]');
    const ticketTypes = JSON.parse(form.dataset.ticketTypes || '[]');

    const summaryLine = document.querySelector('[data-summary-line]');
    const summaryBoarding = document.querySelector('[data-summary-boarding]');
    const summaryDestination = document.querySelector('[data-summary-destination]');
    const summaryPrice = document.querySelector('[data-summary-price]');
    const summaryPayment = document.querySelector('[data-summary-payment]');

    const selectedLineId = form.dataset.selectedLine || '';
    const selectedBoardingId = form.dataset.selectedBoarding || '';
    const selectedDestinationId = form.dataset.selectedDestination || '';
    const selectedTicket = form.dataset.selectedTicket || '';
    const selectedPayment = form.dataset.selectedPayment || 'card';

    function getLineData(lineId) {
        return lineStops.find((line) => String(line.id) === String(lineId)) || lineStops[0] || null;
    }

    function populateStops(lineId) {
        const line = getLineData(lineId);
        const stops = line?.stops || [];

        const selectedBoarding = boardingSelect.value;
        const selectedDestination = destinationSelect.value;

        boardingSelect.innerHTML = '';

        stops.forEach((stop) => {
            const boardingOption = document.createElement('option');
            boardingOption.value = stop.id;
            boardingOption.textContent = stop.name;
            boardingSelect.appendChild(boardingOption);
        });

        if (stops.length) {
            boardingSelect.value = stops.some((stop) => String(stop.id) === selectedBoarding)
                ? selectedBoarding
                : String(stops[0].id);
        }

        populateDestinations(line, boardingSelect.value, selectedDestination);
    }

    function populateDestinations(line, boardingId, preferredDestinationId = '') {
        const stops = line?.stops || [];
        const boardingStop = stops.find((stop) => String(stop.id) === String(boardingId)) || stops[0] || null;

        const filteredStops = boardingStop
            ? stops.filter((stop) => Number(stop.position) > Number(boardingStop.position))
            : stops.slice(1);

        const destinationStops = filteredStops.length ? filteredStops : stops.filter((stop) => String(stop.id) !== String(boardingId));

        destinationSelect.innerHTML = '';

        destinationStops.forEach((stop) => {
            const destinationOption = document.createElement('option');
            destinationOption.value = stop.id;
            destinationOption.textContent = stop.name;
            destinationSelect.appendChild(destinationOption);
        });

        if (!destinationStops.length) {
            destinationSelect.value = '';
            return;
        }

        const validPreferred = destinationStops.some((stop) => String(stop.id) === String(preferredDestinationId));
        destinationSelect.value = validPreferred
            ? String(preferredDestinationId)
            : String(destinationStops[0].id);
    }

    function syncSummary() {
        const line = getLineData(lineSelect.value);
        const fares = line?.fares || {};
        const ticketType = String(ticketTypeSelect.value || 'single');

        const boardingText = boardingSelect.selectedOptions[0]?.textContent?.trim() || 'Select a stop';
        const destinationText = destinationSelect.selectedOptions[0]?.textContent?.trim() || 'Select a stop';
        const paymentText = paymentMethodSelect.selectedOptions[0]?.textContent?.trim() || 'Card';

        if (summaryLine) {
            summaryLine.textContent = line?.label || 'Select a line';
        }

        if (summaryBoarding) {
            summaryBoarding.textContent = boardingText;
        }

        if (summaryDestination) {
            summaryDestination.textContent = destinationText;
        }

        if (summaryPrice) {
            const price = Number(fares[ticketType] || 0);
            summaryPrice.textContent = `MAD ${price.toFixed(2)}`;
        }

        if (summaryPayment) {
            summaryPayment.textContent = paymentText;
        }
    }

    lineSelect.addEventListener('change', () => {
        populateStops(lineSelect.value);
        syncSummary();
    });

    boardingSelect.addEventListener('change', () => {
        const line = getLineData(lineSelect.value);
        populateDestinations(line, boardingSelect.value, destinationSelect.value);
        syncSummary();
    });
    destinationSelect.addEventListener('change', syncSummary);
    ticketTypeSelect.addEventListener('change', syncSummary);
    paymentMethodSelect.addEventListener('change', syncSummary);

    if (selectedLineId) {
        lineSelect.value = selectedLineId;
    }

    if (selectedTicket) {
        ticketTypeSelect.value = selectedTicket;
    }

    if (selectedPayment) {
        paymentMethodSelect.value = selectedPayment;
    }

    populateStops(lineSelect.value);

    if (selectedBoardingId) {
        boardingSelect.value = selectedBoardingId;
    }

    populateDestinations(getLineData(lineSelect.value), boardingSelect.value, selectedDestinationId);

    syncSummary();
});
