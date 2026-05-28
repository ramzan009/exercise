(function () {
    async function sendVisit() {

        try {
            const payload = {
                url: window.location.href,
                user_agent: navigator.userAgent
            };
            await fetch('http://127.0.0.1:8000/api/v1/visit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
        } catch (err) {
            console.error('Ошибка трекера посещений:', err);
        }
    }

    sendVisit();

})();
