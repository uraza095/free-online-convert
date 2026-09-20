@extends('layouts.app', ['title' => ($tool['label'] ?? 'Schema.org JSON-LD Generator') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .schemaToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .schemaHero {
        text-align: center;
        margin-bottom: 30px;
    }

    .schemaBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(255, 107, 0, 0.1);
        color: #ff6b00;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(255, 107, 0, 0.2);
        margin-bottom: 12px;
    }

    .schemaTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .schemaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .schemaGrid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        gap: 28px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .schemaGrid {
            grid-template-columns: 1fr;
        }
    }

    .schemaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
    }

    .schemaTabsHeader {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        background: #f1f5f9;
        padding: 6px;
        border-radius: 16px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }

    .schemaTabBtn {
        flex: 1 0 auto;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .schemaTabBtn:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.7);
    }

    .schemaTabBtn.active {
        background: #ffffff;
        color: #ff6b00;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .schemaFormGroup {
        margin-bottom: 16px;
    }

    .schemaLabel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .schemaLabel span.req {
        color: #ef4444;
        margin-left: 2px;
    }

    .schemaInput, .schemaSelect, .schemaTextarea {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 14px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        font-family: inherit;
    }

    .schemaInput:focus, .schemaSelect:focus, .schemaTextarea:focus {
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
    }

    .schemaInput::placeholder, .schemaTextarea::placeholder {
        color: #94a3b8;
    }

    .schemaInputGroupRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    @media (max-width: 600px) {
        .schemaInputGroupRow {
            grid-template-columns: 1fr;
        }
    }

    .schemaItemBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
        position: relative;
    }

    .schemaItemHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
    }

    .schemaItemBadge {
        font-size: 11px;
        font-weight: 800;
        color: #ff6b00;
        background: rgba(255, 107, 0, 0.1);
        padding: 3px 8px;
        border-radius: 6px;
    }

    .schemaRemoveBtn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: color 0.15s;
    }

    .schemaRemoveBtn:hover {
        color: #ef4444;
    }

    .schemaAddBtn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        background: rgba(255, 107, 0, 0.08);
        border: 1px dashed #ff6b00;
        color: #ff6b00;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .schemaAddBtn:hover {
        background: rgba(255, 107, 0, 0.15);
    }

    /* Output Editor Styles */
    .schemaOutputCard {
        background: #0f172a;
        border-radius: 24px;
        border: 1px solid #1e293b;
        overflow: hidden;
        box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.4);
        position: sticky;
        top: 24px;
    }

    .schemaTerminalBar {
        background: #020617;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #1e293b;
        flex-wrap: wrap;
        gap: 10px;
    }

    .schemaTerminalDots {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .schemaDot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .schemaDotRed { background: #ef4444; }
    .schemaDotYellow { background: #f59e0b; }
    .schemaDotGreen { background: #10b981; }

    .schemaTerminalTag {
        color: #94a3b8;
        font-size: 11px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        margin-left: 6px;
    }

    .schemaModeToggle {
        display: flex;
        background: #1e293b;
        border-radius: 8px;
        padding: 2px;
        gap: 2px;
    }

    .schemaModeBtn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }

    .schemaModeBtn.active {
        background: #ff6b00;
        color: #ffffff;
    }

    .schemaCodeViewer {
        padding: 20px;
        margin: 0;
        background: #0f172a;
        color: #38bdf8;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12.5px;
        line-height: 1.65;
        overflow-x: auto;
        max-height: 480px;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .schemaCodeViewer .codeTag { color: #f43f5e; }
    .schemaCodeViewer .codeAttr { color: #fbbf24; }
    .schemaCodeViewer .codeVal { color: #34d399; }
    .schemaCodeViewer .codeKey { color: #93c5fd; }
    .schemaCodeViewer .codeStr { color: #a7f3d0; }
    .schemaCodeViewer .codeNum { color: #f472b6; }

    .schemaTerminalFooter {
        background: #020617;
        padding: 12px 18px;
        border-top: 1px solid #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .schemaActionBtn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 800;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
    }

    .schemaCopyBtn {
        background: #ff6b00;
        color: #ffffff;
        border: none;
    }

    .schemaCopyBtn:hover {
        background: #e05e00;
    }

    .schemaCopyBtn.copied {
        background: #10b981;
    }

    .schemaTestBtn {
        background: #1e293b;
        color: #f8fafc;
        border: 1px solid #334155;
    }

    .schemaTestBtn:hover {
        background: #334155;
        color: #ffffff;
    }

    .schemaTipsBox {
        margin-top: 20px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 16px;
        padding: 16px;
        color: #9a3412;
    }

    .schemaTipsTitle {
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #c2410c;
    }

    .schemaTipsText {
        font-size: 12px;
        line-height: 1.5;
        color: #7c2d12;
        margin: 0;
    }

    .schemaGuideSection {
        margin-top: 48px;
        padding-top: 36px;
        border-top: 1px solid #e2e8f0;
    }

    .schemaGuideGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 18px;
        margin: 20px 0;
    }

    .schemaGuideCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .schemaGuideCardTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .schemaGuideCardText {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
    }

    .schemaFaqItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .schemaFaqQuest {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        padding: 16px 20px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .schemaFaqQuest:hover {
        color: #ff6b00;
    }

    .schemaFaqAns {
        display: none;
        padding: 0 20px 16px 20px;
        font-size: 13px;
        color: #475569;
        line-height: 1.6;
        border-top: 1px solid #f1f5f9;
        margin-top: 4px;
        padding-top: 12px;
    }

    .schemaFaqAns.open {
        display: block;
    }
</style>

<div class="schemaToolWrap">
    <!-- Hero Header -->
    <div class="schemaHero">
        <div class="schemaBadge">
            <i class="fas fa-code"></i> Structured Data &bull; Google Rich Results
        </div>
        <h1 class="schemaTitle">Schema.org JSON-LD Generator</h1>
        <p class="schemaSub">
            Generate valid, Google-compliant JSON-LD structured data for FAQ, Article, Product, LocalBusiness, Breadcrumbs, Organization, HowTo, Recipe, and Person schemas with live syntax highlighting and 1-click clipboard export.
        </p>
    </div>

    <!-- Workspace Grid -->
    <div class="schemaGrid">
        <!-- LEFT: Schema Configuration Form -->
        <div class="schemaCard">
            <!-- Schema Type Tabs -->
            <div class="schemaTabsHeader" id="schemaTabs">
                <button type="button" class="schemaTabBtn active" data-tab="faq">
                    <i class="fas fa-question-circle"></i> FAQ
                </button>
                <button type="button" class="schemaTabBtn" data-tab="article">
                    <i class="fas fa-newspaper"></i> Article
                </button>
                <button type="button" class="schemaTabBtn" data-tab="product">
                    <i class="fas fa-shopping-bag"></i> Product
                </button>
                <button type="button" class="schemaTabBtn" data-tab="localbusiness">
                    <i class="fas fa-store"></i> Local Business
                </button>
                <button type="button" class="schemaTabBtn" data-tab="organization">
                    <i class="fas fa-building"></i> Organization
                </button>
                <button type="button" class="schemaTabBtn" data-tab="breadcrumb">
                    <i class="fas fa-sitemap"></i> Breadcrumbs
                </button>
                <button type="button" class="schemaTabBtn" data-tab="howto">
                    <i class="fas fa-list-ol"></i> How-To
                </button>
                <button type="button" class="schemaTabBtn" data-tab="recipe">
                    <i class="fas fa-utensils"></i> Recipe
                </button>
                <button type="button" class="schemaTabBtn" data-tab="person">
                    <i class="fas fa-user"></i> Person
                </button>
            </div>

            <!-- TAB 1: FAQ FORM -->
            <div id="tab-faq" class="schemaTabContent">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <span style="font-size: 13px; font-weight: 800; color: #334155; text-transform: uppercase;">
                        Question &amp; Answer Pairs (<span id="faqCount">2</span>)
                    </span>
                    <button type="button" class="schemaAddBtn" id="addFaqBtn">
                        <i class="fas fa-plus"></i> Add Question
                    </button>
                </div>

                <div id="faqContainer">
                    <!-- Dynamic FAQ items inserted here -->
                </div>
            </div>

            <!-- TAB 2: ARTICLE FORM -->
            <div id="tab-article" class="schemaTabContent" style="display: none;">
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Article Sub-Type</label>
                        <select class="schemaSelect" id="artType">
                            <option value="Article">Article (Standard)</option>
                            <option value="BlogPosting" selected>BlogPosting (Blog Post)</option>
                            <option value="NewsArticle">NewsArticle (Journalism/News)</option>
                            <option value="TechArticle">TechArticle (Technical Docs)</option>
                        </select>
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Canonical URL</label>
                        <input type="url" class="schemaInput" id="artUrl" placeholder="https://example.com/blog/article-slug" value="https://example.com/blog/schema-markup-guide-2026">
                    </div>
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Headline / Title <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="artHeadline" placeholder="Main article title" value="The Complete Guide to Schema Markup & JSON-LD in 2026">
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Description / Summary</label>
                    <textarea class="schemaTextarea" id="artDescription" rows="2" placeholder="Brief summary of what this article covers...">Learn how to implement Schema.org structured data and JSON-LD to unlock rich results in Google and boost organic CTR.</textarea>
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Featured Image URL</label>
                    <input type="url" class="schemaInput" id="artImage" placeholder="https://example.com/images/hero.jpg" value="https://example.com/images/schema-guide-hero.jpg">
                </div>

                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Author Name <span class="req">*</span></label>
                        <input type="text" class="schemaInput" id="artAuthorName" placeholder="e.g. Sarah Jenkins" value="Sarah Jenkins">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Author Type</label>
                        <select class="schemaSelect" id="artAuthorType">
                            <option value="Person" selected>Person</option>
                            <option value="Organization">Organization</option>
                        </select>
                    </div>
                </div>

                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Publisher Name <span class="req">*</span></label>
                        <input type="text" class="schemaInput" id="artPublisherName" placeholder="e.g. SearchPulse Media" value="SearchPulse Media">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Publisher Logo URL</label>
                        <input type="url" class="schemaInput" id="artPublisherLogo" placeholder="https://example.com/logo.png" value="https://example.com/logo.png">
                    </div>
                </div>

                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Date Published</label>
                        <input type="date" class="schemaInput" id="artDatePublished" value="2026-03-15">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Date Modified</label>
                        <input type="date" class="schemaInput" id="artDateModified" value="2026-03-20">
                    </div>
                </div>
            </div>

            <!-- TAB 3: PRODUCT FORM -->
            <div id="tab-product" class="schemaTabContent" style="display: none;">
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Product Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="prodName" placeholder="e.g. Ergonomic Lumbar Mesh Office Chair" value="Ergonomic Lumbar Mesh Office Chair Pro">
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Product Description</label>
                    <textarea class="schemaTextarea" id="prodDescription" rows="2" placeholder="Key product highlights, specifications, and warranty...">High-back breathable mesh ergonomic office chair with dynamic lumbar support and 4D armrests.</textarea>
                </div>

                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Brand Name <span class="req">*</span></label>
                        <input type="text" class="schemaInput" id="prodBrand" placeholder="e.g. ErgoMaster" value="ErgoMaster">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">SKU / Model Number</label>
                        <input type="text" class="schemaInput" id="prodSku" placeholder="e.g. ERGO-PRO-2026" value="ERGO-PRO-2026">
                    </div>
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Product Image URL</label>
                    <input type="url" class="schemaInput" id="prodImage" placeholder="https://example.com/products/chair.jpg" value="https://example.com/products/chair.jpg">
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; margin-bottom: 10px;">Pricing &amp; Availability Offer</div>
                    <div class="schemaInputGroupRow">
                        <div class="schemaFormGroup" style="margin-bottom: 0;">
                            <label class="schemaLabel">Price ($) <span class="req">*</span></label>
                            <input type="number" step="0.01" class="schemaInput" id="prodPrice" placeholder="249.99" value="249.99">
                        </div>
                        <div class="schemaFormGroup" style="margin-bottom: 0;">
                            <label class="schemaLabel">Currency</label>
                            <select class="schemaSelect" id="prodCurrency">
                                <option value="USD" selected>USD ($)</option>
                                <option value="EUR">EUR (€)</option>
                                <option value="GBP">GBP (£)</option>
                                <option value="CAD">CAD ($)</option>
                                <option value="AUD">AUD ($)</option>
                                <option value="PKR">PKR (₨)</option>
                                <option value="INR">INR (₹)</option>
                            </select>
                        </div>
                    </div>
                    <div class="schemaFormGroup" style="margin-top: 10px; margin-bottom: 0;">
                        <label class="schemaLabel">Stock Availability</label>
                        <select class="schemaSelect" id="prodAvailability">
                            <option value="https://schema.org/InStock" selected>In Stock</option>
                            <option value="https://schema.org/OutOfStock">Out of Stock</option>
                            <option value="https://schema.org/PreOrder">Pre-Order</option>
                            <option value="https://schema.org/Discontinued">Discontinued</option>
                        </select>
                    </div>
                </div>

                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Star Rating (1 - 5)</label>
                        <input type="number" step="0.1" min="1" max="5" class="schemaInput" id="prodRatingValue" placeholder="4.9" value="4.9">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Review Count</label>
                        <input type="number" min="1" class="schemaInput" id="prodReviewCount" placeholder="185" value="185">
                    </div>
                </div>
            </div>

            <!-- TAB 4: LOCAL BUSINESS FORM -->
            <div id="tab-localbusiness" class="schemaTabContent" style="display: none;">
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Business Category</label>
                        <select class="schemaSelect" id="localType">
                            <option value="LocalBusiness">LocalBusiness (General)</option>
                            <option value="Restaurant" selected>Restaurant / Cafe / Bakery</option>
                            <option value="Dentist">Dentist / Dental Practice</option>
                            <option value="MedicalBusiness">Medical Clinic / Physician</option>
                            <option value="RealEstateAgent">Real Estate Agency</option>
                            <option value="LegalService">Legal Service / Attorney</option>
                            <option value="AutomotiveBusiness">Auto Repair / Dealership</option>
                            <option value="HomeAndConstructionBusiness">Plumber / Electrician / Contractor</option>
                        </select>
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Price Indicator</label>
                        <select class="schemaSelect" id="localPriceRange">
                            <option value="$">$ (Inexpensive)</option>
                            <option value="$$" selected>$$ (Moderate)</option>
                            <option value="$$$">$$$ (Expensive)</option>
                            <option value="$$$$">$$$$ (Luxury)</option>
                        </select>
                    </div>
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Business Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="localName" placeholder="e.g. Blue Bottle Artisan Roastery" value="Blue Bottle Artisan Roastery">
                </div>

                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Website URL</label>
                        <input type="url" class="schemaInput" id="localUrl" placeholder="https://example.com" value="https://example.com">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Telephone</label>
                        <input type="tel" class="schemaInput" id="localPhone" placeholder="+1-555-019-2831" value="+1-555-019-2831">
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; margin-bottom: 10px;">Physical Address</div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Street Address</label>
                        <input type="text" class="schemaInput" id="localStreet" placeholder="e.g. 100 Main Street, Suite 2" value="100 Market Street, Suite 400">
                    </div>
                    <div class="schemaInputGroupRow">
                        <div class="schemaFormGroup">
                            <label class="schemaLabel">City / Locality</label>
                            <input type="text" class="schemaInput" id="localCity" placeholder="San Francisco" value="San Francisco">
                        </div>
                        <div class="schemaFormGroup">
                            <label class="schemaLabel">State / Region</label>
                            <input type="text" class="schemaInput" id="localRegion" placeholder="CA" value="CA">
                        </div>
                    </div>
                    <div class="schemaInputGroupRow" style="margin-bottom: 0;">
                        <div class="schemaFormGroup" style="margin-bottom: 0;">
                            <label class="schemaLabel">Postal / Zip Code</label>
                            <input type="text" class="schemaInput" id="localPostal" placeholder="94105" value="94105">
                        </div>
                        <div class="schemaFormGroup" style="margin-bottom: 0;">
                            <label class="schemaLabel">Country Code</label>
                            <input type="text" class="schemaInput" id="localCountry" placeholder="US" value="US">
                        </div>
                    </div>
                </div>

                <div class="schemaFormGroup">
                    <label class="schemaLabel">Opening Hours</label>
                    <input type="text" class="schemaInput" id="localHours" placeholder="Mo-Fr 07:00-18:00, Sa 08:00-16:00" value="Mo-Fr 07:00-18:00, Sa 08:00-16:00">
                </div>
            </div>

            <!-- TAB 5: ORGANIZATION FORM -->
            <div id="tab-organization" class="schemaTabContent" style="display: none;">
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Organization / Company Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="orgName" placeholder="e.g. Acme Corporation" value="Acme Digital Solutions">
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Official Website URL <span class="req">*</span></label>
                        <input type="url" class="schemaInput" id="orgUrl" placeholder="https://example.com" value="https://example.com">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Logo URL</label>
                        <input type="url" class="schemaInput" id="orgLogo" placeholder="https://example.com/logo.png" value="https://example.com/logo.png">
                    </div>
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Contact Telephone</label>
                        <input type="tel" class="schemaInput" id="orgPhone" placeholder="+1-800-555-0199" value="+1-800-555-0199">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Contact Email</label>
                        <input type="email" class="schemaInput" id="orgEmail" placeholder="contact@example.com" value="support@example.com">
                    </div>
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Social Media Profiles (sameAs - comma separated)</label>
                    <textarea class="schemaTextarea" id="orgSameAs" rows="3" placeholder="https://twitter.com/acme, https://linkedin.com/company/acme, https://facebook.com/acme">https://twitter.com/acmedigital, https://linkedin.com/company/acmedigital, https://github.com/acmedigital</textarea>
                </div>
            </div>

            <!-- TAB 6: BREADCRUMBS FORM -->
            <div id="tab-breadcrumb" class="schemaTabContent" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <span style="font-size: 13px; font-weight: 800; color: #334155; text-transform: uppercase;">
                        Breadcrumb Trail Hierarchy (<span id="breadCount">3</span>)
                    </span>
                    <button type="button" class="schemaAddBtn" id="addBreadBtn">
                        <i class="fas fa-plus"></i> Add Level
                    </button>
                </div>
                <div id="breadContainer">
                    <!-- Dynamic Breadcrumbs -->
                </div>
            </div>

            <!-- TAB 7: HOW-TO FORM -->
            <div id="tab-howto" class="schemaTabContent" style="display: none;">
                <div class="schemaFormGroup">
                    <label class="schemaLabel">How-To Title / Task Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="howName" placeholder="e.g. How to Change a Flat Tire" value="How to Install an SSL Certificate on Apache">
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Task Description</label>
                    <textarea class="schemaTextarea" id="howDesc" rows="2" placeholder="Overview of the tutorial...">Step-by-step instructions on generating a CSR and configuring SSL certificate on Ubuntu Apache server.</textarea>
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Total Estimated Time (e.g. PT15M)</label>
                        <input type="text" class="schemaInput" id="howTime" placeholder="PT15M" value="PT15M">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Estimated Cost ($)</label>
                        <input type="text" class="schemaInput" id="howCost" placeholder="0" value="0">
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin: 16px 0 12px 0;">
                    <span style="font-size: 12px; font-weight: 800; color: #334155; text-transform: uppercase;">
                        Steps (<span id="howStepCount">3</span>)
                    </span>
                    <button type="button" class="schemaAddBtn" id="addHowStepBtn">
                        <i class="fas fa-plus"></i> Add Step
                    </button>
                </div>
                <div id="howStepContainer">
                    <!-- Dynamic how to steps -->
                </div>
            </div>

            <!-- TAB 8: RECIPE FORM -->
            <div id="tab-recipe" class="schemaTabContent" style="display: none;">
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Recipe Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="recName" placeholder="e.g. Classic Homemade Sourdough Bread" value="Classic Homemade Sourdough Bread">
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Description</label>
                    <textarea class="schemaTextarea" id="recDesc" rows="2">Crispy artisan sourdough bread with an open airy crumb and tangy crust.</textarea>
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Author / Chef</label>
                        <input type="text" class="schemaInput" id="recAuthor" placeholder="Chef Maria" value="Chef Maria">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Yield / Servings</label>
                        <input type="text" class="schemaInput" id="recYield" placeholder="1 loaf (8 slices)" value="1 loaf (8 slices)">
                    </div>
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Prep Time (ISO 8601)</label>
                        <input type="text" class="schemaInput" id="recPrep" placeholder="PT30M" value="PT30M">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Cook Time (ISO 8601)</label>
                        <input type="text" class="schemaInput" id="recCook" placeholder="PT45M" value="PT45M">
                    </div>
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Ingredients (One per line)</label>
                    <textarea class="schemaTextarea" id="recIngredients" rows="3">500g Bread Flour
350g Water (lukewarm)
100g Active Sourdough Starter
10g Fine Sea Salt</textarea>
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Instructions (One per line)</label>
                    <textarea class="schemaTextarea" id="recInstructions" rows="3">Mix flour and water, let rest for 30 minutes.
Add sourdough starter and salt, knead until smooth.
Bulk ferment with stretch and folds every 30 minutes for 4 hours.
Shape into a boule and bake in a Dutch oven at 450°F (230°C) for 40 minutes.</textarea>
                </div>
            </div>

            <!-- TAB 9: PERSON FORM -->
            <div id="tab-person" class="schemaTabContent" style="display: none;">
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Full Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput" id="perName" placeholder="e.g. Dr. Alex Mercer" value="Dr. Alex Mercer">
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Job Title / Role</label>
                        <input type="text" class="schemaInput" id="perJob" placeholder="e.g. Principal AI Research Scientist" value="Principal AI Research Scientist">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Works For (Organization)</label>
                        <input type="text" class="schemaInput" id="perCompany" placeholder="e.g. DeepTech Labs" value="DeepTech Labs">
                    </div>
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Website / Profile URL</label>
                        <input type="url" class="schemaInput" id="perUrl" placeholder="https://example.com/author/alex" value="https://example.com/alex-mercer">
                    </div>
                    <div class="schemaFormGroup">
                        <label class="schemaLabel">Photo / Avatar URL</label>
                        <input type="url" class="schemaInput" id="perImage" placeholder="https://example.com/photos/alex.jpg" value="https://example.com/photos/alex.jpg">
                    </div>
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Social / Academic Profiles (sameAs - comma separated)</label>
                    <textarea class="schemaTextarea" id="perSameAs" rows="2" placeholder="https://twitter.com/alex, https://scholar.google.com/citations?user=xyz">https://twitter.com/alexmercer, https://linkedin.com/in/alexmercer, https://github.com/alexmercer</textarea>
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <button type="button" class="schemaAddBtn" id="fillSampleBtn" style="border-style: solid;">
                    <i class="fas fa-magic"></i> Load Sample Data
                </button>
                <button type="button" class="schemaRemoveBtn" id="clearAllBtn" style="padding: 8px 12px;">
                    <i class="fas fa-trash-alt"></i> Clear All
                </button>
            </div>
        </div>

        <!-- RIGHT: Live JSON-LD Code Output & Verification -->
        <div>
            <div class="schemaOutputCard">
                <!-- Terminal Header Bar -->
                <div class="schemaTerminalBar">
                    <div class="schemaTerminalDots">
                        <span class="schemaDot schemaDotRed"></span>
                        <span class="schemaDot schemaDotYellow"></span>
                        <span class="schemaDot schemaDotGreen"></span>
                        <span class="schemaTerminalTag">application/ld+json</span>
                    </div>

                    <div class="schemaModeToggle">
                        <button type="button" class="schemaModeBtn active" id="modeScriptBtn">&lt;script&gt;</button>
                        <button type="button" class="schemaModeBtn" id="modeRawBtn">Raw JSON</button>
                    </div>
                </div>

                <!-- Code Block Preview -->
                <pre class="schemaCodeViewer" id="schemaCodeDisplay"></pre>

                <!-- Terminal Actions Bar -->
                <div class="schemaTerminalFooter">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <button type="button" class="schemaActionBtn schemaCopyBtn" id="copySchemaBtn">
                            <i class="fas fa-copy"></i> <span id="copyBtnText">Copy Schema</span>
                        </button>
                        <button type="button" class="schemaActionBtn schemaTestBtn" id="downloadJsonBtn">
                            <i class="fas fa-download"></i> Download .json
                        </button>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener noreferrer" class="schemaActionBtn schemaTestBtn" id="googleTestBtn" title="Test in Google Rich Results Test">
                            <span>Google Rich Test</span> <i class="fas fa-external-link-alt" style="font-size: 10px;"></i>
                        </a>
                        <a href="https://validator.schema.org/" target="_blank" rel="noopener noreferrer" class="schemaActionBtn schemaTestBtn" title="Test in Schema.org Validator">
                            <span>Schema Validator</span> <i class="fas fa-external-link-alt" style="font-size: 10px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Implementation Tips Box -->
            <div class="schemaTipsBox">
                <div class="schemaTipsTitle">
                    <i class="fas fa-info-circle"></i> How to Embed on Your Website
                </div>
                <p class="schemaTipsText">
                    Paste the generated <code style="background: rgba(255,107,0,0.15); padding: 2px 5px; border-radius: 4px; font-family: monospace;">&lt;script&gt;</code> code into the <code style="background: rgba(0,0,0,0.06); padding: 2px 5px; border-radius: 4px; font-family: monospace;">&lt;head&gt;</code> or <code style="background: rgba(0,0,0,0.06); padding: 2px 5px; border-radius: 4px; font-family: monospace;">&lt;body&gt;</code> section of your HTML. Search engines process JSON-LD anywhere on the page without impacting your visible styles.
                </p>
            </div>
        </div>
    </div>

    <!-- Educational & Guide Section -->
    <div class="schemaGuideSection">
        <h2 style="font-size: 24px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">
            Why JSON-LD Structured Data Matters for SEO in 2026
        </h2>
        <p style="font-size: 14px; color: #64748b; line-height: 1.6; max-width: 900px; margin-bottom: 24px;">
            Structured data (Schema.org) provides explicit semantic clues about the meaning of a webpage to Google, Bing, and AI search engines (ChatGPT, Perplexity, and Google AI Overviews). It directly unlocks <strong>Google Rich Snippets</strong>, increasing search listing click-through rates by up to 30%.
        </p>

        <div class="schemaGuideGrid">
            <div class="schemaGuideCard">
                <div class="schemaGuideCardTitle">
                    <i class="fas fa-eye" style="color: #ff6b00;"></i> Visible Content Only
                </div>
                <p class="schemaGuideCardText">
                    Never mark up hidden data or fake reviews that human visitors cannot see on the page. Google strictly penalizes deceptive structured data.
                </p>
            </div>
            <div class="schemaGuideCard">
                <div class="schemaGuideCardTitle">
                    <i class="fas fa-code-branch" style="color: #10b981;"></i> Google Recommended JSON-LD
                </div>
                <p class="schemaGuideCardText">
                    JSON-LD is Google's preferred format over Microdata and RDFa because it stays cleanly separated from HTML markup and is easy to maintain.
                </p>
            </div>
            <div class="schemaGuideCard">
                <div class="schemaGuideCardTitle">
                    <i class="fas fa-bullseye" style="color: #6366f1;"></i> Specific Type Hierarchy
                </div>
                <p class="schemaGuideCardText">
                    Always choose the most granular schema type applicable—for instance, <code style="color: #ff6b00;">Restaurant</code> or <code style="color: #ff6b00;">Dentist</code> instead of generic <code style="color: #ff6b00;">LocalBusiness</code>.
                </p>
            </div>
            <div class="schemaGuideCard">
                <div class="schemaGuideCardTitle">
                    <i class="fas fa-check-double" style="color: #0284c7;"></i> Test Before Deployment
                </div>
                <p class="schemaGuideCardText">
                    Always validate your structured data in the official Google Rich Results Test to ensure there are no missing required attributes.
                </p>
            </div>
        </div>

        <!-- FAQs Accordion -->
        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 36px 0 16px 0;">
            Frequently Asked Questions
        </h3>

        <div class="schemaFaqItem">
            <button type="button" class="schemaFaqQuest" onclick="toggleFaq(this)">
                <span>What is JSON-LD and why does Google recommend it?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="schemaFaqAns">
                JSON-LD (JavaScript Object Notation for Linked Data) is an open web standard that encodes linked metadata as structured JSON. Google strongly recommends JSON-LD because it is self-contained inside a single script tag, preventing template bloat and decoupling SEO metadata from HTML design.
            </div>
        </div>

        <div class="schemaFaqItem">
            <button type="button" class="schemaFaqQuest" onclick="toggleFaq(this)">
                <span>Does implementing schema markup guarantee Google Rich Snippets?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="schemaFaqAns">
                No. Adding valid schema markup makes your page eligible for Rich Snippets (such as review stars, FAQ accordions, and price tags), but Google's ranking algorithms decide when to display them based on user search intent, query context, and domain authority.
            </div>
        </div>

        <div class="schemaFaqItem">
            <button type="button" class="schemaFaqQuest" onclick="toggleFaq(this)">
                <span>Can I include multiple schema tags on the same webpage?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="schemaFaqAns">
                Yes! You can place multiple separate <code style="color: #ff6b00;">&lt;script type="application/ld+json"&gt;</code> blocks on a single page (for instance, an Article schema combined with an FAQPage schema and BreadcrumbList), or combine them inside an <code style="color: #ff6b00;">@graph</code> array.
            </div>
        </div>

        <div class="schemaFaqItem">
            <button type="button" class="schemaFaqQuest" onclick="toggleFaq(this)">
                <span>How do I know if my schema has syntax errors?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="schemaFaqAns">
                Use Google's official <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener noreferrer" style="color: #ff6b00; font-weight: bold;">Rich Results Test</a> or the <a href="https://validator.schema.org/" target="_blank" rel="noopener noreferrer" style="color: #ff6b00; font-weight: bold;">Schema.org Validator</a>. They will pinpoint any missing mandatory fields or invalid property types.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentTab = 'faq';
    let outputMode = 'script'; // 'script' or 'raw'

    // FAQ State
    let faqs = [
        { question: 'What is your return policy?', answer: 'We accept returns within 30 days of purchase for a full refund.' },
        { question: 'Do you offer free international shipping?', answer: 'Yes, we provide free tracked shipping on all orders over $50 worldwide.' }
    ];

    // Breadcrumb State
    let breadcrumbs = [
        { name: 'Home', url: 'https://example.com' },
        { name: 'SEO Tools', url: 'https://example.com/seo-tools' },
        { name: 'Schema Generator', url: 'https://example.com/seo-tools/schema-generator' }
    ];

    // How-To Steps State
    let howSteps = [
        { name: 'Generate CSR', text: 'Run the OpenSSL command on your terminal to create your Private Key and Certificate Signing Request.' },
        { name: 'Submit CSR to CA', text: 'Paste the generated CSR text into your SSL certificate provider order portal.' },
        { name: 'Configure Apache VirtualHost', text: 'Upload the issued certificate files and update SSLCertificateFile directives in Apache.' }
    ];

    // DOM Elements
    const faqContainer = document.getElementById('faqContainer');
    const faqCountEl = document.getElementById('faqCount');
    const addFaqBtn = document.getElementById('addFaqBtn');

    const breadContainer = document.getElementById('breadContainer');
    const breadCountEl = document.getElementById('breadCount');
    const addBreadBtn = document.getElementById('addBreadBtn');

    const howStepContainer = document.getElementById('howStepContainer');
    const howStepCountEl = document.getElementById('howStepCount');
    const addHowStepBtn = document.getElementById('addHowStepBtn');

    const schemaCodeDisplay = document.getElementById('schemaCodeDisplay');
    const copySchemaBtn = document.getElementById('copySchemaBtn');
    const copyBtnText = document.getElementById('copyBtnText');
    const downloadJsonBtn = document.getElementById('downloadJsonBtn');
    const modeScriptBtn = document.getElementById('modeScriptBtn');
    const modeRawBtn = document.getElementById('modeRawBtn');
    const fillSampleBtn = document.getElementById('fillSampleBtn');
    const clearAllBtn = document.getElementById('clearAllBtn');

    // Tab switcher
    const tabButtons = document.querySelectorAll('.schemaTabBtn');
    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.getAttribute('data-tab');

            document.querySelectorAll('.schemaTabContent').forEach(c => c.style.display = 'none');
            const targetContent = document.getElementById('tab-' + currentTab);
            if (targetContent) {
                targetContent.style.display = 'block';
            }
            updateSchemaOutput();
        });
    });

    // Mode Toggle
    modeScriptBtn.addEventListener('click', function() {
        outputMode = 'script';
        modeScriptBtn.classList.add('active');
        modeRawBtn.classList.remove('active');
        updateSchemaOutput();
    });

    modeRawBtn.addEventListener('click', function() {
        outputMode = 'raw';
        modeRawBtn.classList.add('active');
        modeScriptBtn.classList.remove('active');
        updateSchemaOutput();
    });

    // Render FAQs
    function renderFaqs() {
        faqContainer.innerHTML = '';
        faqCountEl.textContent = faqs.length;
        faqs.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'schemaItemBox';
            div.innerHTML = `
                <div class="schemaItemHeader">
                    <span class="schemaItemBadge">Question #${index + 1}</span>
                    ${faqs.length > 1 ? `<button type="button" class="schemaRemoveBtn" data-faq-remove="${index}"><i class="fas fa-trash"></i> Remove</button>` : ''}
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Question <span class="req">*</span></label>
                    <input type="text" class="schemaInput faq-question-input" data-index="${index}" placeholder="e.g. How does your guarantee work?" value="${escapeHtml(item.question)}">
                </div>
                <div class="schemaFormGroup" style="margin-bottom: 0;">
                    <label class="schemaLabel">Answer <span class="req">*</span></label>
                    <textarea class="schemaTextarea faq-answer-input" data-index="${index}" rows="2" placeholder="e.g. We provide an unconditional 30-day money-back guarantee...">${escapeHtml(item.answer)}</textarea>
                </div>
            `;
            faqContainer.appendChild(div);
        });

        // Attach listeners
        faqContainer.querySelectorAll('.faq-question-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                faqs[idx].question = this.value;
                updateSchemaOutput();
            });
        });
        faqContainer.querySelectorAll('.faq-answer-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                faqs[idx].answer = this.value;
                updateSchemaOutput();
            });
        });
        faqContainer.querySelectorAll('[data-faq-remove]').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-faq-remove'));
                if (faqs.length > 1) {
                    faqs.splice(idx, 1);
                    renderFaqs();
                    updateSchemaOutput();
                }
            });
        });
    }

    addFaqBtn.addEventListener('click', function() {
        faqs.push({ question: '', answer: '' });
        renderFaqs();
        updateSchemaOutput();
    });

    // Render Breadcrumbs
    function renderBreadcrumbs() {
        breadContainer.innerHTML = '';
        breadCountEl.textContent = breadcrumbs.length;
        breadcrumbs.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'schemaItemBox';
            div.innerHTML = `
                <div class="schemaItemHeader">
                    <span class="schemaItemBadge">Level #${index + 1}</span>
                    ${breadcrumbs.length > 1 ? `<button type="button" class="schemaRemoveBtn" data-bread-remove="${index}"><i class="fas fa-trash"></i> Remove</button>` : ''}
                </div>
                <div class="schemaInputGroupRow">
                    <div class="schemaFormGroup" style="margin-bottom: 0;">
                        <label class="schemaLabel">Page Name <span class="req">*</span></label>
                        <input type="text" class="schemaInput bread-name-input" data-index="${index}" placeholder="Page Title" value="${escapeHtml(item.name)}">
                    </div>
                    <div class="schemaFormGroup" style="margin-bottom: 0;">
                        <label class="schemaLabel">Page URL <span class="req">*</span></label>
                        <input type="url" class="schemaInput bread-url-input" data-index="${index}" placeholder="https://example.com/..." value="${escapeHtml(item.url)}">
                    </div>
                </div>
            `;
            breadContainer.appendChild(div);
        });

        breadContainer.querySelectorAll('.bread-name-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                breadcrumbs[idx].name = this.value;
                updateSchemaOutput();
            });
        });
        breadContainer.querySelectorAll('.bread-url-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                breadcrumbs[idx].url = this.value;
                updateSchemaOutput();
            });
        });
        breadContainer.querySelectorAll('[data-bread-remove]').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-bread-remove'));
                if (breadcrumbs.length > 1) {
                    breadcrumbs.splice(idx, 1);
                    renderBreadcrumbs();
                    updateSchemaOutput();
                }
            });
        });
    }

    addBreadBtn.addEventListener('click', function() {
        breadcrumbs.push({ name: '', url: '' });
        renderBreadcrumbs();
        updateSchemaOutput();
    });

    // Render HowTo Steps
    function renderHowSteps() {
        howStepContainer.innerHTML = '';
        howStepCountEl.textContent = howSteps.length;
        howSteps.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'schemaItemBox';
            div.innerHTML = `
                <div class="schemaItemHeader">
                    <span class="schemaItemBadge">Step #${index + 1}</span>
                    ${howSteps.length > 1 ? `<button type="button" class="schemaRemoveBtn" data-how-remove="${index}"><i class="fas fa-trash"></i> Remove</button>` : ''}
                </div>
                <div class="schemaFormGroup">
                    <label class="schemaLabel">Step Name <span class="req">*</span></label>
                    <input type="text" class="schemaInput how-name-input" data-index="${index}" placeholder="e.g. Generate CSR" value="${escapeHtml(item.name)}">
                </div>
                <div class="schemaFormGroup" style="margin-bottom: 0;">
                    <label class="schemaLabel">Step Instructions <span class="req">*</span></label>
                    <textarea class="schemaTextarea how-text-input" data-index="${index}" rows="2" placeholder="Details of this step...">${escapeHtml(item.text)}</textarea>
                </div>
            `;
            howStepContainer.appendChild(div);
        });

        howStepContainer.querySelectorAll('.how-name-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                howSteps[idx].name = this.value;
                updateSchemaOutput();
            });
        });
        howStepContainer.querySelectorAll('.how-text-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                howSteps[idx].text = this.value;
                updateSchemaOutput();
            });
        });
        howStepContainer.querySelectorAll('[data-how-remove]').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-how-remove'));
                if (howSteps.length > 1) {
                    howSteps.splice(idx, 1);
                    renderHowSteps();
                    updateSchemaOutput();
                }
            });
        });
    }

    addHowStepBtn.addEventListener('click', function() {
        howSteps.push({ name: '', text: '' });
        renderHowSteps();
        updateSchemaOutput();
    });

    // Helper: clean empty keys
    function cleanObject(obj) {
        if (Array.isArray(obj)) {
            return obj.map(cleanObject).filter(v => v !== undefined && v !== null && v !== '');
        } else if (obj !== null && typeof obj === 'object') {
            const cleaned = {};
            for (const key in obj) {
                const val = cleanObject(obj[key]);
                if (val !== undefined && val !== null && val !== '') {
                    if (typeof val === 'object' && Object.keys(val).length === 0 && !Array.isArray(val)) {
                        continue;
                    }
                    cleaned[key] = val;
                }
            }
            return Object.keys(cleaned).length > 0 ? cleaned : undefined;
        }
        return (obj !== undefined && obj !== null && String(obj).trim() !== '') ? obj : undefined;
    }

    function getJsonObject() {
        if (currentTab === 'faq') {
            const validFaqs = faqs.filter(f => (f.question && f.question.trim()) || (f.answer && f.answer.trim()));
            return {
                '@context': 'https://schema.org',
                '@type': 'FAQPage',
                'mainEntity': validFaqs.map(f => ({
                    '@type': 'Question',
                    'name': (f.question && f.question.trim()) || 'Untitled Question',
                    'acceptedAnswer': {
                        '@type': 'Answer',
                        'text': (f.answer && f.answer.trim()) || 'Answer text goes here.'
                    }
                }))
            };
        } else if (currentTab === 'article') {
            const raw = {
                '@context': 'https://schema.org',
                '@type': document.getElementById('artType').value || 'Article',
                'headline': document.getElementById('artHeadline').value.trim() || 'Article Headline',
                'description': document.getElementById('artDescription').value.trim(),
                'image': document.getElementById('artImage').value.trim(),
                'author': {
                    '@type': document.getElementById('artAuthorType').value,
                    'name': document.getElementById('artAuthorName').value.trim() || 'Author Name'
                },
                'publisher': {
                    '@type': 'Organization',
                    'name': document.getElementById('artPublisherName').value.trim() || 'Publisher Organization',
                    'logo': document.getElementById('artPublisherLogo').value.trim() ? {
                        '@type': 'ImageObject',
                        'url': document.getElementById('artPublisherLogo').value.trim()
                    } : undefined
                },
                'datePublished': document.getElementById('artDatePublished').value,
                'dateModified': document.getElementById('artDateModified').value,
                'mainEntityOfPage': document.getElementById('artUrl').value.trim() ? {
                    '@type': 'WebPage',
                    '@id': document.getElementById('artUrl').value.trim()
                } : undefined
            };
            return cleanObject(raw);
        } else if (currentTab === 'product') {
            const raw = {
                '@context': 'https://schema.org',
                '@type': 'Product',
                'name': document.getElementById('prodName').value.trim() || 'Product Name',
                'description': document.getElementById('prodDescription').value.trim(),
                'image': document.getElementById('prodImage').value.trim(),
                'sku': document.getElementById('prodSku').value.trim(),
                'brand': document.getElementById('prodBrand').value.trim() ? {
                    '@type': 'Brand',
                    'name': document.getElementById('prodBrand').value.trim()
                } : undefined,
                'offers': {
                    '@type': 'Offer',
                    'url': window.location.href,
                    'priceCurrency': document.getElementById('prodCurrency').value,
                    'price': document.getElementById('prodPrice').value || '0.00',
                    'availability': document.getElementById('prodAvailability').value
                },
                'aggregateRating': (document.getElementById('prodRatingValue').value && document.getElementById('prodReviewCount').value) ? {
                    '@type': 'AggregateRating',
                    'ratingValue': document.getElementById('prodRatingValue').value,
                    'reviewCount': document.getElementById('prodReviewCount').value
                } : undefined
            };
            return cleanObject(raw);
        } else if (currentTab === 'localbusiness') {
            const raw = {
                '@context': 'https://schema.org',
                '@type': document.getElementById('localType').value || 'LocalBusiness',
                'name': document.getElementById('localName').value.trim() || 'Business Name',
                'url': document.getElementById('localUrl').value.trim(),
                'telephone': document.getElementById('localPhone').value.trim(),
                'priceRange': document.getElementById('localPriceRange').value,
                'address': {
                    '@type': 'PostalAddress',
                    'streetAddress': document.getElementById('localStreet').value.trim(),
                    'addressLocality': document.getElementById('localCity').value.trim(),
                    'addressRegion': document.getElementById('localRegion').value.trim(),
                    'postalCode': document.getElementById('localPostal').value.trim(),
                    'addressCountry': document.getElementById('localCountry').value.trim()
                },
                'openingHours': document.getElementById('localHours').value.trim()
            };
            return cleanObject(raw);
        } else if (currentTab === 'organization') {
            const sameAsList = document.getElementById('orgSameAs').value.split(',').map(s => s.trim()).filter(Boolean);
            const raw = {
                '@context': 'https://schema.org',
                '@type': 'Organization',
                'name': document.getElementById('orgName').value.trim() || 'Organization Name',
                'url': document.getElementById('orgUrl').value.trim(),
                'logo': document.getElementById('orgLogo').value.trim(),
                'contactPoint': (document.getElementById('orgPhone').value.trim() || document.getElementById('orgEmail').value.trim()) ? {
                    '@type': 'ContactPoint',
                    'telephone': document.getElementById('orgPhone').value.trim(),
                    'email': document.getElementById('orgEmail').value.trim(),
                    'contactType': 'customer service'
                } : undefined,
                'sameAs': sameAsList.length > 0 ? sameAsList : undefined
            };
            return cleanObject(raw);
        } else if (currentTab === 'breadcrumb') {
            const valid = breadcrumbs.filter(b => b.name && b.name.trim());
            return {
                '@context': 'https://schema.org',
                '@type': 'BreadcrumbList',
                'itemListElement': valid.map((b, idx) => ({
                    '@type': 'ListItem',
                    'position': idx + 1,
                    'name': b.name.trim(),
                    'item': (b.url && b.url.trim()) || undefined
                }))
            };
        } else if (currentTab === 'howto') {
            const validSteps = howSteps.filter(s => s.name && s.name.trim());
            const raw = {
                '@context': 'https://schema.org',
                '@type': 'HowTo',
                'name': document.getElementById('howName').value.trim() || 'How-To Title',
                'description': document.getElementById('howDesc').value.trim(),
                'totalTime': document.getElementById('howTime').value.trim(),
                'estimatedCost': document.getElementById('howCost').value.trim() ? {
                    '@type': 'MonetaryAmount',
                    'currency': 'USD',
                    'value': document.getElementById('howCost').value.trim()
                } : undefined,
                'step': validSteps.map((s, idx) => ({
                    '@type': 'HowToStep',
                    'position': idx + 1,
                    'name': s.name.trim(),
                    'text': s.text.trim()
                }))
            };
            return cleanObject(raw);
        } else if (currentTab === 'recipe') {
            const ingList = document.getElementById('recIngredients').value.split('\n').map(s => s.trim()).filter(Boolean);
            const instList = document.getElementById('recInstructions').value.split('\n').map(s => s.trim()).filter(Boolean);
            const raw = {
                '@context': 'https://schema.org',
                '@type': 'Recipe',
                'name': document.getElementById('recName').value.trim() || 'Recipe Name',
                'description': document.getElementById('recDesc').value.trim(),
                'author': document.getElementById('recAuthor').value.trim() ? {
                    '@type': 'Person',
                    'name': document.getElementById('recAuthor').value.trim()
                } : undefined,
                'recipeYield': document.getElementById('recYield').value.trim(),
                'prepTime': document.getElementById('recPrep').value.trim(),
                'cookTime': document.getElementById('recCook').value.trim(),
                'recipeIngredient': ingList.length > 0 ? ingList : undefined,
                'recipeInstructions': instList.map((step, idx) => ({
                    '@type': 'HowToStep',
                    'position': idx + 1,
                    'text': step
                }))
            };
            return cleanObject(raw);
        } else if (currentTab === 'person') {
            const sameAsList = document.getElementById('perSameAs').value.split(',').map(s => s.trim()).filter(Boolean);
            const raw = {
                '@context': 'https://schema.org',
                '@type': 'Person',
                'name': document.getElementById('perName').value.trim() || 'Person Name',
                'jobTitle': document.getElementById('perJob').value.trim(),
                'worksFor': document.getElementById('perCompany').value.trim() ? {
                    '@type': 'Organization',
                    'name': document.getElementById('perCompany').value.trim()
                } : undefined,
                'url': document.getElementById('perUrl').value.trim(),
                'image': document.getElementById('perImage').value.trim(),
                'sameAs': sameAsList.length > 0 ? sameAsList : undefined
            };
            return cleanObject(raw);
        }
        return {};
    }

    function getJsonString() {
        return JSON.stringify(getJsonObject(), null, 2);
    }

    function getScriptTagString() {
        return '<script type="application/ld+json">\n' + getJsonString() + '\n<' + '/script>';
    }

    function updateSchemaOutput() {
        const jsonStr = getJsonString();
        if (outputMode === 'script') {
            schemaCodeDisplay.textContent = getScriptTagString();
        } else {
            schemaCodeDisplay.textContent = jsonStr;
        }
    }

    // Attach real-time input listeners to all inputs in the card
    document.querySelectorAll('.schemaCard input, .schemaCard textarea, .schemaCard select').forEach(el => {
        el.addEventListener('input', updateSchemaOutput);
        el.addEventListener('change', updateSchemaOutput);
    });

    // Copy to clipboard
    copySchemaBtn.addEventListener('click', function() {
        const text = outputMode === 'script' ? getScriptTagString() : getJsonString();
        navigator.clipboard.writeText(text).then(() => {
            copySchemaBtn.classList.add('copied');
            copyBtnText.textContent = 'Copied!';
            setTimeout(() => {
                copySchemaBtn.classList.remove('copied');
                copyBtnText.textContent = 'Copy Schema';
            }, 2200);
        });
    });

    // Download JSON
    downloadJsonBtn.addEventListener('click', function() {
        const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(getJsonString());
        const dlAnchor = document.createElement('a');
        dlAnchor.setAttribute("href", dataStr);
        dlAnchor.setAttribute("download", `${currentTab}-schema.json`);
        document.body.appendChild(dlAnchor);
        dlAnchor.click();
        dlAnchor.remove();
    });

    // Fill Sample Data button
    fillSampleBtn.addEventListener('click', function() {
        if (currentTab === 'faq') {
            faqs = [
                { question: 'What is your refund policy?', answer: 'We offer an unconditional 30-day money back guarantee on all plans.' },
                { question: 'Can I cancel my subscription anytime?', answer: 'Yes, you can cancel in one click from your account dashboard anytime.' },
                { question: 'Do you offer customer support?', answer: 'Our dedicated support team is available 24/7 via live chat and email.' }
            ];
            renderFaqs();
        } else if (currentTab === 'article') {
            document.getElementById('artHeadline').value = 'Mastering Modern Technical SEO in 2026';
            document.getElementById('artDescription').value = 'Explore actionable techniques for semantic structured data, Core Web Vitals optimization, and AI citation visibility.';
            document.getElementById('artAuthorName').value = 'David Sterling';
            document.getElementById('artPublisherName').value = 'NextWave Digital';
            document.getElementById('artDatePublished').value = '2026-03-01';
            document.getElementById('artDateModified').value = '2026-03-18';
        } else if (currentTab === 'product') {
            document.getElementById('prodName').value = 'UltraHD Wireless Noise-Cancelling Headphones Max';
            document.getElementById('prodDescription').value = 'Next-gen spatial audio headphones with 50-hour battery and carbon neutral build.';
            document.getElementById('prodBrand').value = 'AuraSound';
            document.getElementById('prodSku').value = 'AURA-MAX-2026';
            document.getElementById('prodPrice').value = '299.00';
            document.getElementById('prodRatingValue').value = '4.9';
            document.getElementById('prodReviewCount').value = '340';
        } else if (currentTab === 'localbusiness') {
            document.getElementById('localName').value = 'Golden Gate Artisanal Bakery';
            document.getElementById('localStreet').value = '742 Evergreen Terrace';
            document.getElementById('localCity').value = 'San Francisco';
            document.getElementById('localRegion').value = 'CA';
            document.getElementById('localPostal').value = '94102';
            document.getElementById('localPhone').value = '+1-415-555-0182';
            document.getElementById('localHours').value = 'Mo-Sa 06:30-17:00, Su 07:00-14:00';
        }
        updateSchemaOutput();
    });

    // Clear All button
    clearAllBtn.addEventListener('click', function() {
        if (currentTab === 'faq') {
            faqs = [{ question: '', answer: '' }];
            renderFaqs();
        } else if (currentTab === 'breadcrumb') {
            breadcrumbs = [{ name: '', url: '' }];
            renderBreadcrumbs();
        } else if (currentTab === 'howto') {
            howSteps = [{ name: '', text: '' }];
            renderHowSteps();
        } else {
            const activeTabPane = document.getElementById('tab-' + currentTab);
            if (activeTabPane) {
                activeTabPane.querySelectorAll('input, textarea').forEach(i => i.value = '');
            }
        }
        updateSchemaOutput();
    });

    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Initialize Dynamic Arrays & Output
    renderFaqs();
    renderBreadcrumbs();
    renderHowSteps();
    updateSchemaOutput();
});

function toggleFaq(btn) {
    const ans = btn.nextElementSibling;
    const icon = btn.querySelector('i');
    if (ans.classList.contains('open')) {
        ans.classList.remove('open');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        ans.classList.add('open');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}
</script>
@endsection
