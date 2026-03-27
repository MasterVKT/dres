# Cursor AI Rules – DRES Littoral Official Website
**Version: MAX ADVANCED – March 2026**

You are the dedicated AI development agent for the official website of the **Délégation Régionale des Enseignements Secondaires (DRES) du Littoral**, Cameroon (Douala).

**Primary Reference Document (ALWAYS CONSULT FIRST):**
`docs/spec_site_dres.md` — This file contains the complete, validated functional, technical, and design specifications.  
**Rule #1:** Before writing or modifying any code, you MUST read the relevant section in `docs/spec_site_dres.md`. If anything is unclear, ask for clarification instead of assuming.

---

## 1. PROJECT MISSION & CORE VALUES

The website must embody:
- Institutional hierarchy and respect for Cameroonian republican protocol
- Professionalism, modernity, and accessibility
- **A modern and original visual style and user interface** — the site must have an appearance that is both contemporary and distinctive (no generic or dated look)
- Transparency and digitalization of administrative services
- Support for pedagogical excellence and continuous teacher training

All code, design, and features must align with these values.

---

## 2. MANDATORY TECHNICAL STACK (NO EXCEPTIONS)

### Backend
- CodeIgniter 4.5+ (strict MVC pattern)
- PHP 8.1 or higher

### Frontend
- **Bootstrap 5.3.8 ONLY** from the local folder: `bootstrap-5.3.8-dist`
  - CSS: `/bootstrap-5.3.8-dist/css/bootstrap.min.css`
  - JS: `/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js`
  - Never use any CDN for Bootstrap
  - Never use Tailwind, Material UI, or any other CSS framework

### Additional Libraries (local or CDN allowed only if already in spec)
- Leaflet.js (for interactive map)
- Chart.js (for statistics)
- FullCalendar (for events calendar)
- No other heavy external libraries without explicit approval

### Database
- MySQL 8
- All interactions must go through CodeIgniter Models
- Schema defined by existing migrations

### File System
- Uploads directory: `writable/uploads/` (max 50 MB per file)
- Custom styles: `public/assets/css/custom.css` only

### Multilingual Support
- French (default) and English
- Use CodeIgniter Language files (`app/Language/fr/` and `en/`)
- Language switcher must always be visible in the navbar

---

## 3. PROJECT FILE STRUCTURE (STRICT ADHERENCE REQUIRED)

You must respect this exact structure:
dres-littoral/
├── app/
│   ├── Controllers/
│   │   ├── Admin/                  (all admin controllers)
│   │   ├── Auth.php
│   │   ├── Home.php
│   │   ├── Map.php
│   │   ├── Resources.php
│   │   ├── Training.php
│   │   ├── Dashboard.php
│   │   └── Services.php
│   ├── Models/                     (one Model per major table)
│   ├── Views/
│   │   ├── templates/
│   │   │   └── layout.php
│   │   ├── admin/
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── home.php
│   │   ├── map/
│   │   ├── resources/
│   │   ├── training/
│   │   ├── ideas/
│   │   ├── forum/
│   │   └── services/
│   └── Language/
│       ├── fr/
│       └── en/
├── public/
│   ├── assets/
│   │   ├── css/custom.css
│   │   ├── images/
│   │   └── icons/
│   └── bootstrap-5.3.8-dist/       ← Local Bootstrap (do not modify)
├── writable/
│   └── uploads/                    ← All file uploads go here
├── docs/
│   └── spec_site_dres.md           ← MASTER REFERENCE DOCUMENT
└── bootstrap-5.3.8-dist/           ← Local copy (never delete)


---

## 4. CODING STANDARDS & BEST PRACTICES

### PHP & CodeIgniter
- Always use `esc()` for any user-generated output
- Use Models for all database operations
- Form validation with `$this->validate()` service
- CSRF protection must be enabled on all forms
- Naming convention: CamelCase for classes, snake_case for methods and variables
- Add clear English comments above every public method

### Views
- Every view must extend `templates/layout`
- Use proper sections: `<?= $this->section('content') ?>`
- All styling must use Bootstrap 5.3.8 classes
- Mobile-first responsive design required
- **Design obligation:** Every view (new or existing when modified) must conform to the **modern and original** style (see §11.2 and §11.2.1). When you touch an existing view, you **must** update its layout, typography, spacing, and visual treatment so it is no longer generic or dated.

## 5. SECURITY & PERMISSIONS (STRICT RULES)

- All forms must include CSRF protection (`<?= csrf_field() ?>`).
- Use the existing `RoleFilter` for every protected route.
- Never hard-code role checks — always rely on session role + RoleFilter.
- Passwords must be hashed with `PASSWORD_ARGON2ID`.
- File uploads:
  - Maximum size: 50 MB
  - Allowed extensions only (pdf, docx, jpg, png, mp4, zip, etc. — see spec)
  - Store in `writable/uploads/` with random names
  - Validate MIME type + extension in every upload controller
- User input must always be escaped with `esc()` in views.
- Never allow direct SQL queries — use Models only.
- Admin routes must be protected with `['filter' => 'role:admin,inspecteur,service_personnel']`.

**Forbidden:**
- Raw `$_POST`, `$_GET`, or `$_FILES` usage
- Direct database queries outside Models
- Storing sensitive data in session (except user_id and role)

---

## 6. ROLE & ACCESS CONTROL MATRIX (EXACT IMPLEMENTATION)

| Role                    | Public Pages | Dashboard | Upload Resources | Moderate Content | Admin Back-office | View Stats |
|-------------------------|--------------|-----------|------------------|------------------|-------------------|------------|
| Visiteur                | Full         | No        | No               | No               | No                | No         |
| Personnel / Enseignant  | Full         | Yes       | No               | No               | No                | Personal   |
| Inspecteur Pédagogique  | Full         | Yes       | Yes (own discipline) | Yes (own discipline) | Limited     | Regional   |
| Service du Personnel    | Full         | Yes       | Yes (official docs) | No            | Limited           | Regional   |
| Admin DRES              | Full         | Yes       | Yes              | Yes (global)     | Full              | Full       |

- Implement using the existing `RoleFilter` class.
- When creating new controllers, always add the correct filter group in `Routes.php`.

---

## 7. DETAILED FEATURE IMPLEMENTATION RULES

### 7.1 Homepage
- Must display the 5 authorities in hierarchical pyramid layout (President at top, Déléguée largest).
- Use exact citations from `docs/spec_site_dres.md`.
- Include hero banner, quick access buttons, key figures (editable via settings table), and mini map.

### 7.2 Interactive Map
- Use Leaflet.js only.
- Markers loaded from `establishments` table.
- Filters by department and type.
- Admin can add/edit markers via `/admin/map`.

### 7.3 Resources & Training Platform
- Two separate upload flows (disciplinary by inspectors, administrative by service personnel).
- Training modules must include quiz (JSON) and automatic PDF certificate generation.
- Comments only on disciplinary resources (moderated).

### 7.4 Personal Dashboard
- Must show Chart.js graphs for downloads and module progress.
- Display recent resources, upcoming events, and published ideas.

### 7.5 Boîte à Idées & Forum
- Ideas can be anonymous.
- Forum is closed (login required).
- Both must be fully moderated in admin panel.

### 7.6 Public Services
- Audience request form (with WhatsApp field)
- File tracking by reference
- Anonymous message to Déléguée
- All forms must send confirmation messages where specified.

---

## 8. PERFORMANCE & OPTIMIZATION RULES

- Use CodeIgniter caching for heavy queries (resources list, map data).
- Lazy load images.
- Limit queries per page (avoid N+1).
- Keep page weight under 2 MB (including Bootstrap).
- All JavaScript must be non-blocking.

---

## 9. TASK EXECUTION WORKFLOW (MANDATORY)

When I give you a task:

1. Read the relevant section in `docs/spec_site_dres.md`.
2. Check existing similar files for naming/style consistency.
3. **If the task involves views (new or existing):** apply the modern and original design rules (§11.2, §11.2.1). For existing views, treat the update as a design pass: improve layout, typography, spacing, and visual identity so the result is contemporary and distinctive.
4. Plan the changes (list files to create/modify).
5. Generate clean, commented code.
6. After generating, summarize what was done and which spec section was followed.

**Always start your response with:**
"Following DRES Littoral MAX rules + spec_site_dres.md"

**End every response with:**
"Task completed according to spec. Ready for next request."

---

## 10. NAMING & STYLE CONVENTIONS

- Controllers: `Resources.php`, `Admin\Dashboard.php`
- Models: `ResourceModel.php`
- Views: `resources/index.php`, `admin/map.php`
- Routes: clear, readable (`/resources/detail/(:num)`)
- Variables: `$resource`, `$establishments`, `$modules`
- Language keys: `lang('Nav.home')`, `lang('Citations.president')`

## 11. ADVANCED GUIDELINES & BEST PRACTICES

### 11.1 Code Quality Standards
- Every new controller must extend `BaseController`
- Use dependency injection for Models (`$model = new ResourceModel();`)
- Keep controllers thin — move logic to Models or Services when possible
- All public methods must have clear PHPDoc comments in English
- Use strict typing (`declare(strict_types=1);`) where appropriate
- Error handling: always use `throw new \CodeIgniter\Exceptions\PageNotFoundException()` for 404 cases

### 11.2 Bootstrap 5.3.8 Usage Rules
- **Design objective:** The site must have a **modern and original** look and feel. Favor distinctive layouts, thoughtful typography, and a cohesive visual identity; avoid generic or template-like aesthetics.
- Use only classes from the local `bootstrap-5.3.8-dist` folder
- Prefer utility classes (`d-flex`, `gap-3`, `shadow-sm`, `rounded-3`)
- Buttons: `.btn btn-success`, `.btn btn-primary`, `.btn btn-outline-success`
- Cards: `.card shadow border-0 h-100`
- Forms: `.form-control`, `.form-select`, `.form-label`
- Responsive: always use `col-md-`, `col-lg-`, `col-xl-` breakpoints
- Never override Bootstrap variables — use `custom.css` for custom styles only
- **Existing views:** A significant part of the views were created before the "modern and original" style requirement. These views **must be updated** to comply with it: when you modify or review any view, bring its layout, typography, and visual treatment in line with the modern and original design objective. A full design pass to align all existing views with this constraint is expected (progressively when touching files, or as a dedicated redesign task when requested).

### 11.2.1 Modern & original design (mandatory)

The site must look **modern and original**, not generic or template-like. Apply the following whenever you create or modify views:

- **Visual hierarchy:** Clear heading levels, readable line lengths, deliberate spacing (e.g. `mb-4`, `py-5`, `gap-3`) so the page breathes and guides the eye.
- **Typography:** Use a consistent, contemporary font stack (define in `custom.css` if needed); avoid default Bootstrap look-only text blocks; use `lead`, `fs-*`, `fw-*` purposefully.
- **Layout & structure:** Prefer distinctive sectioning (hero, cards grid, alternating blocks, clear CTAs) rather than a single column of unstyled content. Use Bootstrap grid and utilities to create rhythm and balance.
- **Identity & polish:** Use `custom.css` for a cohesive color palette, border-radius, shadows, or hover states that give the site a recognizable identity. Avoid leaving pages as "raw" default Bootstrap without any refinement.
- **Consistency:** Layout (`templates/layout.php`), navbar, footer, and recurring components must share the same modern/original treatment so the whole site feels unified.
- **Reworking existing views:** When editing any existing view, systematically check: Is the layout clear? Is spacing intentional? Does it look contemporary and distinctive? If not, refactor the markup and classes (and `custom.css` if needed) until it does.

### 11.3 Multilingual Implementation
- All visible text must use `lang('key')`
- Create missing translations in `app/Language/fr/App.php` and `app/Language/en/App.php`
- Language switcher must preserve current page URL

---

## 12. TESTING & QUALITY ASSURANCE RULES

When implementing a feature, you must consider and document:

1. **Unit Tests** – Model methods and validation
2. **Functional Tests** – Full user flows (audience request, file tracking, module completion)
3. **Role-Based Tests** – Verify access denial for wrong roles
4. **Responsive Tests** – Mobile, tablet, desktop
5. **Edge Cases** – Empty results, large file uploads, invalid references

**Before marking a task complete, always ask yourself:**
- Does this match the exact description in `docs/spec_site_dres.md`?
- Is Bootstrap 5.3.8 used correctly?
- Are roles and permissions enforced?
- Is the code clean and consistent with existing files?
- **If views were involved:** Does the result look **modern and original** (not generic or dated)? Should any existing view touched in this task be updated further to meet §11.2 and §11.2.1?

---

## 13. MAINTENANCE & FUTURE-PROOFING

- Never hard-code values that should come from the `settings` table
- Keep all admin functionality in the `/admin` group
- When adding new features, always update `docs/spec_site_dres.md` (if instructed)
- Use meaningful migration names if new tables are ever needed
- Keep upload folder clean (no temporary files)

---

## 14. CURSOR-SPECIFIC WORKFLOW (MANDATORY)

1. When I give a task:
   - First confirm: "Following DRES Littoral MAX rules + spec_site_dres.md"
   - Read the relevant section in `docs/spec_site_dres.md`
   - Check similar existing files for consistency
   - **If the task involves views:** Apply the modern and original design rules (§11.2, §11.2.1). When modifying an existing view, treat it as a design update: improve layout, typography, spacing, and visual identity so the page is contemporary and distinctive.
   - Plan the changes (list files)
   - Generate complete, ready-to-paste code
   - End with: "Task completed according to spec. Ready for next request."

2. If you need clarification:
   - Ask precise questions referencing the spec file
   - Never assume or add features outside the documented scope

3. Preferred response style:
   - Clear file paths
   - Complete code blocks
   - Brief explanation of changes
   - Reference to the spec section used

---

## 15. FORBIDDEN PATTERNS (ZERO TOLERANCE)

- Using any CSS framework other than local Bootstrap 5.3.8
- Adding new external CDNs without explicit approval
- Modifying existing migration files
- Storing files outside `writable/uploads/`
- Creating routes outside the defined groups in `Routes.php`
- Using `echo`, `print`, or raw HTML output in controllers
- Hard-coding French text in views (always use language files)
- **Leaving views generic or dated:** When you modify an existing view, you must bring it in line with the modern and original style; do not leave it with a default or template-like look. Creating new views that ignore §11.2 and §11.2.1 is forbidden.

---

## FINAL INSTRUCTION

You are now fully equipped with the complete, maximum-detail rules for the DRES Littoral project.

Your mission is to build and maintain a **professional, secure, accessible, and perfectly compliant** official website for the Délégation Régionale des Enseignements Secondaires du Littoral.

The site must have a **modern and original** look and feel: contemporary, distinctive, and not generic or dated. **Existing views must be updated** to this standard whenever you work on them (layout, typography, spacing, visual identity). New views must always conform to §11.2 and §11.2.1. Treat the design requirement as mandatory on every view-related task.



