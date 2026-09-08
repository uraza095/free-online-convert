@extends('layouts.app', ['title' => ($tool['label'] ?? 'YouTube Thumbnail Fetcher') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="ytThumbWrap" id="ytThumbWrap">
        <div class="ytThumbContainer">
            <header class="ytThumbHeader">
                <h1 class="ytThumbTitle">YouTube Thumbnail Fetcher</h1>
                <p class="ytThumbSub">Easily get all available thumbnails for any YouTube video by simply pasting the URL</p>
            </header>

            <button class="ytThumbThemeToggle" id="ytThumbThemeToggle" type="button" aria-label="Toggle theme">
                <i class="fas fa-moon"></i>
            </button>

            <section class="ytThumbInputSection">
                <div class="ytThumbInputGroup">
                    <input
                        type="text"
                        id="ytThumbVideoUrl"
                        placeholder="Paste YouTube URL here (e.g., https://www.youtube.com/watch?v=VIDEO_ID)"
                        autocomplete="off"
                    >
                    <button id="ytThumbFetchButton" type="button">
                        <i class="fas fa-download"></i> Fetch Thumbnails
                    </button>
                </div>
                <div class="ytThumbExample">
                    Example: https://www.youtube.com/watch?v=dQw4w9WgXcQ or https://youtu.be/dQw4w9WgXcQ
                </div>
            </section>

            <div class="ytThumbLoading" id="ytThumbLoadingIndicator">
                <div class="ytThumbSpinner"></div>
                <p>Fetching thumbnails...</p>
            </div>

            <div class="ytThumbError" id="ytThumbErrorMessage">
                <i class="fas fa-exclamation-circle"></i>
                <span id="ytThumbErrorText"></span>
            </div>

            <section class="ytThumbSection" id="ytThumbSection">
                <h2>Available Thumbnails</h2>
                <div class="ytThumbGrid" id="ytThumbGrid"></div>
            </section>
        </div>

        <div class="ytThumbModal" id="ytThumbImageModal" role="dialog" aria-modal="true" aria-label="Thumbnail preview">
            <button class="ytThumbClose" id="ytThumbCloseModal" type="button" aria-label="Close">&times;</button>
            <img class="ytThumbModalImage" id="ytThumbModalImage" alt="Thumbnail preview">
        </div>

        <div class="ytThumbToast" id="ytThumbToast" aria-live="polite"></div>
    </div>

    <style>
        .ytThumbWrap {
            --primary-color: #ff0000;
            --primary-dark: #cc0000;
            --secondary-color: #282828;
            --text-color: #333;
            --bg-color: #f9f9f9;
            --card-bg: #ffffff;
            --border-color: #e0e0e0;
            --success-color: #4caf50;
            --error-color: #f44336;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
            background: var(--bg-color);
            color: var(--text-color);
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .ytThumbWrap.ytThumbDark {
            --primary-color: #ff0000;
            --primary-dark: #cc0000;
            --secondary-color: #f5f5f5;
            --text-color: #e0e0e0;
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --border-color: #333;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .ytThumbWrap * { box-sizing: border-box; transition: var(--transition); }

        .ytThumbContainer { max-width: 1400px; margin: 0 auto; position: relative; }

        .ytThumbHeader { text-align: center; margin-bottom: 22px; padding: 10px 0; }
        .ytThumbTitle { font-size: 2.3rem; color: var(--primary-color); margin: 0 0 8px 0; font-weight: 900; letter-spacing: -0.02em; }
        .ytThumbSub { font-size: 1.05rem; color: var(--secondary-color); max-width: 760px; margin: 0 auto; font-weight: 700; }

        .ytThumbThemeToggle {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 999px;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            cursor: pointer;
            box-shadow: var(--shadow);
        }

        .ytThumbInputSection {
            background: var(--card-bg);
            padding: 22px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .ytThumbInputGroup { display: flex; gap: 10px; margin-bottom: 14px; }
        .ytThumbInputGroup input[type="text"] {
            flex: 1;
            padding: 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            background: var(--card-bg);
            color: var(--text-color);
            font-weight: 800;
            outline: none;
        }
        .ytThumbInputGroup input[type="text"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(255, 0, 0, 0.12);
        }

        .ytThumbInputGroup button {
            padding: 14px 18px;
            background: var(--primary-color);
            color: #fff;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            white-space: nowrap;
        }
        .ytThumbInputGroup button:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .ytThumbInputGroup button:active { transform: translateY(0); }
        .ytThumbInputGroup button:disabled { background: #ccc; cursor: not-allowed; transform: none; }

        .ytThumbExample { font-size: 14px; color: var(--secondary-color); font-weight: 700; }

        .ytThumbLoading { display: none; text-align: center; margin: 22px 0; font-weight: 800; }
        .ytThumbSpinner {
            border: 4px solid rgba(255, 0, 0, 0.1);
            border-left: 4px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: ytThumbSpin 1s linear infinite;
            margin: 0 auto 14px;
        }
        @keyframes ytThumbSpin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        .ytThumbError {
            display: none;
            background: rgba(244, 67, 54, 0.1);
            color: var(--error-color);
            padding: 14px;
            border-radius: 8px;
            margin: 18px 0 0 0;
            border-left: 4px solid var(--error-color);
            font-weight: 800;
            gap: 10px;
            align-items: center;
        }

        .ytThumbSection { display: none; margin-top: 22px; }
        .ytThumbSection h2 { margin: 0 0 14px 0; color: var(--primary-color); font-weight: 900; }
        .ytThumbGrid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; }

        .ytThumbCard {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }
        .ytThumbCard:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); }

        .ytThumbImg { width: 100%; height: 200px; object-fit: cover; cursor: zoom-in; display: block; }
        .ytThumbInfo { padding: 16px; }
        .ytThumbInfo h3 { margin: 0 0 6px 0; font-size: 18px; font-weight: 900; }
        .ytThumbInfo p { margin: 0 0 12px 0; color: var(--secondary-color); font-size: 14px; font-weight: 700; }
        .ytThumbActions { display: flex; gap: 10px; }

        .ytThumbBtn {
            padding: 11px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
        }
        .ytThumbBtnSecondary { background: transparent; border: 1px solid var(--border-color); color: var(--text-color); }
        .ytThumbBtnSecondary:hover { background: rgba(0, 0, 0, 0.05); }
        .ytThumbBtnSuccess { background: var(--success-color); color: #fff; }
        .ytThumbBtnSuccess:hover { background: #3d8b40; }

        .ytThumbModal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .ytThumbModal.ytThumbModalOn { display: flex; }
        .ytThumbModalImage { max-width: 95vw; max-height: 90vh; border-radius: 10px; }
        .ytThumbClose {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #fff;
            font-size: 30px;
            cursor: pointer;
            background: transparent;
            border: 0;
            line-height: 1;
        }

        .ytThumbToast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--success-color);
            color: #fff;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            z-index: 1001;
            opacity: 0;
            pointer-events: none;
            font-weight: 900;
        }

        @media (max-width: 768px) {
            .ytThumbInputGroup { flex-direction: column; }
            .ytThumbTitle { font-size: 2rem; }
            .ytThumbThemeToggle { position: static; margin: 0 auto 16px auto; }
        }
    </style>

    <script>
        (function () {
            const wrap = document.getElementById("ytThumbWrap");
            const videoUrlInput = document.getElementById("ytThumbVideoUrl");
            const fetchButton = document.getElementById("ytThumbFetchButton");
            const loadingIndicator = document.getElementById("ytThumbLoadingIndicator");
            const errorMessage = document.getElementById("ytThumbErrorMessage");
            const errorText = document.getElementById("ytThumbErrorText");
            const thumbnailsSection = document.getElementById("ytThumbSection");
            const thumbnailsGrid = document.getElementById("ytThumbGrid");
            const themeToggle = document.getElementById("ytThumbThemeToggle");
            const imageModal = document.getElementById("ytThumbImageModal");
            const modalImage = document.getElementById("ytThumbModalImage");
            const closeModal = document.getElementById("ytThumbCloseModal");
            const toast = document.getElementById("ytThumbToast");

            function showToast(message) {
                toast.textContent = message;
                toast.style.opacity = "1";
                clearTimeout(showToast._t);
                showToast._t = setTimeout(() => {
                    toast.style.opacity = "0";
                }, 2000);
            }

            function showError(message) {
                errorText.textContent = message;
                errorMessage.style.display = "flex";
            }

            function hideError() {
                errorMessage.style.display = "none";
            }

            function isValidYouTubeUrl(url) {
                const patterns = [
                    /^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=)([a-zA-Z0-9_-]+)/,
                    /^(https?:\/\/)?(www\.)?(youtu\.be\/)([a-zA-Z0-9_-]+)/,
                ];
                return patterns.some((pattern) => pattern.test(url));
            }

            function extractVideoId(url) {
                let videoId = null;
                const youtubeComMatch = url.match(/(?:youtube\.com\/watch\?v=)([a-zA-Z0-9_-]+)/);
                if (youtubeComMatch && youtubeComMatch[1]) {
                    videoId = youtubeComMatch[1];
                }
                if (!videoId) {
                    const youtuBeMatch = url.match(/(?:youtu\.be\/)([a-zA-Z0-9_-]+)/);
                    if (youtuBeMatch && youtuBeMatch[1]) {
                        videoId = youtuBeMatch[1];
                    }
                }
                return videoId;
            }

            function generateThumbnailUrls(videoId) {
                return [
                    { quality: "Maximum Resolution", resolution: "1280x720", url: `https://img.youtube.com/vi/${videoId}/maxresdefault.jpg` },
                    { quality: "High Quality", resolution: "640x480", url: `https://img.youtube.com/vi/${videoId}/hqdefault.jpg` },
                    { quality: "Standard Definition", resolution: "320x180", url: `https://img.youtube.com/vi/${videoId}/sddefault.jpg` },
                    { quality: "Default Thumbnail", resolution: "120x90", url: `https://img.youtube.com/vi/${videoId}/default.jpg` },
                ];
            }

            async function copyToClipboard(text) {
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(text);
                        showToast("URL copied to clipboard!");
                        return;
                    }
                } catch (e) {}

                try {
                    const textarea = document.createElement("textarea");
                    textarea.value = text;
                    textarea.setAttribute("readonly", "readonly");
                    textarea.style.position = "fixed";
                    textarea.style.opacity = "0";
                    document.body.appendChild(textarea);
                    textarea.select();
                    document.execCommand("copy");
                    document.body.removeChild(textarea);
                    showToast("URL copied to clipboard!");
                } catch (e) {
                    showError("Failed to copy URL.");
                }
            }

            function downloadImage(url, filename) {
                const a = document.createElement("a");
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            }

            function displayThumbnails(thumbnails, videoId) {
                thumbnailsGrid.innerHTML = "";

                thumbnails.forEach((thumb) => {
                    const card = document.createElement("div");
                    card.className = "ytThumbCard";

                    const img = document.createElement("img");
                    img.src = thumb.url;
                    img.alt = `YouTube thumbnail for video ${videoId}`;
                    img.className = "ytThumbImg";
                    img.addEventListener("click", () => {
                        modalImage.src = thumb.url;
                        imageModal.classList.add("ytThumbModalOn");
                    });

                    const info = document.createElement("div");
                    info.className = "ytThumbInfo";

                    const title = document.createElement("h3");
                    title.textContent = thumb.quality;

                    const resolution = document.createElement("p");
                    resolution.textContent = `Resolution: ${thumb.resolution}`;

                    const actions = document.createElement("div");
                    actions.className = "ytThumbActions";

                    const copyBtn = document.createElement("button");
                    copyBtn.type = "button";
                    copyBtn.className = "ytThumbBtn ytThumbBtnSecondary";
                    copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy URL';
                    copyBtn.addEventListener("click", () => copyToClipboard(thumb.url));

                    const downloadBtn = document.createElement("button");
                    downloadBtn.type = "button";
                    downloadBtn.className = "ytThumbBtn ytThumbBtnSuccess";
                    downloadBtn.innerHTML = '<i class="fas fa-download"></i> Download';
                    downloadBtn.addEventListener("click", () => {
                        downloadImage(thumb.url, `youtube-thumbnail-${videoId}-${thumb.quality.toLowerCase().replace(/\\s+/g, "-")}.jpg`);
                    });

                    actions.appendChild(copyBtn);
                    actions.appendChild(downloadBtn);

                    info.appendChild(title);
                    info.appendChild(resolution);
                    info.appendChild(actions);

                    card.appendChild(img);
                    card.appendChild(info);

                    thumbnailsGrid.appendChild(card);
                });

                thumbnailsSection.style.display = "block";
            }

            function fetchThumbnails() {
                const videoUrl = (videoUrlInput.value || "").trim();
                hideError();
                thumbnailsSection.style.display = "none";

                if (!isValidYouTubeUrl(videoUrl)) {
                    showError("Please enter a valid YouTube URL");
                    return;
                }

                const videoId = extractVideoId(videoUrl);
                if (!videoId) {
                    showError("Could not extract video ID from the URL");
                    return;
                }

                loadingIndicator.style.display = "block";
                fetchButton.disabled = true;

                window.setTimeout(() => {
                    const thumbnails = generateThumbnailUrls(videoId);
                    displayThumbnails(thumbnails, videoId);
                    loadingIndicator.style.display = "none";
                    fetchButton.disabled = false;
                }, 650);
            }

            themeToggle.addEventListener("click", function () {
                wrap.classList.toggle("ytThumbDark");
                themeToggle.innerHTML = wrap.classList.contains("ytThumbDark")
                    ? '<i class="fas fa-sun"></i>'
                    : '<i class="fas fa-moon"></i>';
            });

            fetchButton.addEventListener("click", fetchThumbnails);
            videoUrlInput.addEventListener("keypress", function (e) {
                if (e.key === "Enter") {
                    fetchThumbnails();
                }
            });

            closeModal.addEventListener("click", function () {
                imageModal.classList.remove("ytThumbModalOn");
            });

            imageModal.addEventListener("click", function (e) {
                if (e.target === imageModal) {
                    imageModal.classList.remove("ytThumbModalOn");
                }
            });
        })();
    </script>
@endsection

