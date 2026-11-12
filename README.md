# Goonj Theme

Custom WordPress theme for Goonj Music Academy. Deploys to `wp-content/themes/goonjtheme` via Hostinger Git.

## On activation
Auto-creates: 9 courses, 4 instructors, Home/About/Contact pages, primary menu, static front page, pretty permalinks. (Runs once; existing content is never overwritten.)

## Editing
- **Courses** → pricing (group/individual, levels, or on-enquiry), mode, instructors, "instrument provided", learning points.
- **Instructors** → photo (featured image), role, experience, credentials, bio.
- **Enquiries** → every form submission is saved here and emailed.
- **Appearance → Customize → Goonj Settings** → phones, WhatsApp, email, address, timings, map, socials, instrument popup.

## SEO content
- Set **Customize → Goonj Settings → Contact Details → City / area** to add local keywords to titles, H1s and meta (e.g. "Guitar Classes in Delhi").
- Course pages: long-form content (editor), SEO keyword/H1 + FAQs (Course Details box). FAQs output FAQPage schema.
- 5 starter blog articles are created under Posts; Blog page is set as the posts page.

## Speed build
CSS/JS are served minified (`*.min.css`, `*.min.js`). After editing any file in `assets/css` or `assets/js`, rebuild and commit the min files:
```
npm i purgecss clean-css terser   # once, anywhere
NODE_PATH=/path/to/node_modules node tools/build.js
```
Define `SCRIPT_DEBUG` as true in wp-config.php to load the unminified sources while developing.
