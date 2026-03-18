{{--
  Google Ads Budget Calculator — fully client-side Alpine.js tool.
  No server round-trip. All calculations run in the browser.
--}}
<div
    x-data="googleAdsBudgetCalculator()"
    x-cloak
    class="space-y-6"
>
    {{-- Context strip --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Google Ads budget calculator</p>
            <p class="mt-1 text-sm text-gray-600">Find out what your weekly budget will realistically get you.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs text-emerald-800">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
            <span>Built for small budgets</span>
        </div>
    </div>

    {{-- ──────────────────────────────────────────────── --}}
    {{-- Step 1: Your starting point                      --}}
    {{-- ──────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-5">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold shrink-0">1</span>
            <h2 class="text-sm font-semibold text-gray-800">Your starting point</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Weekly budget --}}
            <div>
                <label for="gab-budget" class="block text-sm font-medium text-gray-700 mb-1">Weekly budget</label>
                <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                    <select
                        x-model="currency"
                        class="border-0 border-r border-gray-200 bg-gray-50 pl-3 pr-8 py-2.5 text-sm text-gray-700 focus:ring-0 appearance-none bg-no-repeat bg-[length:0.75rem_0.75rem] bg-[right_0.4rem_center]"
                        style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E&quot;);"
                        aria-label="Currency"
                    >
                        <option value="£">£ GBP</option>
                        <option value="€">€ EUR</option>
                        <option value="$">$ USD</option>
                    </select>
                    <input
                        type="number"
                        id="gab-budget"
                        min="1"
                        step="5"
                        x-model.number="budget"
                        class="block w-full border-0 px-3 py-2.5 text-sm focus:ring-0"
                        placeholder="e.g. 30"
                    />
                </div>
                <p class="mt-1.5 text-xs text-gray-500">How much you'll spend each week on Google Ads.</p>
            </div>

            {{-- Goal picker --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">What's your goal?</label>
                <div class="flex flex-col gap-2">
                    <template x-for="(meta, key) in goals" :key="key">
                        <button
                            type="button"
                            @click="setGoal(key)"
                            class="flex items-center justify-between w-full px-3 py-2 rounded-lg border text-sm text-left transition-colors"
                            :class="goal === key
                                ? 'bg-slate-900 text-white border-slate-900'
                                : 'bg-white text-gray-700 border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                        >
                            <span x-text="meta.label" class="font-medium"></span>
                            <span
                                class="text-[11px] font-medium px-2 py-0.5 rounded-full border"
                                :class="goal === key ? 'bg-white/15 text-white/80 border-white/20' : meta.tagColor"
                                x-text="meta.tag"
                            ></span>
                        </button>
                    </template>
                </div>
                <p class="mt-1.5 text-xs text-gray-500">Easier goals convert more often — start soft if your budget is small.</p>
            </div>
        </div>
    </div>

    {{-- ──────────────────────────────────────────────── --}}
    {{-- Step 2: Assumptions                              --}}
    {{-- ──────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-5">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold shrink-0">2</span>
            <h2 class="text-sm font-semibold text-gray-800">Assumptions</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- CPC --}}
            <div>
                <label for="gab-cpc" class="block text-sm font-medium text-gray-700 mb-1">Cost per click (CPC)</label>
                <div class="flex gap-1.5 mb-2">
                    <template x-for="(opt, key) in cpcOptions" :key="key">
                        <button
                            type="button"
                            @click="setCpc(key)"
                            class="flex-1 text-center px-2 py-1.5 rounded-lg border text-xs font-medium transition-colors"
                            :class="cpcPreset === key
                                ? 'bg-slate-900 text-white border-slate-900'
                                : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                        >
                            <span x-text="opt.label"></span>
                            <span class="block font-normal mt-0.5 opacity-70" x-text="currency + opt.value.toFixed(2)"></span>
                        </button>
                    </template>
                </div>
                <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                    <span class="inline-flex items-center bg-gray-50 border-r border-gray-200 px-3 text-sm text-gray-500" x-text="currency"></span>
                    <input
                        type="number"
                        id="gab-cpc"
                        min="0.01"
                        step="0.10"
                        x-model.number="cpc"
                        @input="cpcPreset = null"
                        class="block w-full border-0 px-3 py-2.5 text-sm focus:ring-0"
                        placeholder="e.g. 2.50"
                    />
                </div>
                <p class="mt-1.5 text-xs text-gray-500">How much you pay each time someone clicks your ad. Check Google Keyword Planner for estimates.</p>
            </div>

            {{-- Conversion rate --}}
            <div>
                <label for="gab-cr" class="block text-sm font-medium text-gray-700 mb-1">
                    Conversion rate
                    <span class="font-normal text-gray-400" x-text="'(preset for ' + goals[goal].label.toLowerCase() + ')'"></span>
                </label>
                <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                    <input
                        type="number"
                        id="gab-cr"
                        min="0.1"
                        max="100"
                        step="0.5"
                        x-model.number="conversionRate"
                        class="block w-full border-0 px-3 py-2.5 text-sm focus:ring-0"
                        placeholder="e.g. 5"
                    />
                    <span class="inline-flex items-center bg-gray-50 border-l border-gray-200 px-3 text-sm text-gray-500">%</span>
                </div>
                <p class="mt-1.5 text-xs text-gray-500">
                    Of every 100 clicks, how many complete your goal. Industry average for landing pages is 2–5%.
                </p>
            </div>
        </div>

        {{-- Info callout --}}
        <div class="rounded-lg p-3 bg-blue-50 border border-blue-200 text-xs text-blue-800 leading-relaxed">
            <span class="font-semibold">Tip:</span> Don't know your CPC? Search your main keyword in
            <a href="https://ads.google.com/home/tools/keyword-planner/" target="_blank" rel="noopener" class="underline underline-offset-2 hover:text-blue-900">Google Keyword Planner</a>
            (free with any Google Ads account). Use the "top of page bid (low range)" as your starting CPC.
        </div>
    </div>

    {{-- ──────────────────────────────────────────────── --}}
    {{-- Step 3: Results                                  --}}
    {{-- ──────────────────────────────────────────────── --}}
    <template x-if="isValid">
        <div class="space-y-5">
            {{-- Section heading --}}
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold shrink-0">3</span>
                <h2 class="text-sm font-semibold text-gray-800">Your forecast</h2>
            </div>

            {{-- Hero summary --}}
            <div class="bg-slate-950 text-slate-50 rounded-2xl relative overflow-hidden">
                <div class="absolute inset-0 opacity-70 pointer-events-none"
                     style="background-image: radial-gradient(circle at 0% 0%, rgba(56,189,248,.12), transparent 55%), radial-gradient(circle at 100% 100%, rgba(107,114,128,.3), transparent 55%);">
                </div>
                <div class="relative p-5 sm:p-6">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-3">What your budget gets you</p>
                    <p class="text-lg sm:text-xl font-medium leading-relaxed tracking-tight" x-text="summaryHeadline"></p>
                    <p class="mt-1 text-sm sm:text-base text-slate-300 leading-relaxed" x-text="summaryDetail"></p>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <button
                            type="button"
                            @click="copySummary()"
                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400 text-slate-900 text-xs px-3 py-1.5 font-medium hover:bg-emerald-300 transition-colors"
                            x-text="copyFeedback"
                        ></button>
                    </div>
                </div>
            </div>

            {{-- Stats grid --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                    <div class="text-2xl font-bold text-gray-900 tabular-nums" x-text="fmtNum(clicksPerWeek)"></div>
                    <div class="text-xs text-gray-500 mt-1">Clicks / week</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                    <div class="text-2xl font-bold text-gray-900 tabular-nums" x-text="fmtNum(conversionsPerWeek, 2)"></div>
                    <div class="text-xs text-gray-500 mt-1" x-text="goals[goal].label + 's / week'"></div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                    <div class="text-2xl font-bold text-gray-900 tabular-nums" x-text="fmtNum(conversionsPerMonth, 1)"></div>
                    <div class="text-xs text-gray-500 mt-1" x-text="goals[goal].label + 's / month'"></div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                    <div class="text-2xl font-bold text-gray-900 tabular-nums" x-text="costPerConversionLabel"></div>
                    <div class="text-xs text-gray-500 mt-1">Cost per conversion</div>
                </div>
            </div>

            {{-- Frequency helper --}}
            <div class="text-center text-sm text-gray-500" x-show="conversionsPerWeek < 1 && conversionsPerWeek > 0">
                In plain English: <span class="font-medium text-gray-700" x-text="frequencyLabel"></span>
            </div>

            {{-- ── Learning check ────────────────────── --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <h3 class="text-sm font-semibold text-gray-800">Can I learn anything on this budget?</h3>

                {{-- Test window --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-gray-600">Test window:</span>
                    <template x-for="days in [7, 14, 30]" :key="days">
                        <button
                            type="button"
                            @click="testWindow = days"
                            class="px-3 py-1 rounded-full border text-xs font-medium transition-colors"
                            :class="testWindow === days
                                ? 'bg-slate-900 text-white border-slate-900'
                                : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            x-text="days + ' days'"
                        ></button>
                    </template>
                </div>

                {{-- Editable thresholds toggle --}}
                <div>
                    <button
                        type="button"
                        @click="showThresholds = !showThresholds"
                        class="text-xs text-gray-400 hover:text-gray-600 underline underline-offset-2 transition-colors"
                        x-text="showThresholds ? 'Hide thresholds' : 'Edit thresholds'"
                    ></button>
                    <div x-show="showThresholds" x-transition class="mt-3 grid grid-cols-2 gap-4">
                        <div>
                            <label for="gab-min-clicks" class="block text-xs font-medium text-gray-600 mb-1">Min. clicks to learn</label>
                            <input
                                type="number"
                                id="gab-min-clicks"
                                min="10"
                                step="10"
                                x-model.number="minClicks"
                                class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            />
                        </div>
                        <div>
                            <label for="gab-min-conv" class="block text-xs font-medium text-gray-600 mb-1">Min. conversions to learn</label>
                            <input
                                type="number"
                                id="gab-min-conv"
                                min="1"
                                step="1"
                                x-model.number="minConversions"
                                class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            />
                        </div>
                    </div>
                </div>

                {{-- Verdict --}}
                <div
                    class="rounded-xl p-4 border flex gap-3"
                    :class="verdictConfig.color"
                >
                    <span
                        class="inline-flex items-center justify-center w-8 h-8 rounded-full text-sm font-bold shrink-0"
                        :class="verdictConfig.iconBg"
                        x-text="verdictConfig.icon"
                    ></span>
                    <div>
                        <p class="font-semibold text-sm" x-text="verdictConfig.title"></p>
                        <p class="mt-1 text-xs leading-relaxed opacity-90" x-text="verdictConfig.message"></p>
                    </div>
                </div>

                {{-- Window stats --}}
                <div class="grid grid-cols-2 gap-3 text-center">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-0.5" x-text="'Clicks in ' + testWindow + ' days'"></p>
                        <p class="font-semibold text-gray-900 tabular-nums" x-text="'~' + fmtNum(clicksInWindow)"></p>
                        <p class="text-[11px] mt-0.5" :class="clicksInWindow >= minClicks ? 'text-emerald-600' : 'text-red-500'" x-text="clicksInWindow >= minClicks ? 'Above ' + minClicks + ' threshold' : 'Below ' + minClicks + ' threshold'"></p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-0.5" x-text="'Conversions in ' + testWindow + ' days'"></p>
                        <p class="font-semibold text-gray-900 tabular-nums" x-text="'~' + fmtNum(conversionsInWindow, 1)"></p>
                        <p class="text-[11px] mt-0.5" :class="conversionsInWindow >= minConversions ? 'text-emerald-600' : 'text-red-500'" x-text="conversionsInWindow >= minConversions ? 'Above ' + minConversions + ' threshold' : 'Below ' + minConversions + ' threshold'"></p>
                    </div>
                </div>
            </div>

            {{-- ── Next steps ────────────────────────── --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-3">
                <h3 class="text-sm font-semibold text-gray-800">Do this next</h3>
                <ol class="space-y-2">
                    <template x-for="(step, i) in nextSteps" :key="i">
                        <li class="flex gap-3 text-sm text-gray-700 leading-relaxed">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-gray-100 text-gray-500 text-xs font-medium shrink-0 mt-0.5" x-text="i + 1"></span>
                            <span x-text="step"></span>
                        </li>
                    </template>
                </ol>
            </div>

            {{-- ── Advanced: What CPC can I afford? ──── --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <button
                    type="button"
                    @click="showAdvanced = !showAdvanced"
                    class="w-full flex items-center justify-between px-5 py-4 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors"
                >
                    <span>What CPC can I afford?</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="showAdvanced && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="showAdvanced" x-transition x-cloak class="px-5 pb-5 space-y-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 pt-3">Enter what you're willing to pay per conversion and we'll work backwards to find your maximum CPC.</p>
                    <div class="max-w-xs">
                        <label for="gab-target-cpc" class="block text-sm font-medium text-gray-700 mb-1">Target cost per conversion</label>
                        <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                            <span class="inline-flex items-center bg-gray-50 border-r border-gray-200 px-3 text-sm text-gray-500" x-text="currency"></span>
                            <input
                                type="number"
                                id="gab-target-cpc"
                                min="1"
                                step="5"
                                x-model.number="targetCostPerConversion"
                                class="block w-full border-0 px-3 py-2.5 text-sm focus:ring-0"
                                placeholder="e.g. 50"
                            />
                        </div>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-4" x-show="maxAffordableCpc > 0">
                        <p class="text-sm text-gray-700">
                            At <span class="font-semibold" x-text="conversionRate + '%'"></span> conversion rate, you can afford a maximum CPC of
                            <span class="font-bold text-slate-900" x-text="currency + maxAffordableCpc.toFixed(2)"></span>.
                        </p>
                        <p class="text-xs text-gray-500 mt-1.5" x-text="'Formula: ' + currency + targetCostPerConversion + ' target \u00d7 ' + conversionRate + '% conversion rate = ' + currency + maxAffordableCpc.toFixed(2) + ' max CPC'"></p>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- Empty / invalid state --}}
    <template x-if="!isValid">
        <div class="text-center py-8 text-gray-400 text-sm rounded-xl border border-dashed border-gray-200 bg-gray-50">
            Enter your weekly budget and cost per click above to see your forecast.
        </div>
    </template>
</div>

@push('scripts')
<script>
function googleAdsBudgetCalculator() {
    return {
        budget: 30,
        currency: '\u00a3',
        goal: 'signup',

        cpcPreset: 'medium',
        cpc: 2.50,
        conversionRate: 5,

        testWindow: 30,
        minClicks: 100,
        minConversions: 3,
        showThresholds: false,

        showAdvanced: false,
        targetCostPerConversion: 50,

        copyFeedback: 'Copy summary',

        goals: {
            demo:   { label: 'Demo request',      rate: 2,  tag: 'Hardest',  tagColor: 'text-red-700 bg-red-50 border-red-200' },
            signup: { label: 'Email signup',       rate: 5,  tag: 'Easier',   tagColor: 'text-amber-700 bg-amber-50 border-amber-200' },
            guide:  { label: 'Guide / PDF click',  rate: 10, tag: 'Easiest',  tagColor: 'text-emerald-700 bg-emerald-50 border-emerald-200' },
        },

        cpcOptions: {
            high:   { value: 5.00, label: 'High' },
            medium: { value: 2.50, label: 'Medium' },
            low:    { value: 1.00, label: 'Low' },
        },

        setGoal(key) {
            this.goal = key;
            this.conversionRate = this.goals[key].rate;
        },

        setCpc(preset) {
            this.cpcPreset = preset;
            this.cpc = this.cpcOptions[preset].value;
        },

        get isValid() {
            return this.budget > 0 && this.cpc > 0 && this.conversionRate > 0;
        },

        get clicksPerWeek() {
            if (!this.isValid) return 0;
            return this.budget / this.cpc;
        },

        get conversionsPerWeek() {
            return this.clicksPerWeek * (this.conversionRate / 100);
        },

        get conversionsPerMonth() {
            return this.conversionsPerWeek * 4.33;
        },

        get costPerConversion() {
            if (this.conversionsPerWeek <= 0) return 0;
            return this.budget / this.conversionsPerWeek;
        },

        get costPerConversionLabel() {
            if (this.conversionsPerWeek <= 0) return 'N/A';
            const v = this.costPerConversion;
            if (v > 99999) return this.currency + '99,999+';
            return this.fmtMoney(v);
        },

        get clicksInWindow() {
            return this.clicksPerWeek * (this.testWindow / 7);
        },

        get conversionsInWindow() {
            return this.conversionsPerWeek * (this.testWindow / 7);
        },

        get frequencyLabel() {
            const cpw = this.conversionsPerWeek;
            if (cpw >= 2) return '\u2248 ' + this.fmtNum(cpw, 1) + ' per week';
            if (cpw >= 1) return '\u2248 1 per week';
            if (cpw > 0) {
                const weeks = Math.round(1 / cpw);
                if (weeks <= 52) return '\u2248 1 every ' + weeks + ' week' + (weeks === 1 ? '' : 's');
                return 'less than 1 per year at this rate';
            }
            return 'none at this rate';
        },

        get verdict() {
            if (this.clicksInWindow < this.minClicks) return 'too_few_clicks';
            if (this.conversionsInWindow < this.minConversions) return 'low_conversions';
            return 'can_learn';
        },

        get verdictConfig() {
            const cfgs = {
                too_few_clicks: {
                    title: 'Too small to learn yet',
                    icon: '\u2717',
                    color: 'bg-red-50 border-red-200 text-red-800',
                    iconBg: 'bg-red-100 text-red-600',
                    message: 'With ~' + this.fmtNum(this.clicksInWindow) + ' clicks in ' + this.testWindow + ' days, you won\u2019t have enough data to learn what works. You need at least ' + this.minClicks + ' clicks to draw any conclusions.',
                },
                low_conversions: {
                    title: 'Clicks OK, but conversions too few',
                    icon: '!',
                    color: 'bg-amber-50 border-amber-200 text-amber-800',
                    iconBg: 'bg-amber-100 text-amber-700',
                    message: 'You\u2019ll get ~' + this.fmtNum(this.clicksInWindow) + ' clicks (enough to learn from), but only ~' + this.fmtNum(this.conversionsInWindow, 1) + ' conversions \u2014 below the ' + this.minConversions + ' minimum. Focus on improving your landing page or try a softer goal.',
                },
                can_learn: {
                    title: 'You can learn on this budget',
                    icon: '\u2713',
                    color: 'bg-emerald-50 border-emerald-200 text-emerald-800',
                    iconBg: 'bg-emerald-100 text-emerald-700',
                    message: '~' + this.fmtNum(this.clicksInWindow) + ' clicks and ~' + this.fmtNum(this.conversionsInWindow, 1) + ' conversions in ' + this.testWindow + ' days gives you enough data to start learning what works.',
                },
            };
            return cfgs[this.verdict];
        },

        get nextSteps() {
            const s = [];
            if (this.verdict === 'too_few_clicks') {
                s.push('Target long-tail keywords (3\u20134 word phrases) to bring your CPC down.');
                if (this.goal !== 'guide') {
                    s.push('Start with \u201cguide click\u201d as your goal \u2014 it\u2019s the easiest way to get enough data on a small budget.');
                }
                const neededBudget = Math.ceil((this.minClicks / (this.testWindow / 7)) * this.cpc);
                s.push('To hit ' + this.minClicks + ' clicks in ' + this.testWindow + ' days at your current CPC, you\u2019d need ~' + this.currency + neededBudget + '/week.');
                s.push('Use Google Keyword Planner (free) to find cheaper keyword opportunities in your niche.');
            } else if (this.verdict === 'low_conversions') {
                s.push('Keep your ads running unchanged for the full ' + this.testWindow + ' days \u2014 don\u2019t tweak daily.');
                s.push('Focus on your landing page: one clear headline, one CTA, fast mobile load time.');
                if (this.goal === 'demo') {
                    s.push('Try a softer goal first (e.g. email signup) \u2014 build trust before asking for a demo.');
                }
                s.push('Check your search terms report weekly and add negative keywords for irrelevant queries.');
                s.push('Test a different headline or offer on your landing page to lift conversion rate.');
            } else {
                s.push('Set up conversion tracking in Google Ads before spending a penny.');
                s.push('Start with exact-match keywords only \u2014 this keeps costs predictable on a small budget.');
                s.push('Write 3 ad variations and let Google optimise which one shows most often.');
                s.push('Don\u2019t touch anything for ' + this.testWindow + ' days \u2014 let the data accumulate.');
                s.push('Review your search terms report weekly and add negatives for junk queries.');
            }
            return s;
        },

        get maxAffordableCpc() {
            if (this.conversionRate <= 0 || this.targetCostPerConversion <= 0) return 0;
            return this.targetCostPerConversion * (this.conversionRate / 100);
        },

        get summaryHeadline() {
            if (!this.isValid) return '';
            return this.currency + this.budget + '/week at ' + this.currency + this.fmtNum(this.cpc, 2) + ' CPC \u2248 ' + this.fmtNum(this.clicksPerWeek) + ' clicks/week.';
        },

        get summaryDetail() {
            if (!this.isValid) return '';
            const gl = this.goals[this.goal].label.toLowerCase() + 's';
            return 'At ' + this.conversionRate + '% conversion rate \u2248 ' + this.fmtNum(this.conversionsPerWeek, 2) + ' ' + gl + '/week (' + this.frequencyLabel + ').';
        },

        get summaryFull() {
            return this.summaryHeadline + '\n' + this.summaryDetail + '\nCost per conversion: ' + this.costPerConversionLabel + '.';
        },

        fmtNum(n, dp) {
            if (dp === undefined) dp = 1;
            if (n === 0) return '0';
            if (n >= 100) return Math.round(n).toLocaleString();
            if (n >= 10) return n.toFixed(dp).replace(/\.0+$/, '');
            if (n >= 1) return n.toFixed(dp);
            if (n >= 0.01) return n.toFixed(2);
            return n.toFixed(3);
        },

        fmtMoney(n) {
            if (!n || n <= 0 || !isFinite(n)) return this.currency + '0.00';
            if (n >= 1000) return this.currency + Math.round(n).toLocaleString();
            return this.currency + n.toFixed(2);
        },

        copySummary() {
            if (!navigator.clipboard || !this.isValid) return;
            navigator.clipboard.writeText(this.summaryFull).then(() => {
                this.copyFeedback = 'Copied!';
                setTimeout(() => { this.copyFeedback = 'Copy summary'; }, 2000);
            });
        },
    };
}
</script>
@endpush
