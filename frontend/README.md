# Final Project Part I — HKCT CT Single Sign-On Portal (static HTML)

Front-end only rebuild of the **HKCT CT Single Sign-On Portal** and its **Blackboard Learn**
pages, following the Part I assignment requirements (8 required pages, Bootstrap,
responsive layout, local images, commented code).

This folder is a complete, self-contained static website: open `index.html` in a
browser, or serve it with XAMPP at
`http://localhost/project/frontend/index.html`.

---

## 1. Required pages (8) and where they are

| Required page | File | What it reproduces |
|---|---|---|
| Home Page | `index.html` | The SSO portal: Microsoft 365 top bar, HKCT header, hero illustration and the "My Apps" grid. The FAQ and Contact sections are also integrated at the bottom, as on the reference site. |
| Login Page | `login.html` | Two-step Microsoft sign-in: campus photo on the left, email step then password step on the right. |
| Register Page | `register.html` | HKCT student account form (name, student ID, school email, password + confirmation) with the live password rule checklist. |
| Forget Password Page | `forgot.html` | Three-step reset flow: request a code, verify the six-digit code, set a new password. |
| Item Page | `activities.html` | Blackboard "活動排程": the full list of assessments with course code, status, due date and filter. |
| Item Detail Page | `homework.html` | Blackboard assessment view: due date, group, group members, maximum score and remaining attempts. |
| FAQ Page | `faq.html` | Full FAQ page (Bootstrap accordion) plus a link to the contact page. |
| Contact Page | `contact.html` | Contact form, IT Services Centre details and a pre-contact checklist. |

Two extra pages complete the reference flow requested in the brief
(SSO → Blackboard activities → Blackboard courses → Blackboard content → assignment):

| Extra page | File | Purpose |
|---|---|---|
| Course list | `courses.html` | Blackboard course cards grouped by term with the "待辦事宜" due rail. |
| Course content | `content.html` | Course banner, tab bar, module list, folder item and the two assignment links. |

All ten pages are reachable from one another through the footer, the waffle
page launcher (top-left of the SSO pages), the Blackboard rail and the in-page links.

---

## 2. Folder structure

```
frontend/
├── index.html            # Home page (SSO portal + embedded FAQ / Contact)
├── login.html            # Login page
├── register.html         # Register page
├── forgot.html           # Forget password page
├── activities.html       # Item page (activity listing)
├── homework.html         # Item detail page (assignment view)
├── faq.html              # FAQ page
├── contact.html          # Contact page
├── courses.html          # Extra: Blackboard course list
├── content.html          # Extra: Blackboard course content
├── css/
│   ├── style.css         # Design tokens, typography, SSO + auth pages, footer
│   └── blackboard.css    # Blackboard shell, activities, courses, content, detail
├── js/
│   ├── main.js           # SSO search filter, contact validation, demo toast
│   ├── auth.js           # Multi-step sign-in, register and reset behaviour
│   └── blackboard.js     # Rail toggle, activity filter, course search, folders
├── img/                  # All images (logos, app icons, banners, campus photo)
└── README.md
```

Images are stored in `img/` and referenced with relative paths only — there are no
external image links anywhere in the project.

---

## 3. Framework choice

* **Bootstrap 5.3.3** is loaded from the official CDN (`css` + `js bundle`) on every
  page and provides the responsive grid (`row` / `col-*`), the utilities, and the
  interactive components used by the site: offcanvas page launcher, accordion,
  dropdown, modal and toast.
* A small **theme layer** (`css/style.css`, `css/blackboard.css`) sits on top of
  Bootstrap and only defines the colours, spacing and typography needed to match
  the reference website. It is not a separate framework and does not replace
  Bootstrap's layout system.
* No other third-party CSS or JavaScript library is used.

**Colour palette (Colorhunt):** the site uses a single four-colour palette derived
from the reference screens —
`#1B4965` (deep navy), `#0078D4` (Microsoft blue), `#F3F2F1` (light grey canvas)
and `#B40000` (Blackboard overdue red), with `#005A9E` as the darker blue for
hover states and the sign-in buttons.

---

## 4. Responsive behaviour

The layout is checked at the three widths required by the brief:

| Breakpoint | Behaviour |
|---|---|
| Desktop (≥ 1200px) | Two-column SSO portal, four-column course grid, fixed Blackboard rail, 500px sign-in panel next to the campus photo. |
| Tablet (~768px) | Single-column portal, two-column course grid, off-canvas Blackboard rail, photo hidden and panel centred on the account pages. |
| Mobile (~375px) | Single-column app list and course cards, stacked toolbar, compact footer, no horizontal scrolling on any page. |

---

## 5. Notes

* Part I is a **front-end only** assignment: the forms validate in the browser
  and then show a demo message; no data is sent to a server. The sign-in page
  moves to step 2 and then to the portal, and `forgot.html` shows a fixed demo
  verification code (`482913`).
* Every HTML, CSS and JS file starts with the group header required by the brief
  (group, members, student ID, date, assignment) and uses English comments that
  explain the structure and intent of each block.
* The demo account shown on the sign-in page is
  `yuwinghim@student.hkct.edu.hk` / `Hkct@2026`.
* Before submission, add the completed `group_contribution_form.pdf` to this
  folder — the brief makes it mandatory for the whole group.
