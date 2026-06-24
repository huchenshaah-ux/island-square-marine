# Island Square Marine

Premium luxury boat builder website for **Island Square Marine** — custom safari boats, dive boats, cargo vessels, and luxury yachts built for the Indian Ocean.

## Tech Stack

- **Framework:** Next.js 15+ App Router, TypeScript (Strict)
- **Styling:** Tailwind CSS v4, shadcn/ui components
- **Animations:** GSAP + ScrollTrigger, Framer Motion, Lenis smooth scrolling
- **3D:** Three.js, React Three Fiber, Drei
- **CMS:** Sanity CMS (ISR with fallback data)
- **Forms:** React Hook Form + Zod validation
- **Email:** Resend API
- **Deployment:** Vercel-optimized, Edge Runtime API routes

## Getting Started

### Prerequisites

- Node.js 18+
- npm

### Installation

```bash
cd island-square-marine
npm install
cp .env.example .env.local
npm run dev
```

Open [http://localhost:3000](http://localhost:3000).

### Environment Variables

Create `.env.local` from `.env.example`:

| Variable | Description |
|----------|-------------|
| `NEXT_PUBLIC_SANITY_PROJECT_ID` | Sanity project ID |
| `NEXT_PUBLIC_SANITY_DATASET` | Sanity dataset (default: `production`) |
| `RESEND_API_KEY` | Resend API key for email |
| `RESEND_FROM_EMAIL` | Sender email address |
| `RESEND_TO_EMAIL` | Company inbox for form submissions |
| `NEXT_PUBLIC_SITE_URL` | Production site URL |

Forms work without Resend configured (submissions succeed silently). Configure Resend for production email delivery.

## Project Structure

```
src/
├── app/                    # App Router pages, API routes, SEO
│   ├── api/quote/          # Quote form endpoint (Edge)
│   ├── api/contact/        # Contact form endpoint (Edge)
│   ├── opengraph-image.tsx # Dynamic OG image
│   ├── sitemap.ts
│   └── robots.ts
├── components/
│   ├── layout/             # Navbar, Footer
│   ├── sections/           # Page sections (Hero, Journey, etc.)
│   ├── ui/                 # shadcn-style UI primitives
│   ├── providers/          # Lenis, PWA providers
│   └── seo/                # JSON-LD component
├── lib/
│   ├── sanity/             # Sanity client, queries, image URL builder
│   ├── data/               # CMS fetchers + fallback content
│   ├── seo/                # Structured data schemas
│   └── validations/        # Zod schemas
sanity/schemas/             # Sanity CMS document schemas
public/
├── models/                 # Place boat.glb here for 3D viewer
├── icons/                  # PWA icons
├── manifest.json
└── sw.js                   # Service worker
```

## Features

- **Floating glassmorphism navbar** with auto-hide on scroll
- **Cinematic hero** with optimized background video
- **GSAP animated statistics** counters
- **Pinned Journey timeline** with 4 construction phases
- **Interactive 3D vessel viewer** (React Three Fiber)
- **Boat configurator** with live pricing
- **Fleet showcase** with hover animations
- **Filterable masonry gallery** with lightbox
- **Testimonial carousel** with autoplay
- **Multi-step quote wizard** with validation
- **Contact section** with form
- **Sanity CMS** integration with ISR
- **SEO:** Metadata API, dynamic OG images, JSON-LD, sitemap, robots.txt
- **PWA:** Manifest, service worker, offline support

## Sanity CMS Setup

1. Create a project at [sanity.io](https://www.sanity.io)
2. Add schemas from `sanity/schemas/index.ts` to your Sanity studio
3. Set `NEXT_PUBLIC_SANITY_PROJECT_ID` in `.env.local`
4. Content types: Fleet Models, Gallery Items, Testimonials, Projects, News

Without Sanity configured, the site uses built-in fallback content.

## 3D Model

Place an optimized GLB file at `public/models/boat.glb`. The viewer uses a procedural fallback boat when no model is present.

## Deploy to Vercel

```bash
npm run build
```

Or connect the repository to [Vercel](https://vercel.com) and set environment variables in the project dashboard. The included `vercel.json` configures security headers and Singapore region (`sin1`).

## Scripts

| Command | Description |
|---------|-------------|
| `npm run dev` | Start development server |
| `npm run build` | Production build |
| `npm run start` | Start production server |
| `npm run lint` | Run ESLint |

## Design System

| Token | Value |
|-------|-------|
| Deep Navy | `#08111F` |
| Ocean Blue | `#0F4C81` |
| Teak Gold | `#D4A15D` |
| Gray | `#A0AEC0` |
| Heading font | Playfair Display |
| Body font | Inter |

## License

Proprietary — Island Square Marine
