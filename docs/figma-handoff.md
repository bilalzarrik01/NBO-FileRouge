# NBO Figma Handoff

This project is a Laravel/Tailwind web app. Figma does not directly import Laravel, Blade, or HTML as a native design file from the file browser, so the practical workflow is:

1. Run the app locally.
2. Import the rendered pages into Figma with a website-to-Figma plugin.
3. Rebuild the reusable design system in Figma using the tokens in `docs/figma-tokens.json`.

References:

- Figma import support: https://help.figma.com/hc/en-us/articles/360041003114-Import-files-into-Figma
- Editable website import workflow: https://html.to.design/docs/what-is-html-to-design/

## 1. Run The Project

From the project root:

```powershell
cd "c:\Users\pc\Documents\file rouge\NBO"
npm run dev
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

Keep both commands running while importing pages into Figma.

## 2. Pages To Import

Import the public landing page first:

```text
/
```

Then log in and import the protected portal pages:

```text
/services
/subscriptions
/appointments
/about
/contact
/faq
/profile
```

Use these viewport sizes so the Figma file covers the real responsive states:

```text
Desktop: 1440 x 1024
Tablet: 768 x 1024
Mobile: 390 x 844
```

Recommended frame names:

```text
Home / Desktop
Home / Mobile
Services / Desktop
Services / Mobile
Tickets / Desktop
Tickets / Mobile
Recharge / Desktop
Recharge / Mobile
Contact / Desktop
Contact / Mobile
FAQ / Desktop
FAQ / Mobile
Profile / Desktop
Profile / Mobile
```

## 3. Import Into Figma

Use a new Figma Design file.

For public pages:

1. Install and run the `html.to.design` Figma plugin.
2. Paste the local URL, for example `http://127.0.0.1:8000/`.
3. Select the viewport.
4. Import the page.

For pages behind login:

1. Open the page in Chrome or Edge.
2. Log in normally.
3. Use the `html.to.design` browser extension flow so it captures the authenticated page state.
4. Import desktop and mobile versions separately.

## 4. Design Tokens

The CSS source of truth is:

```text
resources/css/app.css
```

The main variables are copied into:

```text
docs/figma-tokens.json
```

In Figma, create a variable collection named `NBO` and add:

```text
Colors: page, text, panel, brand, status, accents
Radii: md, lg, xl
Effects: shadow, shadow-strong
Font: Space Grotesk
```

If you use the Tokens Studio plugin, import `docs/figma-tokens.json` as a token set and then create Figma variables from it.

## 5. Components To Rebuild

After importing, convert the repeated layers into components:

```text
Brand
Site header
Primary navigation item
Button / primary
Button / ghost
Section heading
Section panel
Service card
Route card
Ticket card
Recharge card
Contact card
Form field
Auth panel
Footer
```

Create variants where the UI has states:

```text
Button: primary, ghost
Navigation item: default, active, hover
Auth panel: collapsed, login, register
Form field: default, focus, error
Card: default, hover
```

## 6. Asset Map

Use these files as the image source assets in Figma:

```text
public/images/logo/logo.png
public/images/gallery/bus-front.jpg
public/images/gallery/bus-side.jpg
public/images/gallery/bus-interior.jpg
public/images/services/*.jpg
public/images/tickets/*.jpg
public/images/recharge/*.jpg
public/images/contact/*.jpg
public/video.mp4
```

The landing hero uses video. If the import plugin does not preserve the video cleanly, replace it in Figma with a still image or a video layer using `public/video.mp4`.

## 7. Cleanup Checklist

After each import:

```text
Rename top-level frames clearly.
Group header, main content, and footer.
Replace duplicate colors with NBO variables.
Replace duplicate text styles with Figma text styles.
Turn repeated cards and buttons into components.
Check image cropping against the browser version.
Check mobile text wrapping against the browser version.
Keep form states as separate variants, not separate random copies.
```

## 8. Known Differences

Some browser effects may import as approximate layers:

```text
backdrop-filter blur
sticky header behavior
hover transitions
Alpine.js tab states
video hero playback
CSS clamp typography
```

Use the imported result as the accurate visual base, then make those parts clean Figma components and variants.
