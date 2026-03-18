<?php

declare(strict_types=1);

namespace URLCV\GoogleAdsBudgetCalculator\Laravel;

use App\Tools\Contracts\ToolInterface;

/**
 * Laravel tool adapter for the Google Ads Budget Calculator.
 * Frontend-only: all logic runs in the browser via Alpine.js.
 */
class GoogleAdsBudgetCalculatorTool implements ToolInterface
{
    public function slug(): string
    {
        return 'google-ads-budget-calculator';
    }

    public function name(): string
    {
        return 'Google Ads budget calculator';
    }

    public function summary(): string
    {
        return 'See what a small Google Ads budget will realistically get you — clicks, conversions, and a clear next step.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Google Ads budget calculator

Starting Google Ads on a small budget? This calculator answers the one question every beginner has:

> "If I spend £X/week, what will I realistically get — and what should I do next?"

### How it works

1. **Enter your weekly budget** (defaults to £30/week)
2. **Pick your goal** — demo request, email signup, or guide click — each with a realistic conversion rate preset
3. **See your forecast** — expected clicks, conversions, cost per conversion, and whether your budget is enough to learn anything meaningful

### The learning check

The tool runs a simple sanity check: given your budget and assumptions, will you collect enough clicks and conversions in your test window to draw any conclusions? If not, it tells you exactly what to change — lower CPC, softer goal, or more budget.

### What you'll learn

- Whether your budget is meaningful for your chosen goal
- Whether to aim for demos or start with a softer conversion first
- The single most important thing to change next (budget, CPC strategy, or landing page)

### Advanced: "What CPC can I afford?"

An optional reverse calculator — enter your target cost per conversion and see the maximum CPC you can afford at your current conversion rate.

No AI, no fluff. Just arithmetic and honest advice.
MD;
    }

    public function categories(): array
    {
        return ['marketing'];
    }

    public function tags(): array
    {
        return ['google-ads', 'ppc', 'budget', 'marketing', 'advertising', 'calculator'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'google-ads-budget-calculator::google-ads-budget-calculator';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 115;
    }
}
