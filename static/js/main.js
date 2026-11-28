import { request } from "./restApi.js";

function createStreamCard(data) {
    const card = document.createElement("a");
    const preview = document.createElement("img");
    const title = document.createElement("h3");
    const userIcon = document.createElement("img");
    const author = document.createElement("p");

    const user = document.createElement("div");

    userIcon.src = "/assets/userIcon.png";
    userIcon.classList.add("user-icon");

    card.classList.add("stream-card");
    card.href = `watch?stream=${data.link}`;
    preview.src = `previews/live/${data.link}.jpg`;
    preview.onerror = () => preview.style.filter = "brightness(0)";
    preview.classList.add("stream-preview");
    title.textContent = data.title;
    author.textContent = data.author;
    user.classList.add("user-bar");

    user.appendChild(userIcon);
    user.appendChild(author);
    card.appendChild(preview);
    card.appendChild(title);
    card.appendChild(user);

    return card;
}

function createText(text) {
    const e = document.createElement("p");
    e.textContent = text;
    e.classList.add("subscript");
    return e;
}

const streamRoot = document.getElementById("stream-root");
request("/api/list_streams", "GET")
    .then((list) => {
        if (list.streams.length)
            list.streams.forEach(stream => {
                streamRoot.appendChild(createStreamCard(stream));
            });
        else
            streamRoot.appendChild(createText("Пока тут пусто..."));
    })
    .catch((err) => {
        console.error(err);
    });