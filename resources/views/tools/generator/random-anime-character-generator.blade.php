@extends('layouts.app', ['title' => ($tool['label'] ?? 'Random Anime Character Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .racWrap {
            max-width: 1180px;
            margin: 0 auto;
        }

        .racTitle {
            text-align: center;
            margin: 0;
            font-size: 36px;
            letter-spacing: -0.02em;
        }

        .racSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 840px;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .racGrid {
            margin-top: 24px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 22px;
            align-items: start;
        }

        @media (max-width: 980px) {
            .racGrid {
                grid-template-columns: 1fr;
            }
        }

        .racCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .racTip {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 16px;
            border-radius: 16px;
            background: rgba(99, 102, 241, 0.08);
            border-left: 4px solid #6366f1;
            color: #4f46e5;
            font-weight: 600;
            line-height: 1.6;
            font-size: 14px;
        }

        .racTipIcon {
            font-size: 18px;
            line-height: 1;
            margin-top: 2px;
        }

        .racLabel {
            display: block;
            margin: 26px 0 10px 0;
            font-size: 14px;
            font-weight: 900;
            color: #111827;
        }

        .character-select {
            width: 100%;
            height: 64px;
            border: 2px solid #6366f1;
            border-radius: 0;
            padding: 0 18px;
            font-size: 16px;
            background: #ffffff;
            color: #111827;
            outline: none;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08);
        }

        .racActions {
            display: grid;
            grid-template-columns: 1fr 116px;
            gap: 12px;
            margin-top: 20px;
        }

        @media (max-width: 520px) {
            .racActions {
                grid-template-columns: 1fr;
            }
        }

        .racPrimaryBtn,
        .racSecondaryBtn,
        .racGhostBtn {
            height: 56px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
        }

        .racPrimaryBtn {
            border: 0;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            box-shadow: 0 16px 30px rgba(79, 70, 229, 0.22);
        }

        .racSecondaryBtn,
        .racGhostBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
        }

        .racPrimaryBtn:disabled,
        .racSecondaryBtn:disabled,
        .racGhostBtn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .racError {
            margin-top: 14px;
            display: none;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            font-size: 14px;
            font-weight: 700;
        }

        .racResultTitle {
            margin: 0;
            font-size: 18px;
            font-weight: 900;
            color: #111827;
        }

        .racResultInner {
            margin-top: 18px;
            border: 2px solid #6366f1;
            border-radius: 18px;
            padding: 22px;
            background: #ffffff;
        }

        .racName {
            margin: 0;
            text-align: center;
            font-size: 38px;
            font-weight: 900;
            color: #6366f1;
            line-height: 1.1;
        }

        .racTypePill {
            margin: 16px auto 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 124px;
            padding: 10px 18px;
            border-radius: 999px;
            background: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            font-weight: 900;
        }

        .racDivider {
            margin: 22px 0;
            height: 1px;
            background: #d1d5db;
        }

        .racInfoGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 720px) {
            .racInfoGrid {
                grid-template-columns: 1fr;
            }
        }

        .racInfoBox {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 16px;
            background: #f8fafc;
        }

        .racInfoBoxWide {
            grid-column: 1 / -1;
        }

        .racInfoLabel {
            margin: 0 0 8px 0;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 0.04em;
            color: #64748b;
            text-transform: uppercase;
        }

        .racInfoValue {
            margin: 0;
            font-size: 15px;
            color: #111827;
            line-height: 1.6;
            font-weight: 700;
        }

        .racInsights {
            margin: 0;
            padding-left: 18px;
            color: #111827;
        }

        .racInsights li {
            margin: 0 0 10px 0;
            line-height: 1.6;
            font-weight: 600;
        }

        .racBottomActions {
            margin-top: 18px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .racImageCard {
            margin-top: 18px;
            border: 1px solid #d1d5db;
            border-radius: 16px;
            background: #ffffff;
            padding: 16px;
        }

        .racImageFrame {
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            min-height: 360px;
            overflow: hidden;
            background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .racImage {
            width: 100%;
            height: auto;
            display: block;
        }

        .racImagePlaceholder {
            padding: 28px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.7;
        }

        .racImageStatus {
            margin-top: 10px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .racEmpty {
            color: #64748b;
            text-align: center;
            padding: 40px 14px;
            font-size: 14px;
            line-height: 1.7;
            font-weight: 700;
        }
    </style>

    <div class="racWrap">
        <h1 class="racTitle">{{ $tool['label'] ?? 'Random Anime Character Generator' }}</h1>
        <p class="racSub">
            Create unique anime characters instantly with Japanese-style names, distinct looks, compelling personalities, special
            abilities, and an AI-generated character portrait.
        </p>

        <div class="racGrid">
            <div class="racCard">
                <div class="racTip">
                    <div class="racTipIcon">▣</div>
                    <div>Select a character type below, then click Generate to create a unique anime character with detailed attributes.</div>
                </div>

                <label class="racLabel" for="characterType">Character Type</label>
                <select class="character-select" id="characterType" name="characterType" required aria-describedby="typeHelp">
                    <option value="any">Any Type</option>
                    <option value="protagonist">Protagonist</option>
                    <option value="antagonist">Antagonist</option>
                    <option value="supporting">Supporting Character</option>
                </select>

                <div class="racActions">
                    <button id="racGenerate" class="racPrimaryBtn" type="button">Generate Character</button>
                    <button id="racReset" class="racSecondaryBtn" type="button">Reset</button>
                </div>

                <div id="racError" class="racError"></div>
            </div>

            <div class="racCard">
                <h2 class="racResultTitle">Your Random Anime Character</h2>

                <div class="racResultInner">
                    <div id="racEmpty" class="racEmpty">
                        Choose a character type and click Generate Character to build a full anime profile and AI image.
                    </div>

                    <div id="racContent" hidden>
                        <h3 id="racName" class="racName"></h3>
                        <div style="text-align:center;">
                            <div id="racTypePill" class="racTypePill"></div>
                        </div>

                        <div class="racDivider"></div>

                        <div class="racInfoGrid">
                            <div class="racInfoBox">
                                <p class="racInfoLabel">Age</p>
                                <p id="racAge" class="racInfoValue"></p>
                            </div>
                            <div class="racInfoBox">
                                <p class="racInfoLabel">Hair Color</p>
                                <p id="racHairColor" class="racInfoValue"></p>
                            </div>
                            <div class="racInfoBox">
                                <p class="racInfoLabel">Eye Color</p>
                                <p id="racEyeColor" class="racInfoValue"></p>
                            </div>
                            <div class="racInfoBox racInfoBoxWide">
                                <p class="racInfoLabel">Personality</p>
                                <p id="racPersonality" class="racInfoValue"></p>
                            </div>
                            <div class="racInfoBox racInfoBoxWide">
                                <p class="racInfoLabel">Special Ability</p>
                                <p id="racAbility" class="racInfoValue" style="color:#6366f1; font-weight:900;"></p>
                            </div>
                            <div class="racInfoBox racInfoBoxWide">
                                <p class="racInfoLabel">Quick Insights</p>
                                <ul id="racInsights" class="racInsights"></ul>
                            </div>
                        </div>

                        <div class="racImageCard">
                            <p class="racInfoLabel">AI Portrait</p>
                            <div class="racImageFrame">
                                <img id="racImage" class="racImage" alt="" hidden>
                                <div id="racImagePlaceholder" class="racImagePlaceholder">
                                    Generate a character to create an anime-style portrait with OpenAI.
                                </div>
                            </div>
                            <div id="racImageStatus" class="racImageStatus">Images are generated server-side with your OpenAI API key.</div>
                        </div>

                        <div class="racBottomActions">
                            <button id="racCopy" class="racGhostBtn" type="button" disabled>Copy</button>
                            <button id="racShare" class="racGhostBtn" type="button" disabled>Share</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
            const characterType = document.getElementById("characterType");
            const generateBtn = document.getElementById("racGenerate");
            const resetBtn = document.getElementById("racReset");
            const copyBtn = document.getElementById("racCopy");
            const shareBtn = document.getElementById("racShare");
            const errorBox = document.getElementById("racError");
            const emptyBox = document.getElementById("racEmpty");
            const contentBox = document.getElementById("racContent");
            const nameBox = document.getElementById("racName");
            const typePillBox = document.getElementById("racTypePill");
            const ageBox = document.getElementById("racAge");
            const hairColorBox = document.getElementById("racHairColor");
            const eyeColorBox = document.getElementById("racEyeColor");
            const personalityBox = document.getElementById("racPersonality");
            const abilityBox = document.getElementById("racAbility");
            const insightsBox = document.getElementById("racInsights");
            const imageBox = document.getElementById("racImage");
            const imagePlaceholderBox = document.getElementById("racImagePlaceholder");
            const imageStatusBox = document.getElementById("racImageStatus");

            let lastCharacter = null;
            let lastCopyText = "";
            let imageRequestId = 0;

            function showError(message) {
                errorBox.textContent = message || "";
                errorBox.style.display = message ? "block" : "none";
            }

            function setLoadingState(isLoading) {
                generateBtn.disabled = isLoading;
                resetBtn.disabled = isLoading;
                generateBtn.textContent = isLoading ? "Generating..." : "Generate Character";
            }

            function setImagePlaceholder(message) {
                imageBox.hidden = true;
                imageBox.removeAttribute("src");
                imageBox.alt = "";
                imagePlaceholderBox.textContent = message;
                imagePlaceholderBox.style.display = "block";
            }

            function setImageStatus(message) {
                imageStatusBox.textContent = message || "";
            }

            function setImageReady(imageDataUrl, character, revisedPrompt) {
                imageBox.src = imageDataUrl;
                imageBox.alt = character.name + " anime portrait";
                imageBox.hidden = false;
                imagePlaceholderBox.style.display = "none";
                setImageStatus(revisedPrompt
                    ? "Portrait generated successfully. OpenAI adjusted the image prompt."
                    : "Portrait generated successfully with OpenAI.");
            }

            function resetView() {
                lastCharacter = null;
                lastCopyText = "";
                showError("");
                emptyBox.hidden = false;
                contentBox.hidden = true;
                copyBtn.disabled = true;
                shareBtn.disabled = true;
                setImagePlaceholder("Generate a character to create an anime-style portrait with OpenAI.");
                setImageStatus("Images are generated server-side with your OpenAI API key.");
            }

            function titleCase(value) {
                return String(value || "")
                    .toLowerCase()
                    .replace(/\b\w/g, function (char) {
                        return char.toUpperCase();
                    });
            }

            function buildCopyText(character) {
                return [
                    character.name,
                    "Type: " + character.type,
                    "Age: " + character.age,
                    "Hair Color: " + character.hair_color,
                    "Eye Color: " + character.eye_color,
                    "Personality: " + character.personality,
                    "Special Ability: " + character.special_ability,
                    "Quick Insights:",
                    (character.quick_insights || []).map(function (item) {
                        return "- " + item;
                    }).join("\n")
                ].join("\n");
            }

            function renderCharacter(character) {
                lastCharacter = character;
                lastCopyText = buildCopyText(character);

                emptyBox.hidden = true;
                contentBox.hidden = false;
                copyBtn.disabled = false;
                shareBtn.disabled = false;

                nameBox.textContent = character.name;
                typePillBox.textContent = character.type;
                ageBox.textContent = String(character.age);
                hairColorBox.textContent = titleCase(character.hair_color);
                eyeColorBox.textContent = titleCase(character.eye_color);
                personalityBox.textContent = character.personality;
                abilityBox.textContent = character.special_ability;

                insightsBox.innerHTML = "";
                const insights = Array.isArray(character.quick_insights) ? character.quick_insights : [];
                for (const insight of insights) {
                    const item = document.createElement("li");
                    item.textContent = insight;
                    insightsBox.appendChild(item);
                }

                if (!insights.length) {
                    const item = document.createElement("li");
                    item.textContent = "Use this character's role and ability to shape their story arc.";
                    insightsBox.appendChild(item);
                }
            }

            async function copyText(text) {
                const value = String(text || "");
                if (!value) {
                    return;
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(value);
                    return;
                }

                const area = document.createElement("textarea");
                area.value = value;
                area.style.position = "fixed";
                area.style.left = "-9999px";
                document.body.appendChild(area);
                area.focus();
                area.select();
                document.execCommand("copy");
                document.body.removeChild(area);
            }

            async function shareCharacter() {
                if (!lastCopyText) {
                    return;
                }

                if (navigator.share) {
                    await navigator.share({
                        title: "Random Anime Character Generator",
                        text: lastCopyText,
                        url: window.location.href
                    });
                    return;
                }

                await copyText(lastCopyText + "\n" + window.location.href);
            }

            async function fetchCharacter() {
                const response = await fetch("/api/generator/random-anime-character", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({
                        characterType: characterType.value
                    })
                });

                const payload = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok || !payload.ok || !payload.character) {
                    throw new Error(payload.message || "Could not generate anime character.");
                }

                return payload.character;
            }

            async function fetchImage(character) {
                const requestId = ++imageRequestId;
                setImagePlaceholder("Generating an anime portrait for " + character.name + "...");
                setImageStatus("OpenAI is creating a matching anime character image.");

                try {
                    const response = await fetch("/api/generator/random-anime-character-image", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify(character)
                    });

                    const payload = await response.json().catch(function () {
                        return {};
                    });

                    if (requestId !== imageRequestId) {
                        return;
                    }

                    if (!response.ok || !payload.ok || !payload.image_data_url) {
                        setImagePlaceholder(payload.message || "Could not generate an anime portrait right now.");
                        setImageStatus("If this continues, check OPENAI_API_KEY and image model access.");
                        return;
                    }

                    setImageReady(payload.image_data_url, character, payload.revised_prompt);
                } catch (error) {
                    if (requestId !== imageRequestId) {
                        return;
                    }

                    setImagePlaceholder("Could not generate an anime portrait right now.");
                    setImageStatus("If this continues, check OPENAI_API_KEY and image model access.");
                }
            }

            async function generateCharacter() {
                showError("");
                setLoadingState(true);

                try {
                    const character = await fetchCharacter();
                    renderCharacter(character);
                    await fetchImage(character);
                } catch (error) {
                    showError(error.message || "Could not generate anime character.");
                } finally {
                    setLoadingState(false);
                }
            }

            copyBtn.addEventListener("click", async function () {
                if (!lastCopyText) {
                    return;
                }

                await copyText(lastCopyText);
                copyBtn.textContent = "Copied";
                window.setTimeout(function () {
                    copyBtn.textContent = "Copy";
                }, 1200);
            });

            shareBtn.addEventListener("click", async function () {
                try {
                    await shareCharacter();
                    shareBtn.textContent = "Shared";
                    window.setTimeout(function () {
                        shareBtn.textContent = "Share";
                    }, 1200);
                } catch (error) {
                    showError("Sharing was cancelled or unavailable.");
                }
            });

            generateBtn.addEventListener("click", function () {
                void generateCharacter();
            });

            resetBtn.addEventListener("click", function () {
                characterType.value = "any";
                resetView();
            });

            resetView();
        })();
    </script>
@endsection

