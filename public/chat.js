const messages = document.querySelector('#messages');
const status = document.querySelector('#chat-status');
let lastResponse;

async function refresh() {
    try {
        const response = await fetch('/chat.php?live=1', { cache: 'no-store' });
        if (!response.ok) throw new Error('Le serveur est indisponible.');
        const data = await response.text();
        status.textContent = '';
        if (data === lastResponse) return;
        const rows = JSON.parse(data);
        messages.replaceChildren(...rows.map(row => {
            const item = document.createElement('li');
            const author = document.createElement('strong');
            author.textContent = row.nickname;
            const time = document.createElement('small');
            time.textContent = row.created_at + ' UTC';
            const message = document.createElement('p');
            message.textContent = row.body;
            item.append(author, time, message);
            return item;
        }));
        messages.scrollTop = messages.scrollHeight;
        lastResponse = data;
    } catch {
        status.textContent = 'Connexion au salon indisponible. Nouvelle tentative dans un instant.';
    } finally {
        setTimeout(refresh, 2500);
    }
}

refresh();
