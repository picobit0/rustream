export class ApiError extends Error {
    constructor(message, status) {
        super(message);
        this.status = status;
    }
}

export async function request(url, method, body = {}) {
    url += ".php";

    const config = {
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
        },
        method: method
    };

    if (method === 'GET') {
        const params = new URLSearchParams(body);
        url = `${url}?${params}`;
    } else {
        config.body = JSON.stringify(body);
    }

    const response = await fetch(url, config);
    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new ApiError(data.error || `Request failed (${response.status})`, response.status);
    }

    return data;
}
