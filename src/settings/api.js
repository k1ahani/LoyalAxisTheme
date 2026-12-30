/**
 * Calls the settings routes of the theme with the WordPress login of the user.
 * Rejects with the server's message; error.status holds the HTTP status.
 */
export function createApi({ endpoint, nonce, nonceUrl }) {
    let token = nonce;

    const send = (path, options) => fetch(`${endpoint}${path}`, {
        ...options,
        credentials: 'same-origin',
        headers: {
            ...(options.body && !(options.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {}),
            'X-WP-Nonce': token,
        },
    });

    const request = async (path, options = {}) => {
        let response = await send(path, options);
        let body = await response.json().catch(() => ({}));
        if (response.status === 403 && body.code === 'rest_cookie_invalid_nonce') {
            // The page was open longer than a nonce lives.
            const fresh = await fetch(nonceUrl, { credentials: 'same-origin' });
            if (fresh.ok) {
                token = (await fresh.text()).trim();
                response = await send(path, options);
                body = await response.json().catch(() => ({}));
            }
        }
        if (!response.ok || body.success === false) {
            const error = new Error(body.message || `HTTP ${response.status}`);
            error.status = response.status;
            throw error;
        }
        return body.data;
    };

    return {
        get: (path) => request(path),
        post: (path, body = {}) => request(path, { method: 'POST', body: JSON.stringify(body) }),
        upload(path, file) {
            const body = new FormData();
            body.append('file', file);
            return request(path, { method: 'POST', body });
        },
    };
}
