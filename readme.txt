=== Biorhythm.com Calculator ===
Contributors: maik1742
Tags: biorhythm, calculator, horoscope, wellness, widget
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A free biorhythm calculator for your site: today's physical, emotional and intellectual values with a chart. No cookies, no tracking, four languages.

== Description ==

Let your visitors calculate their biorhythm right on your website. They enter their date of birth and instantly see:

* today's values for the physical (23 days), emotional (28 days) and intellectual (33 days) cycles,
* a chart of the next days with critical days marked,
* a short, friendly summary.

The calculator comes from [biorhythm.com](https://biorhythm.com/), the successor of the classic biorhythm programs SuperBio (DOS, 1980s) and WinBio (Windows, 1994).

**Privacy-friendly:** no cookies, no local storage, no analytics, no ads in the calculator. The birth date is processed only in the visitor's browser and is never transmitted.

**Languages:** English, German, Italian and Spanish – automatically matching your site language, or chosen per block.

= How to use =

* **Block editor:** add the block “Biorhythm calculator”.
* **Shortcode:** `[biorhythm]`, optionally `[biorhythm lang="de" height="600"]`.
* **Widget areas:** use the block or the classic widget “Biorhythm calculator”.

Default language and height are set under *Settings → Biorhythm*.

= Credit link =

The plugin adds **no links** to your site unless you allow it: the calculator is shown without any link, and a small text link to biorhythm.com below the calculator is **off by default**. You can switch it on under *Settings → Biorhythm* if you would like to support the project.

= Disclaimer =

Biorhythm theory is a model from the 19th century and is not scientifically supported. The calculator is meant for entertainment and self-reflection, not as medical advice.

== External services ==

This plugin embeds the calculator from biorhythm.com in an iframe. It needs this service to work: the calculation and the chart are delivered by biorhythm.com.

* **What is sent and when:** when a visitor opens a page containing the calculator, their browser loads `https://biorhythm.com/<language>/embed/`. As with any embedded content, the request transmits technically necessary data such as the IP address and browser information to biorhythm.com and its host Netlify, Inc. The birth date entered is **not** transmitted.
* **Service provider:** biorhythm.com, Germany – operator details in the [legal notice](https://biorhythm.com/en/legal-notice/).
* **Terms and privacy:** [Privacy policy](https://biorhythm.com/en/privacy/) · [Imprint / legal notice](https://biorhythm.com/en/legal-notice/) · Host: [Netlify privacy policy](https://www.netlify.com/privacy/)

The plugin adds a suggested paragraph for your own privacy policy under *Settings → Privacy*.

== Installation ==

1. Install the plugin from *Plugins → Add New* (search for “biorhythm”) or upload the ZIP file.
2. Activate it.
3. Add the “Biorhythm calculator” block or the shortcode `[biorhythm]` to a page.

== Frequently Asked Questions ==

= Does the calculator set cookies or track visitors? =

No. It uses no cookies, no local storage and no analytics.

= Can I change the colours? =

The calculator follows the visitor's light or dark mode automatically. Custom colours are not available yet.

= How tall should the calculator be? =

The default of 560 pixels fits the form, the values and the chart at full width (480 pixels). In a narrow sidebar about 500 pixels are enough.

= Is it free? =

Yes, completely free, with no ads inside the calculator.

== Screenshots ==

1. The calculator on a page.
2. Block settings in the editor.
3. Settings → Biorhythm.

== Changelog ==

= 1.0.0 =
* First release: block, shortcode, classic widget, settings page, translations for German, Italian and Spanish.
