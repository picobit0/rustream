import { getUser } from "./auth.js"
import { request } from "./restApi.js";
import { connectTo } from "./viewer.js";

async function publishStream(is_public) {
    if (!stream)
        return;

    request("/api/publish_stream", "POST", {
        link: stream.link,
        title: getTitle(),
        public: is_public
    })
    .then(() => window.location.href = `/watch?stream=${stream.link}`)
    .catch((err) => console.error(err));
}

async function stopStream() {
    request("/api/end_stream", "POST", {
        link: stream.link
    })
    .then(() => window.location.href = `/`)
    .catch((err) => console.error(err));
}

function getTitle() {
    return streamTitle.value;
}

function formatLink(link) {
    const url = new URL(`/live/${link}/whip`, window.location);
    url.port = 8889;
    return url.toString();
}

function initField(link, data) {
    link.textContent = data;
    link.addEventListener("click", (e) => {
        e.preventDefault();
        navigator.clipboard.writeText(data);
    });
}

const streamLink = document.getElementById("stream-link");
const streamKey = document.getElementById("stream-key");
const streamTitle = document.getElementById("stream-title");

const user = await getUser();
if (!user)
    window.location.href = "/login?then=stream";

const stream = await request("/api/create_stream", "POST", {
    title: getTitle()
});


initField(streamLink, formatLink(stream.link));
initField(streamKey, stream.stream_key);

document.getElementById("stop-button").addEventListener("click", () => stopStream());
document.getElementById("config-panel").addEventListener("submit", (e) => {
    e.preventDefault();
    if (e.submitter.value === "private")
        publishStream(false);
    else if (e.submitter.value === "public")
        publishStream(true);
});

console.log(stream);
console.log(stream.link);
connectTo(stream.link);
