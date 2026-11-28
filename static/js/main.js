import { request } from "./restApi.js";

function createStreamCard(data) {
    const card = document.createElement("a");
    const preview = document.createElement("img");
    const title = document.createElement("p");
    const author = document.createElement("p");

    card.classList.add("stream-card");
    card.href = `watch?stream=${data.link}`;
    preview.src = `previews/live/${data.link}.jpg`;
    title.textContent = data.title;
    author.textContent = data.author;

    card.appendChild(preview);
    card.appendChild(title);
    card.appendChild(author);

    return card;
}

const streamRoot = document.getElementById("stream-root");
request("/api/list_streams", "GET")
    .then((list) => {
        console.log(list);
        list.streams.forEach(stream => {
            streamRoot.appendChild(createStreamCard(stream));
        });
    })
    .catch((err) => {
        console.error(err);
    });