# Database Schema — Island Square Boat Builders

## Entity Relationship Overview

```
users ────────────────────────── Admin authentication
services ─────────────────────── Boat building services (EN/DV)
projects ─────────────────────── Portfolio gallery items
blog_posts ───────────────────── News & blog articles
testimonials ─────────────────── Customer reviews
timeline_events ──────────────── Company journey milestones
team_members ─────────────────── About page team
quotations ─────────────────────── Quotation request submissions
contact_messages ─────────────── Contact form submissions
settings ─────────────────────── Site configuration key-value pairs
```

## Table Details

### users
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar | Display name |
| email | varchar | Unique login email |
| password | varchar | Hashed password |
| is_admin | boolean | Admin access flag |

### services
| Column | Type | Description |
|--------|------|-------------|
| title_en / title_dv | varchar | Bilingual title |
| slug | varchar | SEO-friendly URL |
| description_en / description_dv | text | Bilingual description |
| icon | varchar | Bootstrap Icons class |
| image | varchar | Image path or URL |
| sort_order | int | Display order |
| is_active | boolean | Visibility flag |

### projects
| Column | Type | Description |
|--------|------|-------------|
| title_en / title_dv | varchar | Bilingual title |
| slug | varchar | SEO URL |
| category | varchar | fiberglass, wooden, dive, passenger, fishing, workshop |
| image | varchar | Main image |
| gallery | json | Additional images array |
| specifications | json | Key-value specs |
| before_image / after_image | varchar | Before/after comparison |
| is_featured | boolean | Show on homepage |
| completed_at | date | Completion date |

### quotations
| Column | Type | Description |
|--------|------|-------------|
| reference | varchar | Unique tracking ID (ISB-XXXXXXXX) |
| full_name, email, phone | varchar | Customer info |
| location | varchar | Island/atoll |
| boat_type, material | varchar | fiberglass or wooden |
| length, width, passenger_capacity | varchar | Dimensions |
| engine_requirements | text | Engine specs |
| intended_use, budget | varchar | Project details |
| attachments | json | Uploaded file paths |
| status | varchar | pending, reviewing, quoted, accepted, declined |
| admin_notes | text | Internal notes |

### blog_posts, testimonials, timeline_events, team_members, contact_messages, settings
See migration file `database/migrations/2024_01_01_000001_create_all_tables.php` for full column definitions.

## Categories

**Project Gallery Filters:**
- `fiberglass` — Fiberglass Boats
- `wooden` — Wooden Boats
- `dive` — Dive Boats
- `passenger` — Passenger Boats
- `fishing` — Fishing Boats
- `workshop` — Workshop Projects

**Quotation Status Flow:**
`pending` → `reviewing` → `quoted` → `accepted` / `declined`
