import { request } from "./restApi.js";

let userFetch = undefined;

export async function getUser() {
    if (!userFetch)
        userFetch = request("/api/get_current_user", "GET").catch((err) => {
            console.error(err);
            return null;
        });
    return userFetch;
}

async function logout() {
    request("/api/logout", "POST").then(() => window.location.reload());
}

function login() {
    window.location.href = "/login";
}

async function drawAuthBar() {
    const auth = document.getElementById("auth-bar");
    if (!auth) return;

    const authUser = document.createElement("p");
    const authButton = document.createElement("button");
    auth.appendChild(authUser);
    auth.appendChild(authButton);

    authButton.textContent = "Войти";
    authButton.onclick = login;
    
    getUser().then((user) => {
        if (!user)
            return;
        authUser.textContent = user.login;
        authButton.textContent = "Выйти";
        authButton.onclick = logout;
    })
}

drawAuthBar();