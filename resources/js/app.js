import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    if (/^\/(today|\d{8})\/?$/.test(window.location.pathname)) {
        const currentDate = window.location.pathname;

        const eventsContainer = document.getElementById('events-container');
        const eventContainers = eventsContainer.querySelectorAll('.event-container');

        eventContainers.forEach(eventContainer => {
            // will add dragging logic later
        });

        const submitOrderBtn = document.getElementById('submit-order-button');

        if (submitOrderBtn) {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            submitOrderBtn.addEventListener('click', () => {
                const order = [...document.querySelectorAll('.event-container')]
                    .map(e => parseInt(e.dataset.event));

                fetch(`${currentDate}/submit`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ order })
                })
                    .then(res => res.json())
                    .then(data => {
                        displayResults(data)
                    });

                submitOrderBtn.remove();
            });
        }

        function displayResults(results) {
            eventsContainer.querySelectorAll('.event-container').forEach(function(eventContainer, index) {
                const enteredEvent = eventContainer.getAttribute('data-event');
                if (results.correct_order[index] === + enteredEvent) {
                    eventContainer.className += ' event-correct';
                } else {
                    eventContainer.className += ' event-incorrect';
                }
            });
        }
    }
});
