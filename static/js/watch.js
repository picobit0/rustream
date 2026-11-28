import { getUser } from "./auth.js";
import { request } from "./restApi.js";

async function stopStream() {
    request("/api/end_stream", "POST", {
        link: stream.link
    })
    .then(() => window.location.href = `/`)
    .catch((err) => console.error(err));
}

const link = new URLSearchParams(window.location.search).get("stream") || "";
const stream = await request("/api/get_stream", "GET", {
    link: link
});

document.getElementById("stream-title").textContent = stream.title;
document.getElementById("stream-author").textContent = stream.author;

const user = await getUser();

const viewer = document.getElementById("stream-viewer");
const url = new URL(`/live/${link}`, window.location);
url.port = 8889;
viewer.src = url.toString();

console.log(stream, user);

const stopButton = document.getElementById("stop-button");
if (user == null || stream.user_id != user.id) {
    stopButton.remove();
} else {
    stopButton.addEventListener("click", stopStream);
}