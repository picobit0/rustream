import { request } from "./restApi.js";

function show_error(error) {
    log.classList.add("error");
    log.textContent = error;
}

function loadNextPage() {
    const params = new URLSearchParams(window.location.search);
    window.location.href = params.get("then") || "/";
}

function register(data) {
    request("/api/register", "POST", data)
        .then(loadNextPage)
        .catch((err) => {
            console.error(err);
            if (err.status === 409)
                show_error(`Логин ${data.login} уже занят`)
            else
                show_error("Ошибка регистрации");
        });

}

function login(data) {
    request("/api/login", "POST", data)
        .then(loadNextPage)
        .catch((err) => {
            console.error(err);
            if (err.status === 401)
                show_error("Неверное имя пользователя или пароль")
            else
                show_error("Ошибка входа");
        });
}

const form = document.getElementById('login-form');
const log = document.getElementById('login-log');

form.addEventListener("submit", (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form));
    if (e.submitter.value === "register")
        register(data);
    else
        login(data);
});