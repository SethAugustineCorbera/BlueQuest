// Generic game fixes: works for quiz (1), crossword (2), picword (3)
(function () {
    const GAME_ID = window.GAME_ID || 0;
    if (!GAME_ID) return; // nothing to do

    const endpointMap = {
        1: '/save-score',
        2: '/save-crossword-score',
        3: '/save-picword-score'
    };

    const checkUrl = `/played/${GAME_ID}`;
    const saveUrl = endpointMap[GAME_ID];
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const CSRF = csrfMeta ? csrfMeta.getAttribute('content') : null;

    let alreadyPlayed = false;

    function showBanner(message) {
        if (document.getElementById('already-played-banner')) return;
        const b = document.createElement('div');
        b.id = 'already-played-banner';
        b.style.position = 'fixed';
        b.style.top = '10px';
        b.style.left = '50%';
        b.style.transform = 'translateX(-50%)';
        b.style.background = '#f59e0b';
        b.style.color = '#111827';
        b.style.padding = '10px 16px';
        b.style.borderRadius = '8px';
        b.style.zIndex = 9999;
        b.style.boxShadow = '0 6px 18px rgba(0,0,0,0.15)';
        b.textContent = message;
        document.body.appendChild(b);
    }

    function checkPlayed() {
        fetch(checkUrl, { credentials: 'same-origin' })
            .then(res => res.ok ? res.json() : res.json().catch(() => ({ played: false })))
            .then(data => {
                if (data && data.played) {
                    alreadyPlayed = true;
                    showBanner('You already played this game — additional plays will not be recorded.');
                }
            })
            .catch(err => console.error('Played check failed', err));
    }

    function submitScore(score) {
        if (alreadyPlayed) {
            showBanner('Score not recorded: you already played this game.');
            return;
        }
        if (!CSRF) {
            console.error('CSRF token missing — cannot submit score');
            return;
        }
        fetch(saveUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ score: score, game_id: GAME_ID })
        }).then(res => {
            if (res.status === 403) {
                showBanner('Score not recorded: you have already played.');
                alreadyPlayed = true;
                return null;
            }
            if (res.status === 401) {
                window.location = '/';
                return null;
            }
            return res.json().catch(() => null);
        }).then(data => {
            if (data && data.total_score !== undefined) {
                showBanner('Score saved: ' + data.total_score);
            }
        }).catch(err => console.error('Error saving score', err));
    }

    // expose for pages that call shared API
    window.__gameFixes = { checkPlayed, submitScore };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => { checkPlayed(); });
    } else {
        checkPlayed();
    }
})();
