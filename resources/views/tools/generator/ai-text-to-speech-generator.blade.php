@extends('layouts.app', ['title' => ($tool['label'] ?? 'AI Text to Audio Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $voiceOptions = [
            ['value' => 'alloy', 'label' => 'Alloy (Neutral)'],
            ['value' => 'echo', 'label' => 'Echo (Deep)'],
            ['value' => 'fable', 'label' => 'Fable (British)'],
            ['value' => 'onyx', 'label' => 'Onyx (Bold)'],
            ['value' => 'nova', 'label' => 'Nova (Professional)'],
            ['value' => 'shimmer', 'label' => 'Shimmer (Bright)'],
        ];

        $modelOptions = [
            ['value' => 'tts-1', 'label' => 'Standard (Fast)'],
            ['value' => 'tts-1-hd', 'label' => 'High Definition (Quality)'],
        ];

        $formatOptions = [
            ['value' => 'mp3', 'label' => 'MP3'],
            ['value' => 'wav', 'label' => 'WAV'],
            ['value' => 'aac', 'label' => 'AAC'],
            ['value' => 'flac', 'label' => 'FLAC'],
        ];
    @endphp

    <style>
        .ttsWrap {
            max-width: 1080px;
            margin: 0 auto;
        }

        .ttsHero {
            text-align: center;
            margin-bottom: 24px;
        }

        .ttsBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: rgba(79, 70, 229, 0.08);
            color: #4338ca;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .ttsTitle {
            margin: 14px 0 0 0;
            font-size: 38px;
            line-height: 1.08;
            letter-spacing: -0.02em;
        }

        .ttsSub {
            max-width: 760px;
            margin: 14px auto 0 auto;
            color: #475569;
            font-size: 15px;
            line-height: 1.65;
        }

        .ttsGrid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .ttsGrid {
                grid-template-columns: 1fr;
            }
        }

        .ttsCard {
            background: #ffffff;
            border: 1px solid #e7ecf4;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.05);
        }

        .ttsSectionTitle {
            margin: 0 0 14px 0;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .ttsFieldLabel {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .ttsField,
        .ttsTextArea {
            width: 100%;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .ttsField:focus,
        .ttsTextArea:focus {
            border-color: rgba(79, 70, 229, 0.45);
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.12);
        }

        .ttsTextArea {
            min-height: 200px;
            resize: vertical;
            line-height: 1.55;
        }

        .ttsFormGrid {
            display: grid;
            gap: 14px;
        }

        .ttsRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .ttsRow2 {
                grid-template-columns: 1fr;
            }
        }

        .ttsBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(79, 70, 229, 0.22);
            transition: transform 0.2s ease;
        }

        .ttsBtn:active {
            transform: scale(0.98);
        }

        .ttsBtn[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .ttsHint {
            margin-top: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e7ecf4;
            padding: 14px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .ttsError {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 13px;
        }

        .ttsEmpty {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            padding: 60px 18px;
            border: 1px dashed #dbe4f0;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfcff 0%, #f8fbff 100%);
        }

        .ttsResultBox {
            display: grid;
            gap: 20px;
        }

        .ttsAudioPlayer {
            width: 100%;
            height: 54px;
            border-radius: 99px;
        }

        .ttsDownloadBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            color: #0f172a;
            font-weight: 800;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .ttsDownloadBtn:hover {
            background: #e2e8f0;
        }

        .ttsVoiceCard {
            padding: 12px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .ttsVoiceName {
            font-weight: 800;
            color: #0f172a;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .ttsVoiceDesc {
            font-size: 12px;
            color: #64748b;
        }
    </style>

    <div class="ttsWrap">
        <div class="ttsHero">
            <div class="ttsBadge">AI Audio Studio</div>
            <h1 class="ttsTitle">{{ $tool['label'] ?? 'AI Text to Audio Generator' }}</h1>
            <p class="ttsSub">
                Convert your text into high-quality, human-like speech using OpenAI's advanced neural voices. 
                Perfect for videos, podcasts, and presentations.
            </p>
        </div>

        <div class="ttsGrid">
            <div class="ttsCard">
                <h2 class="ttsSectionTitle">Configuration</h2>
                <form id="ttsForm" class="ttsFormGrid" autocomplete="off">
                    <div>
                        <label class="ttsFieldLabel" for="ttsText">Text Content (Max 2000 chars)</label>
                        <textarea id="ttsText" name="text" class="ttsTextArea" placeholder="Enter the text you want to convert to speech..." required maxlength="2000"></textarea>
                    </div>

                    <div class="ttsRow2">
                        <div>
                            <label class="ttsFieldLabel" for="ttsVoice">Voice</label>
                            <select id="ttsVoice" name="voice" class="ttsField" required>
                                @foreach ($voiceOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'alloy')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="ttsFieldLabel" for="ttsModel">Quality Model</label>
                            <select id="ttsModel" name="model" class="ttsField" required>
                                @foreach ($modelOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'tts-1')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="ttsRow2">
                        <div>
                            <label class="ttsFieldLabel" for="ttsFormat">Output Format</label>
                            <select id="ttsFormat" name="format" class="ttsField" required>
                                @foreach ($formatOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'mp3')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="ttsFieldLabel" for="ttsSpeed">Speed (0.25 - 4.0)</label>
                            <input type="number" id="ttsSpeed" name="speed" class="ttsField" value="1.0" min="0.25" max="4.0" step="0.05" required>
                        </div>
                    </div>

                    <button id="ttsBtn" class="ttsBtn" type="submit">Generate Audio</button>
                </form>

                <div class="ttsHint">
                    <strong>Tip:</strong> Alloy and Nova are great for professional narrations, while Shimmer and Fable add more character.
                </div>

                <div id="ttsError" class="ttsError"></div>
            </div>

            <div class="ttsCard">
                <h2 class="ttsSectionTitle">Audio Result</h2>
                <div id="ttsResults" class="ttsEmpty">
                    Your generated audio will appear here.
                </div>
            </div>
        </div>
    </div>

    <script>
        const ttsForm = document.getElementById("ttsForm");
        const ttsBtn = document.getElementById("ttsBtn");
        const ttsError = document.getElementById("ttsError");
        const ttsResults = document.getElementById("ttsResults");

        function setLoading(isLoading) {
            ttsBtn.disabled = isLoading;
            ttsBtn.textContent = isLoading ? "Generating Audio..." : "Generate Audio";
        }

        function showError(message) {
            ttsError.textContent = message;
            ttsError.style.display = "block";
        }

        function hideError() {
            ttsError.textContent = "";
            ttsError.style.display = "none";
        }

        function getMimeType(format) {
            const map = {
                mp3: 'audio/mpeg',
                wav: 'audio/wav',
                aac: 'audio/aac',
                flac: 'audio/flac',
                opus: 'audio/opus'
            };
            return map[format] || ('audio/' + format);
        }

        function renderResults(data) {
            const format = document.getElementById('ttsFormat').value || 'mp3';
            const mime = getMimeType(format);
            const downloadUrl = data.url + (data.url.includes('?') ? '&' : '?') + 'download=1';

            ttsResults.className = "";
            ttsResults.innerHTML = `
                <div class="ttsResultBox">
                    <div class="ttsVoiceCard">
                        <div class="ttsVoiceName">Success!</div>
                        <div class="ttsVoiceDesc">Your audio is ready to listen and download.</div>
                    </div>
                    
                    <audio id="ttsAudio" controls autoplay class="ttsAudioPlayer" preload="auto">
                        <source src="${data.url}" type="${mime}">
                        Your browser does not support the audio element.
                    </audio>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="${downloadUrl}" download="${data.filename}" class="ttsDownloadBtn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            Download Audio (${format.toUpperCase()})
                        </a>
                    </div>
                </div>
            `;

            const audioElem = document.getElementById('ttsAudio');
            if (audioElem) {
                audioElem.load();
                audioElem.play().catch(() => {
                    // Autoplay prevented by browser policy, user can click play
                });
            }
        }

        ttsForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            hideError();

            const text = document.getElementById("ttsText").value.trim();
            const voice = document.getElementById("ttsVoice").value;
            const model = document.getElementById("ttsModel").value;
            const format = document.getElementById("ttsFormat").value;
            const speed = document.getElementById("ttsSpeed").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            if (!text) {
                showError("Please enter some text first.");
                return;
            }

            setLoading(true);
            try {
                const response = await fetch("/api/generator/ai-text-to-speech-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        text,
                        voice,
                        model,
                        format,
                        speed,
                    }),
                });

                const data = await response.json().catch(() => null);
                if (!response.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate audio. Please check your OpenAI API key.");
                    return;
                }

                renderResults(data);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
