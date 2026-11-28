import { MediaMTXWebRTCReader } from "./reader.js";

export function connectTo(link) {
    const url = new URL(`/live/${link}/whep`, window.location);
    url.port = 8889;
    const reader = new MediaMTXWebRTCReader({
        url: url,
        onError: (err) => console.error(err),
        onTrack: (e) => viewer.srcObject = e.streams[0]
    });

    window.addEventListener("beforeunload", () => {
        reader.close();
    });
}

const viewer = document.getElementById("stream-viewer");