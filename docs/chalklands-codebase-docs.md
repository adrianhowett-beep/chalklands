# Chalklands Residents Association – Front‑end Codebase Documentation

## 1. Overview

This repository contains the front‑end codebase for the **Chalklands Residents Association (CRA)** website.

The site is designed to:

- Communicate estate news, road and traffic updates, and environmental initiatives.
- Provide clear guidance on access controls (gates and bollards) and the legal status of the estate roads.
- Offer a simple, accessible experience for residents of all ages and abilities.

The implementation uses a **component‑driven design system** based on Tailwind CSS and a small set of UI primitives from shadcn/ui.

---

## 2. Tech Stack

- **Framework:** React + (optional) Next.js for routing and SSR/SSG.
- **Styling:** Tailwind CSS with a custom **Chalklands** theme.
- **UI Library:** [shadcn/ui](https://ui.shadcn.com/) components styled via Tailwind.
- **Package Manager:** `npm` or `pnpm`.
- **Linting & Formatting:** ESLint and Prettier (optional but recommended).

> Note: If this project is not using Next.js, the structure still applies – replace `app/` or `pages/` with your chosen routing setup.

---

## 3. Project Structure

A suggested directory layout:

```text
.
├─ app/ or src/
│  ├─ (public)/              # Public pages (Home, Residents Info, Contact)
│  ├─ (notices)/             # Roadworks, traffic, environmental notices
│  ├─ layout.tsx             # Root layout (header, footer, theme provider)
│  └─ page.tsx               # Homepage
├─ components/
│  ├─ layout/
│  │  ├─ main-layout.tsx     # Main page frame
│  │  ├─ header.tsx          # Top navigation
│  │  └─ footer.tsx          # Footer with contact / links
│  ├─ ui/                    # shadcn/ui primitives (button, card, badge, etc.)
│  ├─ notices/
│  │  ├─ notice-card.tsx     # Reusable card for road / estate updates
│  │  └─ alert-banner.tsx    # Top-of-page alerts (e.g. road closures)
│  ├─ content/
│  │  ├─ section.tsx         # Generic text section wrapper
│  │  └─ hero.tsx            # Simple hero with title & intro copy
│  └─ forms/
│     └─ contact-form.tsx    # Contact / enquiry form
├─ lib/
│  ├─ content.ts             # Content helpers and types
│  └─ notices.ts             # Notice categories (Road, Parking, Environment)
├─ public/
│  ├─ images/
│  │  └─ chalklands-logo.png
│  └─ favicon.ico
├─ styles/
│  ├─ globals.css            # Tailwind base imports + global resets
│  └─ typography.css         # Optional typography utilities
├─ tailwind.config.js
├─ postcss.config.js
├─ tsconfig.json (if using TypeScript)
├─ package.json
└─ README.md
```

---

## 4. Design System & Theme

### 4.1 Tailwind Configuration

The core Chalklands palette is defined in `tailwind.config.js`:

```js
// tailwind.config.js
module.exports = {
  content: ["./app/**/*.{ts,tsx,js,jsx}", "./components/**/*.{ts,tsx,js,jsx}"],
  theme: {
    extend: {
      colors: {
        chalklands: {
          blue: "#1976B5",
          navy: "#0D3A55",
          sky: "#58A9D8",
          mist: "#E9F3F9",
          white: "#FFFFFF",
          green: "#4B6E3B",
          meadow: "#DCEAD0",
          bollard: "#B4BFC5",
          asphalt: "#3B3F42",
        },
      },
      fontFamily: {
        sans: ["Inter", "system-ui", "sans-serif"],
        serif: ["Merriweather", "Georgia", "serif"],
      },
      borderRadius: {
        soft: "6px",
        button: "4px",
      },
      boxShadow: {
        subtle: "0 1px 4px rgba(0, 0, 0, 0.08)",
        card: "0 2px 8px rgba(0, 0, 0, 0.12)",
      },
    },
  },
  plugins: [],
};
```

### 4.2 Typographic Scale

Recommended utility combinations:

- **Page title (H1):** `font-serif text-4xl text-chalklands-navy`
- **Section title (H2):** `font-serif text-3xl text-chalklands-blue`
- **Sub-heading (H3):** `font-sans text-2xl text-chalklands-navy`
- **Body text:** `font-sans text-base text-chalklands-asphalt leading-relaxed`
- **Small text / legal:** `text-sm text-chalklands-bollard`

---

## 5. Core Components

### 5.1 Buttons

Primary button:

```tsx
<button className="inline-flex items-center justify-center px-4 py-2 rounded-button bg-chalklands-blue text-white text-sm font-medium hover:bg-chalklands-navy focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-chalklands-sky">
  Primary action
</button>
```

Secondary button:

```tsx
<button className="inline-flex items-center justify-center px-4 py-2 rounded-button border border-chalklands-blue bg-chalklands-mist text-chalklands-blue text-sm font-medium hover:bg-chalklands-sky/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-chalklands-blue">
  Secondary action
</button>
```

### 5.2 Notice Card

Used for roadworks, parking changes, or environmental updates.

```tsx
export function NoticeCard({ title, category, date, children }) {
  const categoryStyles: Record<string, string> = {
    road: "bg-chalklands-asphalt text-white",
    parking: "bg-chalklands-blue text-white",
    environment: "bg-chalklands-green text-white",
  };

  return (
    <article className="rounded-soft shadow-card border border-chalklands-mist bg-white overflow-hidden">
      <header className={`px-4 py-2 text-sm font-medium ${categoryStyles[category] ?? "bg-chalklands-blue text-white"}`}>
        <div className="flex items-center justify-between gap-2">
          <span>{title}</span>
          {date && <time className="opacity-80 text-xs">{date}</time>}
        </div>
      </header>
      <div className="p-4 text-sm text-chalklands-asphalt leading-relaxed">
        {children}
      </div>
    </article>
  );
}
```

---

## 6. shadcn/ui Integration

If using shadcn/ui:

1. Install and initialise shadcn as per official docs.
2. Place generated components in `components/ui/`.
3. Update the `tailwind.config.js` content array to include `components/ui/**/*`.

Example usage in a page:

```tsx
import { Card, CardHeader, CardTitle, CardContent } from "@/components/ui/card";

export function ResidentsCard() {
  return (
    <Card className="bg-white border border-chalklands-mist shadow-card">
      <CardHeader>
        <CardTitle className="font-serif text-xl text-chalklands-navy">
          For Residents
        </CardTitle>
      </CardHeader>
      <CardContent className="text-sm text-chalklands-asphalt space-y-2">
        <p>
          Find information on road maintenance, access controls, and how we work together
          to maintain the estate for everyone.
        </p>
      </CardContent>
    </Card>
  );
}
```

---

## 7. Environment Setup

### 7.1 Prerequisites

- Node.js (LTS)
- `npm` or `pnpm`

### 7.2 Installation

```bash
# Install dependencies
npm install
# or
pnpm install
```

### 7.3 Local Development

```bash
npm run dev
# or
pnpm dev
```

By default the app runs on `http://localhost:3000`.

### 7.4 Build & Production

```bash
npm run build
npm run start
# or
pnpm build && pnpm start
```

---

## 8. Content & Accessibility Guidelines

The Chalklands site serves a broad residential audience. Content and UI should:

1. **Use plain, unambiguous language.**
   - Explain decisions (e.g. bollard installation, road closures) clearly.
   - Avoid jargon where possible.

2. **Be accessible:**
   - Maintain sufficient colour contrast.
   - Ensure all interactive elements are keyboard accessible.
   - Provide `aria-labels` or visually hidden text where icons are used without labels.
   - Use structured headings (`h1`–`h3`) for screen reader clarity.

3. **Highlight critical notices:**
   - Use the notice card component for planned works, emergencies, or key legal updates.
   - Surface high‑priority items above the fold on the homepage.

4. **Reflect the estate’s character:**
   - Image choices: quiet lanes, greenery, hedgerows, bollards, gates.
   - Avoid commercial stock imagery where possible.

---

## 9. Deployment

The site can be deployed to:

- **Static hosting** (e.g. Netlify, Vercel, S3 + CloudFront) if using static export or SSG.
- **Node hosting** (e.g. Vercel, Render, traditional VPS) for SSR.

General steps:

1. Configure environment variables (if any) in your host.
2. Run the production build (`npm run build`).
3. Deploy via Git integration or CLI as recommended by your hosting provider.

---

## 10. Maintenance & Extension

- Keep Tailwind design tokens (**`chalklands.*` colours, typography, spacing**) as the single source of truth for the visual identity.
- Introduce new page types (e.g. “History”, “Planning Timeline”, “Environment”) using existing layout and section components to maintain consistency.
- When adding components, prefer:
  1. `components/ui/` for generic reusable primitives.
  2. `components/[domain]/` for domain‑specific UI (e.g. `notices`, `residents`, `governance`).

---

## 11. Contact & Ownership

- **Product Owner:** Chalklands Residents Association (Committee)
- **Primary Goals:**
  - Keep residents informed.
  - Protect the infrastructure and environment of the estate.
  - Provide a clear, respectful explanation of access controls and estate rules.

Updates to the design system or content model should be reviewed by the CRA committee (or delegated digital lead) before being deployed to production.
