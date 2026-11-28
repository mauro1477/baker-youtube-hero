Baker YouTube Hero

Install the ZIP via Plugins > Add New Plugin > Upload Plugin, then activate it.

WPBakery
Add the YouTube Video Hero element inside a full-width row. Use a stretched row
with no horizontal padding if you want the video to reach both viewport edges.
Edit the video, text above the heading, main heading, and button text and URL.
Optionally enter a fallback image URL copied from the WordPress Media Library.
Preview the page before replacing the existing Forester hero.

Shortcode
Paste the following into a Shortcode block or another shortcode-capable editor:

[baker_youtube_hero video="I7kqzNGlGRQ" eyebrow="Don't miss the next BIG wave" heading="WE BUILD BRANDS THAT OWNS IT." button_text="Contact" button_url="https://baker-creative.com/contact-us-2/" new_tab="yes"]

To add a fallback image, include poster_url="https://example.com/hero.jpg".
The button appears when both text and URL are provided. Omit new_tab to use
the current tab. Use one main H1 per page when placing the hero.

The background uses the YouTube IFrame API for muted autoplay and looping.
The fallback image defaults to the YouTube thumbnail and stays visible while playback is blocked,
or unavailable, and for visitors who prefer reduced motion. YouTube must allow
the video to be embedded. The heading and button use Forester theme classes.
