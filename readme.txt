=== AIStockRadars Stock Discovery Widgets ===
Contributors: aistockradars
Tags: stock widget, stocks, stock discovery, sec filings, embed
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AIR, a free stock-discovery tool for small and mid-cap US stocks, on your site: tonight's widest gaps, a company card or a badge. No key, no cookies.

== Description ==

AIStockRadars Stock Discovery Widgets puts AIR, a free stock-discovery tool for small and mid-cap US stocks, on your WordPress site.

Every night AIR reads every new annual, quarterly and current report that the companies in its universe file with the SEC, and measures the Discovery Gap: the distance between a company's documented progress and the market's attention to it. The widgets show that reading as band words with labelled confidences. They never show prices.

AIR is research, not investment advice.

Three widgets, as a block or a shortcode:

* **Tonight's widest gaps** — the companies with the widest Discovery Gap in the latest nightly reading, five rows or three.
* **Company card** — one company's Discovery Gap band, its gap confidence and its AIR reading.
* **Badge** — a small image with a company's Discovery Gap band, linking to that company's page on AIR.

Free, with no account and no key. The plugin has no settings page and stores nothing but the block's own settings. On your visitors' pages it adds only the widget's markup: no script, no stylesheet, no cookie.

Each widget prints the date of the reading it shows. If tonight's reading is not available, the gap list says so instead of showing an older night.

== Installation ==

1. Install the plugin from Plugins → Add New, or upload the zip under Plugins → Add New → Upload Plugin, then activate it.
2. In the block editor, add the "AIStockRadars Widget" block. Pick the widget type in the block settings and, for a company card or badge, enter a ticker.
3. In the classic editor or a page builder, use the shortcode instead:

`[aistockradars_widget type="gaps" rows="5"]`
`[aistockradars_widget type="company" ticker="USAR"]`
`[aistockradars_widget type="badge" ticker="USAR"]`

Add `credit="yes"` to the gap list or the company card to show a "Powered by AIR" link below it. It is off unless you turn it on.

== Frequently Asked Questions ==

= Does it set cookies? =

No. The widgets set no cookies, run no scripts and send no analytics, and the plugin adds none of its own.

= Do I need an API key or an account? =

No. The widgets are free and need no sign-up and no key.

= Where does the data come from? =

From AIR's own nightly reading of company filings on SEC EDGAR. The widgets show AIR's Discovery Gap band words, the AIR reading and labelled confidences. They never show stock prices.

= How often does it update? =

AIR scores every company in its universe every night. The widgets refresh at most every hour and always print the date of the reading they show.

= Can I change the size? =

The width can shrink to fit a narrow column. The height is fixed: the widgets run no script, so they cannot resize their own frame.

= Does it add a link to my page? =

Only if you choose to. The "Powered by AIR" link below the gap list and the company card is off by default; turn it on in the block settings or with `credit="yes"`. The badge is itself a link to the company's page on AIR. Links inside the widgets open AIR in a new tab.

= What happens with an unknown or misspelled ticker? =

Tickers are letters, digits, dots and dashes, up to ten characters. Anything else renders nothing on your page. For a company AIR has no record of, the company card shows "Not found" and the badge shows no image. A company that has left AIR's universe shows AIR's notice instead of scores.

== External services ==

This plugin shows widgets served by AIR (https://www.aistockradars.com), the stock-research service that produces them. The plugin cannot work without it.

When a visitor views a page with an AIR widget, their browser loads the widget from https://www.aistockradars.com: an iframe for the gap list and the company card, an image for the badge. That request carries what any browser sends when loading a web resource: the visitor's IP address, browser user agent and, under browsers' default referrer policy, the address of the site's domain (not the full page URL). The widgets set no cookies, run no scripts and send no analytics.

The plugin itself contacts no server: nothing is sent when you install, activate or edit.

* Terms of use: https://www.aistockradars.com/terms
* Privacy policy: https://www.aistockradars.com/privacy

== Screenshots ==

1. The AIStockRadars Widget block in the editor, with its settings.
2. Tonight's widest gaps on a published page.
3. A company card added with the shortcode.

== Changelog ==

= 1.0.0 =
* First release: the AIStockRadars Widget block and the [aistockradars_widget] shortcode.
