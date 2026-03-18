# Google Ads Budget Calculator

A beginner-friendly calculator that answers one question: **"If I spend £X/week on Google Ads, what will I realistically get?"**

Built for people starting PPC on a tiny budget (default £30/week). No AI, no fluff — just arithmetic and honest advice.

## What it does

1. Turns your **budget + CPC** into expected clicks
2. Turns **clicks + conversion rate** into expected conversions (demos, signups, or guide clicks)
3. Tells you whether your budget is **enough to learn** — or too small to draw conclusions
4. Gives a short, concrete **next-step checklist**

## Features

- **Goal picker** — choose demo request (hardest), email signup (easier), or guide click (easiest), each with realistic conversion rate defaults
- **CPC presets** — high / medium / low with one click, or enter your own
- **Learning check** — will you get enough clicks and conversions in your test window to learn anything?
- **Dynamic next steps** — context-aware checklist based on your specific situation
- **Reverse calculator** — "What CPC can I afford?" given a target cost per conversion
- **Copy summary** — share your forecast with a single click

## How it's built

Frontend-only tool using Alpine.js. All calculations run in the browser — zero server load, instant results. Ships as a Composer package that plugs into the URLCV tools platform.

## Links

- **Live tool:** [urlcv.com/tools/google-ads-budget-calculator](https://urlcv.com/tools/google-ads-budget-calculator)
- **All tools:** [urlcv.com/tools](https://urlcv.com/tools)
- **URLCV:** [urlcv.com](https://urlcv.com)
