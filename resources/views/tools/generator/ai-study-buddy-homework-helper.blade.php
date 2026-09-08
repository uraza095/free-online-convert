@extends('layouts.app', ['title' => ($tool['label'] ?? 'AI Study Buddy & Homework Helper') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $subjectOptions = [
            ['value' => 'general', 'label' => 'General'],
            ['value' => 'math', 'label' => 'Math'],
            ['value' => 'science', 'label' => 'Science'],
            ['value' => 'physics', 'label' => 'Physics'],
            ['value' => 'chemistry', 'label' => 'Chemistry'],
            ['value' => 'biology', 'label' => 'Biology'],
            ['value' => 'english', 'label' => 'English'],
            ['value' => 'history', 'label' => 'History'],
            ['value' => 'economics', 'label' => 'Economics'],
            ['value' => 'computer-science', 'label' => 'Computer Science'],
        ];

        $levelOptions = [
            ['value' => 'school', 'label' => 'School'],
            ['value' => 'college', 'label' => 'College'],
            ['value' => 'university', 'label' => 'University'],
        ];
    @endphp

    <style>
        .sbWrap {
            max-width: 1120px;
            margin: 0 auto;
        }

        .sbHero {
            text-align: center;
            margin-bottom: 24px;
        }

        .sbBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: rgba(124, 58, 237, 0.1);
            color: #6d28d9;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .sbTitle {
            margin: 14px 0 0 0;
            font-size: 38px;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .sbSub {
            max-width: 820px;
            margin: 14px auto 0 auto;
            color: #475569;
            font-size: 15px;
            line-height: 1.65;
        }

        .sbGrid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .sbGrid {
                grid-template-columns: 1fr;
            }
        }

        .sbCard {
            background: #ffffff;
            border: 1px solid #e7ecf4;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.05);
        }

        .sbSectionTitle {
            margin: 0 0 14px 0;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .sbFieldLabel {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .sbField,
        .sbTextArea {
            width: 100%;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .sbField:focus,
        .sbTextArea:focus {
            border-color: rgba(124, 58, 237, 0.45);
            box-shadow: 0 14px 30px rgba(124, 58, 237, 0.12);
        }

        .sbTextArea {
            min-height: 180px;
            resize: vertical;
            line-height: 1.55;
        }

        .sbFormGrid {
            display: grid;
            gap: 14px;
        }

        .sbRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .sbRow2 {
                grid-template-columns: 1fr;
            }
        }

        .sbBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(124, 58, 237, 0.22);
        }

        .sbBtn[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .sbHint {
            margin-top: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e7ecf4;
            padding: 14px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .sbError {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 13px;
        }

        .sbEmpty {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            padding: 40px 18px;
            border: 1px dashed #dbe4f0;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfcff 0%, #f8fbff 100%);
        }

        .sbPanels {
            display: grid;
            gap: 14px;
        }

        .sbResultHead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
        }

        .sbResultTitle {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            color: #0f172a;
        }

        .sbCopyBtn {
            border: 1px solid #dbe4f0;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            white-space: nowrap;
        }

        .sbPanel {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 16px;
            background: #ffffff;
        }

        .sbPanelTitle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .sbPanelTitle h2 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
        }

        .sbText {
            color: #334155;
            font-size: 14px;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .sbList {
            display: grid;
            gap: 10px;
        }

        .sbPill {
            border: 1px solid #e7ecf4;
            border-radius: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.55;
        }

        .sbQaCard {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        }

        .sbQaCard h3 {
            margin: 0 0 8px 0;
            font-size: 15px;
            color: #0f172a;
        }
    </style>

    <div class="sbWrap">
        <div class="sbHero">
            <div class="sbBadge">Student Helper</div>
            <h1 class="sbTitle">{{ $tool['label'] ?? 'AI Study Buddy & Homework Helper' }}</h1>
            <p class="sbSub">
                Paste a question or concept and get simple explanations, step-by-step homework help, practice problems,
                flashcards, common mistake alerts, and motivation hooks for exams and peer progress.
            </p>
        </div>

        <div class="sbGrid">
            <div class="sbCard">
                <h2 class="sbSectionTitle">Ask Your Question</h2>
                <form id="sbForm" class="sbFormGrid" autocomplete="off">
                    <div>
                        <label class="sbFieldLabel" for="sbQuestion">Question or topic</label>
                        <textarea id="sbQuestion" name="question" class="sbTextArea" placeholder="Paste a homework question, concept, or topic you want explained. Example: Explain photosynthesis simply and give me practice questions for my biology exam." required></textarea>
                    </div>

                    <div class="sbRow2">
                        <div>
                            <label class="sbFieldLabel" for="sbSubject">Subject</label>
                            <select id="sbSubject" name="subject" class="sbField" required>
                                @foreach ($subjectOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'general')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="sbFieldLabel" for="sbLevel">Level</label>
                            <select id="sbLevel" name="level" class="sbField" required>
                                @foreach ($levelOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'school')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="sbFieldLabel" for="sbExamDays">Exam countdown in days</label>
                        <input id="sbExamDays" name="exam_days_left" class="sbField" type="number" min="0" max="365" placeholder="Example: 12">
                    </div>

                    <button id="sbBtn" class="sbBtn" type="submit">Generate Study Help</button>
                </form>

                <div class="sbHint">
                    Includes:
                    simple explanation, 5 learning steps, 4 practice problems with answers, 5 flashcards, 3 common mistakes, an exam countdown tip, and a peer comparison motivation tip.
                </div>

                <div id="sbError" class="sbError"></div>
            </div>

            <div class="sbCard">
                <h2 class="sbSectionTitle">Study Output</h2>
                <div id="sbResults" class="sbEmpty">
                    Your study helper package will appear here after generation.
                </div>
            </div>
        </div>
    </div>

    <script>
        const sbForm = document.getElementById("sbForm");
        const sbBtn = document.getElementById("sbBtn");
        const sbError = document.getElementById("sbError");
        const sbResults = document.getElementById("sbResults");

        function setLoading(isLoading) {
            sbBtn.disabled = isLoading;
            sbBtn.textContent = isLoading ? "Generating..." : "Generate Study Help";
        }

        function showError(message) {
            sbError.textContent = message;
            sbError.style.display = "block";
        }

        function hideError() {
            sbError.textContent = "";
            sbError.style.display = "none";
        }

        async function copyText(text, button) {
            try {
                await navigator.clipboard.writeText(String(text || ""));
                if (button) {
                    const original = button.textContent;
                    button.textContent = "Copied";
                    setTimeout(() => {
                        button.textContent = original;
                    }, 900);
                }
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        }

        function createCopyButton(text) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "sbCopyBtn";
            button.textContent = "Copy";
            button.addEventListener("click", () => copyText(text, button));
            return button;
        }

        function createPanel(title, contentNode, copyValue) {
            const panel = document.createElement("section");
            panel.className = "sbPanel";

            const head = document.createElement("div");
            head.className = "sbPanelTitle";

            const heading = document.createElement("h2");
            heading.textContent = title;
            head.appendChild(heading);

            if (copyValue) {
                head.appendChild(createCopyButton(copyValue));
            }

            panel.appendChild(head);
            panel.appendChild(contentNode);
            return panel;
        }

        function createTextNode(text) {
            const node = document.createElement("div");
            node.className = "sbText";
            node.textContent = String(text || "");
            return node;
        }

        function createList(items) {
            const list = document.createElement("div");
            list.className = "sbList";
            for (const item of items) {
                const row = document.createElement("div");
                row.className = "sbPill";
                row.textContent = String(item || "");
                list.appendChild(row);
            }
            return list;
        }

        function renderResults(result) {
            sbResults.className = "";
            sbResults.innerHTML = "";

            const wrapper = document.createElement("div");
            wrapper.className = "sbPanels";

            const head = document.createElement("div");
            head.className = "sbResultHead";

            const titleBox = document.createElement("div");
            const title = document.createElement("h2");
            title.className = "sbResultTitle";
            title.textContent = String(result.headline || "AI Study Buddy");
            titleBox.appendChild(title);
            head.appendChild(titleBox);
            head.appendChild(createCopyButton(buildFullText(result)));

            wrapper.appendChild(head);
            wrapper.appendChild(createPanel("Simple Explanation", createTextNode(result.simple_explanation || ""), result.simple_explanation || ""));
            wrapper.appendChild(createPanel("Step-by-Step Help", createList(result.step_by_step_help || []), (result.step_by_step_help || []).join("\n")));

            const practiceBox = document.createElement("div");
            practiceBox.className = "sbList";
            for (const item of (result.practice_problems || [])) {
                const card = document.createElement("div");
                card.className = "sbQaCard";

                const question = document.createElement("h3");
                question.textContent = String(item.question || "");
                card.appendChild(question);

                const answer = document.createElement("div");
                answer.className = "sbText";
                answer.textContent = String(item.answer || "");
                card.appendChild(answer);

                practiceBox.appendChild(card);
            }
            wrapper.appendChild(createPanel("Practice Problems", practiceBox, buildPracticeText(result.practice_problems || [])));

            const flashcardBox = document.createElement("div");
            flashcardBox.className = "sbList";
            for (const item of (result.flashcards || [])) {
                const card = document.createElement("div");
                card.className = "sbQaCard";

                const front = document.createElement("h3");
                front.textContent = "Front: " + String(item.front || "");
                card.appendChild(front);

                const back = document.createElement("div");
                back.className = "sbText";
                back.textContent = "Back: " + String(item.back || "");
                card.appendChild(back);

                flashcardBox.appendChild(card);
            }
            wrapper.appendChild(createPanel("Flashcards", flashcardBox, buildFlashcardsText(result.flashcards || [])));

            wrapper.appendChild(createPanel("Common Mistakes", createList(result.common_mistakes || []), (result.common_mistakes || []).join("\n")));
            wrapper.appendChild(createPanel("Exam Countdown Tip", createTextNode(result.exam_countdown_tip || ""), result.exam_countdown_tip || ""));
            wrapper.appendChild(createPanel("Peer Comparison Motivation", createTextNode(result.peer_comparison_tip || ""), result.peer_comparison_tip || ""));

            sbResults.appendChild(wrapper);
        }

        function buildPracticeText(items) {
            return (items || []).map((item, index) => {
                return [
                    "Problem " + (index + 1) + ": " + String(item.question || ""),
                    "Answer: " + String(item.answer || ""),
                ].join("\n");
            }).join("\n\n");
        }

        function buildFlashcardsText(items) {
            return (items || []).map((item, index) => {
                return [
                    "Flashcard " + (index + 1),
                    "Front: " + String(item.front || ""),
                    "Back: " + String(item.back || ""),
                ].join("\n");
            }).join("\n\n");
        }

        function buildFullText(result) {
            return [
                "Headline: " + String(result.headline || ""),
                "",
                "Simple Explanation:",
                String(result.simple_explanation || ""),
                "",
                "Step-by-Step Help:",
                ...((result.step_by_step_help || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Practice Problems:",
                buildPracticeText(result.practice_problems || []),
                "",
                "Flashcards:",
                buildFlashcardsText(result.flashcards || []),
                "",
                "Common Mistakes:",
                ...((result.common_mistakes || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Exam Countdown Tip:",
                String(result.exam_countdown_tip || ""),
                "",
                "Peer Comparison Motivation:",
                String(result.peer_comparison_tip || ""),
            ].join("\n");
        }

        sbForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            hideError();

            const question = document.getElementById("sbQuestion").value.trim();
            const subject = document.getElementById("sbSubject").value;
            const level = document.getElementById("sbLevel").value;
            const examDaysRaw = document.getElementById("sbExamDays").value.trim();
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            if (!question) {
                showError("Please enter a question or topic first.");
                return;
            }

            const payload = {
                question,
                subject,
                level,
            };

            if (examDaysRaw !== "") {
                payload.exam_days_left = Number(examDaysRaw);
            }

            setLoading(true);
            try {
                const response = await fetch("/api/generator/ai-study-buddy-homework-helper", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json().catch(() => null);
                if (!response.ok || !data || !data.ok || !data.result) {
                    showError((data && data.message) || "Failed to generate the study helper package.");
                    return;
                }

                renderResults(data.result);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
