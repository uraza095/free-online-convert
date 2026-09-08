@extends('layouts.app', ['title' => ($tool['label'] ?? 'Random Car Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .rcgWrap {
            max-width: 980px;
            margin: 0 auto;
        }

        .rcgTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .rcgSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 760px;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .rcgCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .rcgGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 760px) {
            .rcgGrid {
                grid-template-columns: 1fr;
            }
        }

        .rcgFieldWrap {
            display: grid;
            gap: 8px;
        }

        .rcgLabel {
            font-size: 12px;
            font-weight: 900;
            color: #64748b;
            letter-spacing: 0.06em;
        }

        .rcgField,
        .rcgSelect {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .rcgField:focus,
        .rcgSelect:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .rcgChecks {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .rcgCheck {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 10px 14px;
            background: #ffffff;
            font-weight: 800;
            color: #0f172a;
        }

        .rcgActionRow {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 12px;
            align-items: center;
        }

        @media (max-width: 760px) {
            .rcgActionRow {
                grid-template-columns: 1fr;
            }
        }

        .rcgPrimaryBtn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px 14px;
            background: #047857;
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            height: 54px;
            box-shadow: 0 14px 30px rgba(4, 120, 87, 0.18);
            font-size: 16px;
        }

        .rcgSecondaryBtn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            font-weight: 900;
            color: #0f172a;
            height: 54px;
            white-space: nowrap;
        }

        .rcgSecondaryBtn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .rcgError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .rcgResult {
            margin-top: 16px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 14px;
            padding: 18px;
        }

        .rcgResultTop {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .rcgResultTitle {
            margin: 0;
            font-weight: 900;
            font-size: 14px;
            color: #0f172a;
        }

        .rcgMain {
            margin-top: 12px;
            font-weight: 900;
            color: #0f172a;
            font-size: 28px;
            letter-spacing: -0.02em;
        }

        .rcgMeta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .rcgPill {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid #dbe4ee;
            background: #ffffff;
            font-size: 12px;
            font-weight: 900;
            color: #0f172a;
        }

        .rcgDetailsGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 14px;
        }

        @media (max-width: 760px) {
            .rcgDetailsGrid {
                grid-template-columns: 1fr;
            }
        }

        .rcgPanel {
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            background: #ffffff;
            padding: 14px;
        }

        .rcgPanelTitle {
            margin: 0 0 8px 0;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 0.06em;
            color: #64748b;
        }

        .rcgList,
        .rcgFactList {
            margin: 0;
            padding-left: 18px;
            color: #334155;
            font-size: 14px;
            line-height: 1.6;
        }

        .rcgPlaceholder {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            padding: 12px 0 4px 0;
        }

        .rcgImageCard {
            margin-top: 14px;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            background: #ffffff;
            padding: 14px;
        }

        .rcgImageFrame {
            margin-top: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
            min-height: 320px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rcgImage {
            width: 100%;
            height: auto;
            display: block;
        }

        .rcgImagePlaceholder {
            padding: 28px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            font-weight: 700;
        }

        .rcgImageStatus {
            margin-top: 10px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .rcgNotes {
            margin-top: 18px;
            display: grid;
            gap: 12px;
        }

        .rcgNote {
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: #ffffff;
            padding: 14px;
        }

        .rcgNote h3 {
            margin: 0 0 8px 0;
            font-size: 15px;
        }

        .rcgNote p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>

    <div class="rcgWrap">
        <h1 class="rcgTitle">{{ $tool['label'] ?? 'Random Car Generator' }}</h1>
        <p class="rcgSub">
            Pick a year range and vehicle type, then generate one random car in your browser. Turn on Specs to see brand country,
            founding year, and specialties. Turn on Facts for short brand or model notes.
        </p>

        <div class="rcgCard">
            <div class="rcgGrid">
                <div class="rcgFieldWrap">
                    <label class="rcgLabel" for="rcgYearMin">YEAR RANGE START</label>
                    <input class="rcgField" id="rcgYearMin" type="number" min="1950" max="2026" step="1" value="2000">
                </div>
                <div class="rcgFieldWrap">
                    <label class="rcgLabel" for="rcgYearMax">YEAR RANGE END</label>
                    <input class="rcgField" id="rcgYearMax" type="number" min="1950" max="2026" step="1" value="2024">
                </div>
            </div>

            <div class="rcgGrid" style="margin-top: 16px;">
                <div class="rcgFieldWrap">
                    <label class="rcgLabel" for="rcgType">VEHICLE TYPE</label>
                    <select class="rcgSelect" id="rcgType">
                        <option value="any">Any vehicle type</option>
                        <option value="sedan">Sedan</option>
                        <option value="suv">SUV</option>
                        <option value="truck">Truck</option>
                        <option value="coupe">Coupe</option>
                        <option value="hatchback">Hatchback</option>
                        <option value="wagon">Wagon</option>
                        <option value="van">Van</option>
                        <option value="convertible">Convertible</option>
                        <option value="sports">Sports Car</option>
                        <option value="ev">EV</option>
                    </select>
                </div>
                <div class="rcgFieldWrap">
                    <label class="rcgLabel">OPTIONS</label>
                    <div class="rcgChecks">
                        <label class="rcgCheck">
                            <input id="rcgSpecs" type="checkbox" checked>
                            Specs
                        </label>
                        <label class="rcgCheck">
                            <input id="rcgFacts" type="checkbox" checked>
                            Facts
                        </label>
                    </div>
                </div>
            </div>

            <div class="rcgActionRow">
                <button id="rcgGenerate" class="rcgPrimaryBtn" type="button">Generate Random Car</button>
                <button id="rcgCopy" class="rcgSecondaryBtn" type="button" disabled>Copy</button>
                <button id="rcgShare" class="rcgSecondaryBtn" type="button" disabled>Share</button>
            </div>

            <div id="rcgError" class="rcgError"></div>

            <div class="rcgResult">
                <div class="rcgResultTop">
                    <p class="rcgResultTitle">Result</p>
                </div>
                <div id="rcgMain" class="rcgMain">No car generated yet.</div>
                <div id="rcgMeta" class="rcgMeta"></div>
                <div id="rcgDetails" class="rcgDetailsGrid"></div>
                <div class="rcgImageCard">
                    <p class="rcgPanelTitle">AI IMAGE</p>
                    <div class="rcgImageFrame">
                        <img id="rcgImage" class="rcgImage" alt="" hidden>
                        <div id="rcgImagePlaceholder" class="rcgImagePlaceholder">
                            Click Generate Random Car to create an AI image for the selected car.
                        </div>
                    </div>
                    <div id="rcgImageStatus" class="rcgImageStatus">
                        Images are generated server-side with your OpenAI API key.
                    </div>
                </div>
            </div>
        </div>

        <div class="rcgNotes">
            <div class="rcgNote">
                <h3>How it works</h3>
                <p>The tool picks one make and model from a built-in list, then chooses a year inside your selected range.</p>
            </div>
            <div class="rcgNote">
                <h3>Private by default</h3>
                <p>Everything runs in your browser. Your choices are not sent to a server or stored.</p>
            </div>
            <div class="rcgNote">
                <h3>Limits and accuracy</h3>
                <p>The list is curated and not exhaustive. Year picks are matched to a model era in the tool, but exact market availability can vary.</p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const yearMinInput = document.getElementById("rcgYearMin");
            const yearMaxInput = document.getElementById("rcgYearMax");
            const typeInput = document.getElementById("rcgType");
            const specsInput = document.getElementById("rcgSpecs");
            const factsInput = document.getElementById("rcgFacts");
            const generateBtn = document.getElementById("rcgGenerate");
            const copyBtn = document.getElementById("rcgCopy");
            const shareBtn = document.getElementById("rcgShare");
            const errorBox = document.getElementById("rcgError");
            const mainBox = document.getElementById("rcgMain");
            const metaBox = document.getElementById("rcgMeta");
            const detailsBox = document.getElementById("rcgDetails");
            const imageBox = document.getElementById("rcgImage");
            const imagePlaceholderBox = document.getElementById("rcgImagePlaceholder");
            const imageStatusBox = document.getElementById("rcgImageStatus");
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            let lastResultText = "";
            let imageRequestId = 0;

            const brands = [
                {
                    make: "Toyota",
                    country: "Japan",
                    founded: 1937,
                    specialties: ["Reliability", "Hybrids", "SUVs"],
                    facts: ["Toyota introduced the Prius, one of the most recognizable hybrid nameplates.", "Land Cruiser is one of Toyota's longest-running utility lines."],
                    models: [
                        { name: "Corolla", type: "sedan", years: [1966, 2026], facts: ["Corolla has been one of the best-selling car names in the world."] },
                        { name: "Camry", type: "sedan", years: [1982, 2026] },
                        { name: "RAV4", type: "suv", years: [1994, 2026], facts: ["RAV4 helped popularize compact crossovers globally."] },
                        { name: "Supra", type: "sports", years: [1978, 2026], facts: ["Supra is widely associated with tuning culture and motorsport fandom."] }
                    ]
                },
                {
                    make: "Honda",
                    country: "Japan",
                    founded: 1948,
                    specialties: ["Efficient engines", "Sedans", "Compacts"],
                    facts: ["Honda grew from motorcycles into a major global auto brand."],
                    models: [
                        { name: "Civic", type: "hatchback", years: [1972, 2026], facts: ["Civic spans economy trims through performance variants like Type R."] },
                        { name: "Accord", type: "sedan", years: [1976, 2026] },
                        { name: "CR-V", type: "suv", years: [1995, 2026] }
                    ]
                },
                {
                    make: "Ford",
                    country: "United States",
                    founded: 1903,
                    specialties: ["Trucks", "Performance", "Utility vehicles"],
                    facts: ["Ford helped scale mass automobile production in the early 20th century."],
                    models: [
                        { name: "F-150", type: "truck", years: [1975, 2026], facts: ["F-Series has been a sales leader in the US market for decades."] },
                        { name: "Mustang", type: "coupe", years: [1964, 2026], facts: ["Mustang is one of the most iconic pony cars."] },
                        { name: "Explorer", type: "suv", years: [1990, 2026] },
                        { name: "Mach-E", type: "ev", years: [2021, 2026] }
                    ]
                },
                {
                    make: "Chevrolet",
                    country: "United States",
                    founded: 1911,
                    specialties: ["Pickups", "Performance", "Mainstream family cars"],
                    facts: ["Chevrolet has offered everything from work trucks to sports cars."],
                    models: [
                        { name: "Silverado", type: "truck", years: [1999, 2026] },
                        { name: "Corvette", type: "sports", years: [1953, 2026], facts: ["Corvette has remained a defining American sports car line."] },
                        { name: "Tahoe", type: "suv", years: [1995, 2026] },
                        { name: "Bolt EV", type: "ev", years: [2016, 2026] }
                    ]
                },
                {
                    make: "BMW",
                    country: "Germany",
                    founded: 1916,
                    specialties: ["Luxury", "Performance sedans", "Driver-focused engineering"],
                    facts: ["BMW began as an aircraft engine manufacturer before focusing on cars and motorcycles."],
                    models: [
                        { name: "3 Series", type: "sedan", years: [1975, 2026] },
                        { name: "5 Series", type: "sedan", years: [1972, 2026] },
                        { name: "X5", type: "suv", years: [1999, 2026] },
                        { name: "Z4", type: "convertible", years: [2002, 2026] }
                    ]
                },
                {
                    make: "Mercedes-Benz",
                    country: "Germany",
                    founded: 1926,
                    specialties: ["Luxury", "Safety", "Executive vehicles"],
                    facts: ["Mercedes-Benz traces its roots to some of the earliest automobiles."],
                    models: [
                        { name: "C-Class", type: "sedan", years: [1993, 2026] },
                        { name: "E-Class", type: "wagon", years: [1993, 2026] },
                        { name: "GLE", type: "suv", years: [2015, 2026] },
                        { name: "SL", type: "convertible", years: [1954, 2026] }
                    ]
                },
                {
                    make: "Audi",
                    country: "Germany",
                    founded: 1909,
                    specialties: ["Luxury", "Quattro AWD", "Technology"],
                    facts: ["Audi is strongly associated with all-wheel-drive performance through Quattro."],
                    models: [
                        { name: "A4", type: "sedan", years: [1994, 2026] },
                        { name: "Q5", type: "suv", years: [2008, 2026] },
                        { name: "TT", type: "coupe", years: [1998, 2023] },
                        { name: "e-tron GT", type: "ev", years: [2021, 2026] }
                    ]
                },
                {
                    make: "Volkswagen",
                    country: "Germany",
                    founded: 1937,
                    specialties: ["Compacts", "Hatchbacks", "Global platforms"],
                    facts: ["Volkswagen Beetle became one of the most recognizable cars ever built."],
                    models: [
                        { name: "Golf", type: "hatchback", years: [1974, 2026], facts: ["Golf includes economy, GTI, and R performance variants."] },
                        { name: "Passat", type: "wagon", years: [1973, 2024] },
                        { name: "Tiguan", type: "suv", years: [2007, 2026] },
                        { name: "ID.4", type: "ev", years: [2021, 2026] }
                    ]
                },
                {
                    make: "Subaru",
                    country: "Japan",
                    founded: 1953,
                    specialties: ["AWD", "Wagons", "Adventure-ready vehicles"],
                    facts: ["Subaru is known for boxer engines and standard all-wheel drive on many models."],
                    models: [
                        { name: "Outback", type: "wagon", years: [1994, 2026] },
                        { name: "Forester", type: "suv", years: [1997, 2026] },
                        { name: "BRZ", type: "sports", years: [2012, 2026] },
                        { name: "Impreza", type: "hatchback", years: [1992, 2026] }
                    ]
                },
                {
                    make: "Nissan",
                    country: "Japan",
                    founded: 1933,
                    specialties: ["Crossovers", "Mainstream sedans", "Sports coupes"],
                    facts: ["Nissan has a long performance history through Z cars and GT-R models."],
                    models: [
                        { name: "Altima", type: "sedan", years: [1992, 2026] },
                        { name: "Rogue", type: "suv", years: [2007, 2026] },
                        { name: "Leaf", type: "ev", years: [2010, 2026], facts: ["Leaf was one of the first mass-market modern EV hatchbacks."] },
                        { name: "Z", type: "coupe", years: [1969, 2026] }
                    ]
                },
                {
                    make: "Hyundai",
                    country: "South Korea",
                    founded: 1967,
                    specialties: ["Value", "Crossovers", "EVs"],
                    facts: ["Hyundai expanded rapidly from budget cars into mainstream and premium segments."],
                    models: [
                        { name: "Elantra", type: "sedan", years: [1990, 2026] },
                        { name: "Tucson", type: "suv", years: [2004, 2026] },
                        { name: "Ioniq 5", type: "ev", years: [2021, 2026], facts: ["Ioniq 5 stands out for its retro-futuristic styling and dedicated EV platform."] },
                        { name: "Veloster", type: "hatchback", years: [2011, 2022] }
                    ]
                },
                {
                    make: "Kia",
                    country: "South Korea",
                    founded: 1944,
                    specialties: ["Crossovers", "Value", "EVs"],
                    facts: ["Kia has grown into a global volume brand with a strong SUV lineup."],
                    models: [
                        { name: "K5", type: "sedan", years: [2020, 2026] },
                        { name: "Sportage", type: "suv", years: [1993, 2026] },
                        { name: "EV6", type: "ev", years: [2021, 2026] },
                        { name: "Carnival", type: "van", years: [1998, 2026] }
                    ]
                },
                {
                    make: "Porsche",
                    country: "Germany",
                    founded: 1931,
                    specialties: ["Sports cars", "Performance engineering", "Luxury"],
                    facts: ["Porsche is closely associated with rear-engine sports cars and endurance racing."],
                    models: [
                        { name: "911", type: "sports", years: [1964, 2026], facts: ["911 has kept a recognizable silhouette across generations."] },
                        { name: "Cayenne", type: "suv", years: [2002, 2026] },
                        { name: "Taycan", type: "ev", years: [2019, 2026] },
                        { name: "Boxster", type: "convertible", years: [1996, 2026] }
                    ]
                },
                {
                    make: "Mazda",
                    country: "Japan",
                    founded: 1920,
                    specialties: ["Driver engagement", "Lightweight cars", "Crossovers"],
                    facts: ["Mazda is often praised for steering feel and balance in mainstream segments."],
                    models: [
                        { name: "Mazda3", type: "hatchback", years: [2003, 2026] },
                        { name: "CX-5", type: "suv", years: [2012, 2026] },
                        { name: "MX-5 Miata", type: "convertible", years: [1989, 2026], facts: ["Miata is one of the best-known lightweight roadsters in modern car culture."] },
                        { name: "Mazda6", type: "sedan", years: [2002, 2024] }
                    ]
                },
                {
                    make: "Tesla",
                    country: "United States",
                    founded: 2003,
                    specialties: ["Electric vehicles", "Software", "Charging networks"],
                    facts: ["Tesla pushed EVs into the mainstream luxury and performance conversation."],
                    models: [
                        { name: "Model 3", type: "ev", years: [2017, 2026] },
                        { name: "Model S", type: "ev", years: [2012, 2026] },
                        { name: "Model Y", type: "suv", years: [2020, 2026] },
                        { name: "Cybertruck", type: "truck", years: [2023, 2026] }
                    ]
                }
            ];

            function show(el) {
                el.style.display = "block";
            }

            function hide(el) {
                el.style.display = "none";
            }

            function setError(message) {
                errorBox.textContent = message || "";
                if (message) {
                    show(errorBox);
                } else {
                    hide(errorBox);
                }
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

            function setImageLoading(result) {
                setImagePlaceholder("Generating an AI image for " + result.year + " " + result.brand.make + " " + result.model.name + "...");
                setImageStatus("OpenAI is creating a matching car image.");
            }

            function setImageReady(imageDataUrl, result, revisedPrompt) {
                imageBox.src = imageDataUrl;
                imageBox.alt = result.year + " " + result.brand.make + " " + result.model.name;
                imageBox.hidden = false;
                imagePlaceholderBox.style.display = "none";
                setImageStatus(revisedPrompt
                    ? "Image generated successfully. OpenAI adjusted the prompt for image quality."
                    : "Image generated successfully with OpenAI.");
            }

            function setImageError(message) {
                setImagePlaceholder(message);
                setImageStatus("If this keeps happening, verify OPENAI_API_KEY and image model access.");
            }

            function randomInt(min, max) {
                const lo = Math.min(min, max);
                const hi = Math.max(min, max);
                const span = hi - lo + 1;
                if (span <= 0) {
                    return lo;
                }
                const cryptoObj = window.crypto || window.msCrypto;
                if (cryptoObj && cryptoObj.getRandomValues) {
                    const buf = new Uint32Array(1);
                    const limit = Math.floor(0xffffffff / span) * span;
                    while (true) {
                        cryptoObj.getRandomValues(buf);
                        const value = buf[0];
                        if (value < limit) {
                            return lo + (value % span);
                        }
                    }
                }
                return lo + Math.floor(Math.random() * span);
            }

            function pickRandom(items) {
                if (!items.length) {
                    return null;
                }
                return items[randomInt(0, items.length - 1)];
            }

            function buildCandidates(yearMin, yearMax, vehicleType) {
                const results = [];

                for (const brand of brands) {
                    for (const model of brand.models) {
                        if (vehicleType !== "any" && model.type !== vehicleType) {
                            continue;
                        }

                        const overlapMin = Math.max(yearMin, model.years[0]);
                        const overlapMax = Math.min(yearMax, model.years[1]);
                        if (overlapMin > overlapMax) {
                            continue;
                        }

                        results.push({
                            brand,
                            model,
                            yearMin: overlapMin,
                            yearMax: overlapMax
                        });
                    }
                }

                return results;
            }

            function renderResult(result, includeSpecs, includeFacts) {
                mainBox.textContent = result.year + " " + result.brand.make + " " + result.model.name;
                metaBox.innerHTML = "";
                detailsBox.innerHTML = "";

                const pills = [
                    "Type: " + formatType(result.model.type),
                    "Year Range: " + result.yearMin + "-" + result.yearMax
                ];

                for (const pill of pills) {
                    const el = document.createElement("span");
                    el.className = "rcgPill";
                    el.textContent = pill;
                    metaBox.appendChild(el);
                }

                if (includeSpecs) {
                    const panel = document.createElement("div");
                    panel.className = "rcgPanel";
                    panel.innerHTML =
                        '<p class="rcgPanelTitle">SPECS</p>' +
                        '<ul class="rcgList">' +
                        "<li>Country: " + escapeHtml(result.brand.country) + "</li>" +
                        "<li>Founded: " + escapeHtml(String(result.brand.founded)) + "</li>" +
                        "<li>Specialties: " + escapeHtml(result.brand.specialties.join(", ")) + "</li>" +
                        "</ul>";
                    detailsBox.appendChild(panel);
                }

                if (includeFacts) {
                    const factPool = [];
                    if (Array.isArray(result.brand.facts)) {
                        factPool.push.apply(factPool, result.brand.facts);
                    }
                    if (Array.isArray(result.model.facts)) {
                        factPool.push.apply(factPool, result.model.facts);
                    }

                    const panel = document.createElement("div");
                    panel.className = "rcgPanel";

                    if (factPool.length) {
                        const items = factPool.slice(0, 3).map(function (fact) {
                            return "<li>" + escapeHtml(fact) + "</li>";
                        }).join("");
                        panel.innerHTML =
                            '<p class="rcgPanelTitle">FACTS</p>' +
                            '<ul class="rcgFactList">' + items + "</ul>";
                    } else {
                        panel.innerHTML =
                            '<p class="rcgPanelTitle">FACTS</p>' +
                            '<div class="rcgPlaceholder">No extra facts are available for this pick yet.</div>';
                    }

                    detailsBox.appendChild(panel);
                }

                lastResultText = buildCopyText(result, includeSpecs, includeFacts);
                copyBtn.disabled = false;
                shareBtn.disabled = false;
            }

            function formatType(type) {
                const map = {
                    suv: "SUV",
                    ev: "EV",
                    sports: "Sports Car"
                };
                return map[type] || type.charAt(0).toUpperCase() + type.slice(1);
            }

            function buildCopyText(result, includeSpecs, includeFacts) {
                const lines = [
                    result.year + " " + result.brand.make + " " + result.model.name,
                    "Type: " + formatType(result.model.type)
                ];

                if (includeSpecs) {
                    lines.push("Country: " + result.brand.country);
                    lines.push("Founded: " + result.brand.founded);
                    lines.push("Specialties: " + result.brand.specialties.join(", "));
                }

                if (includeFacts) {
                    const factPool = [];
                    if (Array.isArray(result.brand.facts)) {
                        factPool.push.apply(factPool, result.brand.facts);
                    }
                    if (Array.isArray(result.model.facts)) {
                        factPool.push.apply(factPool, result.model.facts);
                    }

                    if (factPool.length) {
                        lines.push("Facts: " + factPool.slice(0, 3).join(" | "));
                    }
                }

                return lines.join("\n");
            }

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/\"/g, "&quot;")
                    .replace(/'/g, "&#039;");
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

            async function shareResult() {
                if (!lastResultText) {
                    return;
                }

                if (navigator.share) {
                    await navigator.share({
                        title: "Random Car Generator",
                        text: lastResultText,
                        url: window.location.href
                    });
                    return;
                }

                await copyText(lastResultText + "\n" + window.location.href);
            }

            async function fetchCarImage(result) {
                const requestId = ++imageRequestId;
                setImageLoading(result);

                try {
                    const response = await fetch("/api/generator/random-car-image", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            make: result.brand.make,
                            model: result.model.name,
                            year: result.year,
                            type: formatType(result.model.type),
                            country: result.brand.country
                        })
                    });

                    const payload = await response.json().catch(function () {
                        return {};
                    });

                    if (requestId !== imageRequestId) {
                        return;
                    }

                    if (!response.ok || !payload.ok || !payload.image_data_url) {
                        setImageError(payload.message || "Could not generate a car image right now.");
                        return;
                    }

                    setImageReady(payload.image_data_url, result, payload.revised_prompt);
                } catch (error) {
                    if (requestId !== imageRequestId) {
                        return;
                    }

                    setImageError("Could not generate a car image right now.");
                }
            }

            function generate(withImage) {
                setError("");

                const rawMin = Number(yearMinInput.value);
                const rawMax = Number(yearMaxInput.value);

                if (!Number.isFinite(rawMin) || !Number.isFinite(rawMax)) {
                    setError("Please enter a valid year range.");
                    return;
                }

                const yearMin = Math.max(1950, Math.min(2026, Math.floor(Math.min(rawMin, rawMax))));
                const yearMax = Math.max(1950, Math.min(2026, Math.floor(Math.max(rawMin, rawMax))));
                const vehicleType = typeInput.value || "any";
                const candidates = buildCandidates(yearMin, yearMax, vehicleType);

                if (!candidates.length) {
                    setError("No cars match that year range and vehicle type. Try broadening the range or choosing Any vehicle type.");
                    return;
                }

                const picked = pickRandom(candidates);
                const year = randomInt(picked.yearMin, picked.yearMax);
                const result = {
                    brand: picked.brand,
                    model: picked.model,
                    year: year,
                    yearMin: yearMin,
                    yearMax: yearMax
                };

                renderResult(result, specsInput.checked, factsInput.checked);

                if (withImage) {
                    void fetchCarImage(result);
                } else {
                    setImagePlaceholder("Click Generate Random Car to create an AI image for this car.");
                    setImageStatus("Images are generated server-side with your OpenAI API key.");
                }
            }

            copyBtn.addEventListener("click", async function () {
                if (!lastResultText) {
                    return;
                }
                await copyText(lastResultText);
                copyBtn.textContent = "Copied";
                window.setTimeout(function () {
                    copyBtn.textContent = "Copy";
                }, 1200);
            });

            shareBtn.addEventListener("click", async function () {
                try {
                    await shareResult();
                    shareBtn.textContent = "Shared";
                    window.setTimeout(function () {
                        shareBtn.textContent = "Share";
                    }, 1200);
                } catch (error) {
                    setError("Sharing was cancelled or unavailable.");
                }
            });

            generateBtn.addEventListener("click", function () {
                generate(true);
            });
            generate(false);
        })();
    </script>
@endsection
