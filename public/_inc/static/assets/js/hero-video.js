const heroVideos = Array.from(document.querySelectorAll(".panorama-video"));

if (heroVideos.length === 2 && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const videoFiles = [
        "clip-01.mp4",
        "clip-02.mp4",
        "clip-05.mp4",
        "clip-06.mp4",
        "clip-07.mp4",
        "clip-08.mp4",
        "clip-09.mp4",
        "clip-10.mp4",
        "clip-11.mp4",
        "clip-12.mp4",
    ];

    let shuffledVideoFiles = [];
    let previousVideoFile = "";
    let activeVideo;

    function shuffleVideoFiles() {
        shuffledVideoFiles = [...videoFiles];

        for (let index = shuffledVideoFiles.length - 1; index > 0; index -= 1) {
            const randomIndex = Math.floor(Math.random() * (index + 1));
            const currentFile = shuffledVideoFiles[index];

            shuffledVideoFiles[index] = shuffledVideoFiles[randomIndex];
            shuffledVideoFiles[randomIndex] = currentFile;
        }

        if (shuffledVideoFiles[0] === previousVideoFile) {
            const firstFile = shuffledVideoFiles[0];
            shuffledVideoFiles[0] = shuffledVideoFiles[1];
            shuffledVideoFiles[1] = firstFile;
        }
    }

    function getNextVideoPath() {
        if (shuffledVideoFiles.length === 0) {
            shuffleVideoFiles();
        }

        previousVideoFile = shuffledVideoFiles.shift();
        const encodedFileName = encodeURIComponent(previousVideoFile);

        return `_inc/static/assets/videos/hero/clips/${encodedFileName}`;
    }

    function loadVideo(video) {
        return new Promise((resolve, reject) => {
            function handleCanPlay() {
                video.removeEventListener("error", handleError);
                resolve();
            }

            function handleError() {
                video.removeEventListener("canplay", handleCanPlay);
                reject(new Error(`Unable to load hero video: ${video.currentSrc}`));
            }

            video.addEventListener("canplay", handleCanPlay, { once: true });
            video.addEventListener("error", handleError, { once: true });
            video.src = getNextVideoPath();
            video.load();
        });
    }

    function waitForVideoFrame(video) {
        return new Promise((resolve) => {
            if (typeof video.requestVideoFrameCallback === "function") {
                video.requestVideoFrameCallback(() => resolve());
                return;
            }

            window.requestAnimationFrame(resolve);
        });
    }

    async function startHeroVideos() {
        let nextVideo = heroVideos[1];
        let nextVideoIsReady;

        async function rotateVideos() {
            try {
                await nextVideoIsReady;
                await nextVideo.play();
                await waitForVideoFrame(nextVideo);
            } catch (error) {
                console.error("The next hero video could not start playback.", error);
                return;
            }

            const previousVideo = activeVideo;
            activeVideo = nextVideo;
            activeVideo.classList.add("is-active");
            previousVideo.classList.remove("is-active");
            previousVideo.pause();

            nextVideo = previousVideo;
            nextVideoIsReady = loadVideo(nextVideo);
            activeVideo.addEventListener("ended", rotateVideos, { once: true });
        }

        try {
            activeVideo = heroVideos[0];
            await loadVideo(activeVideo);
            await activeVideo.play();
            await waitForVideoFrame(activeVideo);
            activeVideo.classList.add("is-active");
        } catch (error) {
            console.error("The hero video could not start playback.", error);
            return;
        }

        nextVideoIsReady = loadVideo(nextVideo);
        activeVideo.addEventListener("ended", rotateVideos, { once: true });
    }

    startHeroVideos();
}
