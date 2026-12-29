// Shared Picword fixes: check 'hasPlayed', display banner, and hook final score submission
(function () {
    const GAME_ID = 3; // Picword game id
    const CHECK_URL = `/played/${GAME_ID}`;
    const SAVE_URL = '/save-picword-score';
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
        fetch(CHECK_URL, { credentials: 'same-origin' })
            .then(res => {
                if (res.status === 200) return res.json();
                if (res.status === 401 || res.status === 302) {
                    // Not authenticated — let route protection handle redirect.
                    console.warn('Not authenticated when checking played status');
                    return { played: false };
                }
                return res.json().catch(() => ({ played: false }));
            })
            .then(data => {
                if (data && data.played) {
                    alreadyPlayed = true;
                    showBanner('You already played this Picword game — additional plays will not be recorded.');
                }
            })
            .catch(err => {
                console.error('Played check failed', err);
            });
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
        fetch(SAVE_URL, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ score: score, game_id: GAME_ID })
        })
            .then(res => {
                if (res.status === 200 || res.status === 201) return res.json();
                if (res.status === 409) {
                    showBanner('Score not recorded: you have already played.');
                    alreadyPlayed = true;
                    return null;
                }
                if (res.status === 401) {
                    // Not authenticated — let middleware/route redirect handle it
                    window.location = '/';
                    return null;
                }
                return res.text().then(t => { throw new Error(t); });
            })
            .then(data => {
                if (data && data.total_score !== undefined) {
                    showBanner('Score saved: ' + data.total_score);
                }
            })
            .catch(err => {
                console.error('Error saving picword score', err);
            });
    }

    // Hook into a page-defined end-game function named `gameOver` if present
    function hookGameOver() {
        if (typeof window.gameOver === 'function') {
            const orig = window.gameOver;
            window.gameOver = function () {
                try { orig.apply(this, arguments); } catch (e) { console.error(e); }
                // try to read global `score` variable if present
                setTimeout(() => {
                    try {
                        if (typeof window.score !== 'undefined') {
                            submitScore(window.score);
                        } else if (typeof score !== 'undefined') {
                            submitScore(score);
                        }
                    } catch (e) { console.error(e); }
                }, 50);
            };
        }
    }

    // Start check + hook after DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            checkPlayed();
            hookGameOver();
        });
    } else {
        checkPlayed();
        hookGameOver();
    }

    // Expose for debugging
    window.__picwordFixes = { checkPlayed, submitScore };
})();
