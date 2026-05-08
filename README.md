# Haven of Hope Foundation Uganda — Website

## Project Overview
A full 6-page interactive website for **Haven of Hope Foundation Uganda**, a community-based organisation providing shelter, healthcare, nutrition, education and social development to vulnerable children in Uganda.

- **Tagline:** *Caring Today, Empowering Tomorrow*
- **Founded:** 22nd March 2022
- **Founder & Director:** Kamusa Basharu
- **Deputy Director:** Kamusa Usama
- **Currently serving:** 200+ children (started with 34)
- **10-year goal:** 1,000+ children by 2032

---

## ✅ Completed Features

### Pages
| File | Description |
|---|---|
| `index.html` | Home page — hero, animated counters, 5 programs grid, leadership cards (Director + Deputy), testimonials preview, news, volunteer section |
| `about.html` | About page — logo upload space, Vision & Mission, Director's speech (foundation origin story), Deputy Director's message, Leadership cards, 5 programs summary, Goals & Objectives, Core Values, 10-year timeline, Org chart |
| `programs.html` | Programs page — 5 pillars banner, filterable 6-card grid (Shelter, Healthcare, Nutrition, Education, Social Development, Nakivale Outreach), Nakivale feature section, financial allocation bars, **Program Leadership section with Director + Deputy Director contacts**, Monitoring & Evaluation |
| `donate.html` | Donate page — 3-tab form (Make Donation, Register as Donor, Partnership/Sponsorship), auto-generated confirmation + printable receipt |
| `testimonials.html` | Testimonials page — filterable story cards, featured quote, impact numbers, submit-your-story form |
| `contact.html` | Contact page — **labeled Director & Deputy Director contact info**, contact form, map placeholder, social links, FAQ accordion |
| `register-child.html` | Child Registration — 7-step wizard form, auto-generated registration number, printable slip |
| `admin/login.html` | Admin login page (credentials: admin / hoh2024) |
| `admin/dashboard.html` | Admin dashboard — Charts, CRUD tables for children, donors, testimonials, messages, CSV export |

### Director & Deputy Director Contact Details — Present On:
- ✅ Top bar of every page (labeled Director / Dep. Director)
- ✅ About page — full speech sections with circular photo placeholders + contact rows
- ✅ About page — Leadership cards
- ✅ Programs page — Program Leadership section
- ✅ Contact page — Contact info block (labeled by role)
- ✅ All page footers — labeled "Director — Kamusa Basharu" and "Deputy Director — Kamusa Usama"

### Foundation Logo
- ✅ Logo upload placeholder (circular, dashed border) on `index.html` and `about.html`
- Click the circle to upload a PNG/JPG/SVG logo — previews immediately

### Photo Upload Placeholders
- ✅ Director circular photo placeholder on About page (syncs to leadership card)
- ✅ Deputy Director circular photo placeholder on About page (syncs to leadership card)
- Photos upload client-side via FileReader and sync to all instances on the page

### Programs (Correct 5 Programs)
1. 🏠 **Shelter** — Safe housing, child protection, 24-hr supervision
2. 🏥 **Healthcare** — Medical screenings, vaccinations, psychosocial support
3. 🥗 **Nutrition** — Daily meals, food security, nutritional education
4. 📚 **Education** — School fees, scholastic materials, tutoring, vocational skills
5. 🤝 **Social Development Initiatives** — Life skills, family counseling, youth empowerment, community outreach
- Bonus: 🌍 **Annual Nakivale Refugee Camp Charity Event**

### About Page Content
- ✅ Director's speech — heavily focused on foundation background, personal struggle, origin story (started with 34 children, now 200+)
- ✅ Deputy Director's message — Kamusa Usama
- ✅ Our Vision, Mission, Goals, Objectives, Core Values
- ✅ 10-year roadmap timeline (2022 → 2032)
- ✅ Organizational chart

### Data Persistence
- localStorage used for client-side form data (children registrations, donors, messages, testimonials)
- Admin dashboard reads from localStorage for management

---

## 📁 File Structure

```
/
├── index.html              ← Home page
├── about.html              ← About page (speech, vision/mission, leadership)
├── programs.html           ← 5 core programs + Nakivale outreach
├── donate.html             ← Donation + Donor Registration
├── testimonials.html       ← Stories + Submit story form
├── contact.html            ← Contact form + FAQ
├── register-child.html     ← 7-step child registration wizard
├── README.md
│
├── css/
│   └── style.css           ← Global styles (colors, layout, components)
│
├── js/
│   └── main.js             ← Animations, counters, nav, alerts
│
├── admin/
│   ├── login.html          ← Admin login (admin / hoh2024)
│   └── dashboard.html      ← Full CRUD admin dashboard
│
├── includes/               ← (Reserved for PHP includes)
│
└── php/
    ├── config.php          ← Database configuration
    ├── setup_db.php        ← Creates all 6 database tables
    ├── register_child.php  ← Child registration endpoint
    ├── register_donor.php  ← Donor registration endpoint
    ├── contact.php         ← Contact form endpoint
    ├── testimonial.php     ← Testimonial submission endpoint
    └── admin_api.php       ← Full admin CRUD API
```

---

## 🌐 Entry Points

| URL | Description |
|---|---|
| `/index.html` | Main website homepage |
| `/about.html` | Foundation story, leadership, mission/vision |
| `/programs.html` | The 5 core programs + Nakivale outreach |
| `/donate.html` | Donate or register as donor/partner |
| `/testimonials.html` | Stories of hope, submit a story |
| `/contact.html` | Contact form and FAQ |
| `/register-child.html` | Child registration wizard |
| `/admin/login.html` | Admin portal login |
| `/admin/dashboard.html` | Admin management dashboard |

---

## 📞 Key Contacts

| Role | Name | Phone 1 | Phone 2 |
|---|---|---|---|
| Founder & Director | Kamusa Basharu | +256 742-792-518 | +256 752-064-779 |
| Deputy Director | Kamusa Usama | +256 789-149-250 | +256 774-592-855 |
| Email (shared) | — | havenhopefoundation22@gmail.com | — |

---

## 🎨 Design System

| Token | Value |
|---|---|
| Primary Green | `#1a7a1a` |
| Dark Green | `#145214` |
| Primary Red | `#CC0000` |
| Dark Red | `#990000` |
| Font | Segoe UI, Tahoma, Geneva, Verdana |

---

## 🔧 Backend (PHP/MySQL — Ready for Server Deployment)

The PHP backend files in `/php/` are ready for deployment on a LAMP/WAMP/XAMPP server:

1. Configure database in `php/config.php`
2. Run `php/setup_db.php` once to create all 6 tables
3. Forms on the frontend will POST to the PHP endpoints
4. Admin dashboard reads from the database via `php/admin_api.php`

> **Note:** For the static/preview environment, all form data is stored in localStorage. PHP backend activates on a real server with MySQL.

---

## 📝 Next Development Steps

- [ ] Connect PHP/MySQL backend to live server and test all form submissions
- [ ] Upload actual foundation logo (click the logo circle placeholder)
- [ ] Upload Director (Kamusa Basharu) circular photo
- [ ] Upload Deputy Director (Kamusa Usama) circular photo
- [ ] Add real physical address/Google Maps embed in Contact page
- [ ] Add social media profile URLs (Facebook, Instagram, Twitter, WhatsApp)
- [ ] Set up email notifications for new child registrations and donor signups
- [ ] Expand admin dashboard with analytics charts per program

---

*Last updated: April 2024 | Haven of Hope Foundation Uganda — Est. 22nd March 2022*
