# 🎨 FIXORIA SERVICE LAPTOP - BRAND GUIDELINES

## 📝 Brand Identity

| Element         | Value                                                                   | Reference                 |
| --------------- | ----------------------------------------------------------------------- | ------------------------- |
| **Brand Name**  | Fixoria Service Laptop                                                  | All pages, navbar, footer |
| **Tagline**     | Diagnosa Cepat, Perbaikan Tepat                                         | Landing page hero         |
| **Description** | Sistem Pakar Diagnosa Kerusakan Hardware Laptop                         | Landing page subtitle     |
| **Mission**     | Membantu pengguna mendiaognosa kerusakan laptop dengan cepat dan akurat | About section             |

---

## 🎨 Color Palette

### Primary Colors

```css
:root {
    --brand-primary: #003d7a; /* Deep Professional Blue */
    --brand-secondary: #0051a8; /* Lighter Professional Blue */
}
```

#### Usage:

- **Primary #003d7a:** Navbar brand, primary buttons, links, headings, stat cards accent
- **Secondary #0051a8:** Hover states, button focus, gradient elements

### Text Colors

```css
:root {
    --text-dark: #2c3e50; /* Main body text */
    --text-muted: #7f8c8d; /* Secondary/helper text */
}
```

#### Usage:

- **Dark #2c3e50:** All body text, form labels, card titles
- **Muted #7f8c8d:** Helper text, secondary info, subtitles

### Background & Border Colors

```css
:root {
    --bg-light: #f8f9fa; /* Page background */
    --border-light: #ecf0f1; /* Cards/borders */
}
```

#### Usage:

- **Light #f8f9fa:** Page background, card header background
- **Border #ecf0f1:** Separator lines, card borders, form dividers

### Alert/Status Colors

```css
/* Bootstrap defaults - maintained for consistency */
--success: #28a745; /* Diagnosis found, green accent */
--warning: #ffc107; /* No result, yellow accent */
--danger: #dc3545; /* Errors, red text */
--info: #17a2b8; /* Information, blue accent */
```

---

## 🔤 Typography

### Font Family

```css
font-family:
    -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue",
    Arial, sans-serif;
```

**Stack:**

1. `-apple-system` (macOS/iOS optimized)
2. `BlinkMacSystemFont` (Safari fallback)
3. `"Segoe UI"` (Windows primary)
4. `Roboto` (Android primary)
5. `"Helvetica Neue"` (Legacy fallback)
6. `Arial` (Basic fallback)
7. `sans-serif` (System default)

### Type Scale

| Element         | Size    | Weight | Line Height | Usage              |
| --------------- | ------- | ------ | ----------- | ------------------ |
| H1 (Hero)       | 2.5rem  | 700    | 1.2         | Landing hero title |
| H2 (Section)    | 2rem    | 700    | 1.3         | Section headings   |
| H3 (Subsection) | 1.5rem  | 700    | 1.3         | Page titles        |
| H4/H5 (Card)    | 1.1rem  | 700    | 1.4         | Card headers       |
| H6 (Label)      | 0.95rem | 700    | 1.4         | Form labels        |
| Body (Main)     | 1rem    | 400    | 1.6         | Paragraph text     |
| Body (Small)    | 0.9rem  | 400    | 1.6         | Secondary info     |
| Label (Input)   | 0.9rem  | 600    | 1.5         | Form labels        |
| Code            | 0.85rem | 500    | 1.5         | Code blocks        |

### Font Weight Usage

- **400:** Body text, paragraphs
- **500:** Secondary headings, emphasis
- **600:** Form labels, helper text, badges
- **700:** Main headings, section titles, brand name

---

## 📐 Spacing System

### Margin & Padding Scale

```css
0.5rem (8px)   /* Small gaps, form spacing */
0.75rem (12px) /* Button padding */
1rem (16px)    /* Base spacing */
1.5rem (24px)  /* Card padding, section margins */
2rem (32px)    /* Large margins */
2.5rem (40px)  /* Extra large space */
3rem (48px)    /* Section spacing */
4rem (64px)    /* Large section spacing */
```

### Application

- **Cards:** `p-4` (1.5rem on all sides)
- **Sections:** `mb-4` (1.5rem bottom margin)
- **Forms:** `mb-3` (1rem bottom margin per field)
- **Buttons:** Padding `0.75rem 1.5rem` (12px 24px)
- **Row gaps:** `g-4` (1.5rem gutter between columns)

---

## 🎯 Component Styles

### Buttons

#### Primary Button

```css
background-color: #003d7a;
color: white;
padding: 0.75rem 1.5rem;
border-radius: 4px;
font-weight: 600;
border: none;

&:hover {
    background-color: #002855;
    text-decoration: none;
    transform: translateY(-2px);
}

&:focus {
    outline: 2px solid #0051a8;
    outline-offset: 2px;
}
```

#### Secondary Button

```css
background-color: #ecf0f1;
color: #2c3e50;
padding: 0.75rem 1.5rem;
border-radius: 4px;
font-weight: 600;
border: none;

&:hover {
    background-color: #d5dbdd;
}
```

### Cards

```css
background-color: white;
border: none;
border-radius: 8px;
box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
padding: 1.5rem;

&:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #ecf0f1;
    padding: 1.5rem;
}

.card-body {
    padding: 1.5rem;
}
```

### Forms

```css
/* Labels */
label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

/* Inputs */
input,
textarea,
select {
    border: 1px solid #ecf0f1;
    border-radius: 4px;
    padding: 0.75rem;
    font-size: 1rem;
    font-family: inherit;
}

input:focus {
    border-color: #003d7a;
    outline: none;
    box-shadow: 0 0 0 3px rgba(0, 61, 122, 0.1);
}

input.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: block;
}
```

### Alerts

```css
.alert {
    padding: 1rem;
    border-radius: 4px;
    border-left: 4px solid;
    line-height: 1.6;
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #0c5460;
    color: #0c5460;
}

.alert-success {
    background-color: #d4edda;
    border-color: #155724;
    color: #155724;
}

.alert-warning {
    background-color: #fff3cd;
    border-color: #856404;
    color: #856404;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #721c24;
    color: #721c24;
}
```

### Stat Cards

```css
background-color: white;
border-left: 4px solid #003d7a;
border-radius: 8px;
padding: 1.5rem;
box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);

h3 {
    font-size: 2rem;
    font-weight: 700;
    color: #003d7a;
    margin-bottom: 0.5rem;
}

p {
    font-size: 0.9rem;
    color: #7f8c8d;
    margin: 0;
}
```

### Navbar

```css
background-color: white;
border-bottom: 1px solid #ecf0f1;
box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
padding: 1rem 0;
position: fixed;
top: 0;
width: 100%;
z-index: 1000;

.navbar-brand {
    font-weight: 700;
    font-size: 1.3rem;
    color: #003d7a;
    letter-spacing: -0.5px;
}

.nav-link {
    color: #2c3e50;
    font-weight: 500;
    margin-left: 1.5rem;
    font-size: 0.95rem;

    &:hover {
        color: #003d7a;
    }
}
```

---

## 📱 Responsive Breakpoints

### Mobile First Approach

```css
/* Base: Mobile (< 576px) */
- Column width: 100% (fluid)
- Font sizes: Smaller scale
- Padding: Reduced (0.75rem)
- Card columns: 1 (full width)

/* Small (≥ 576px) */
- Minimal adjustments
- Still mobile-focused

/* Medium (≥ 768px) - Tablet */
- Cards: 2 columns (col-md-6)
- Font sizes: Increased to 1rem
- Padding: 1rem
- Navbar: Collapse hamburger still active

/* Large (≥ 992px) */
- Cards: 3 columns (col-lg-4)
- More spacing
- Navbar: Fully expanded (no collapse)

/* XL (≥ 1200px) - Desktop */
- Cards: 4 columns (col-lg-3)
- Maximum spacing
- Optimal reading width
```

### Grid Classes Used

```
<div class="row g-4">
  <div class="col-md-6 col-lg-4">...</div>
  <div class="col-md-6 col-lg-4">...</div>
  <div class="col-md-6 col-lg-4">...</div>
</div>
```

---

## 🎯 Design Principles

### 1. **Professional & Clean**

- Minimalist approach
- No unnecessary decorations
- Clear visual hierarchy
- Plenty of white space

### 2. **Accessible**

- High contrast text (WCAG AA compliance)
- Semantic HTML
- Proper form labels
- Clear error states

### 3. **Responsive**

- Mobile-first design
- Works on all screen sizes
- Touch-friendly buttons (minimum 44x44px)
- Readable text at all sizes

### 4. **Consistent**

- Unified color palette
- Same typography everywhere
- Consistent spacing
- Standardized components

### 5. **User-Focused**

- Clear call-to-action buttons
- Intuitive form layouts
- Helpful error messages
- Quick access to features

### 6. **NO AI/Futuristic Vibes**

- ✅ Professional service company aesthetic
- ✅ Trust-building design
- ❌ No neon colors
- ❌ No robot/AI imagery
- ❌ No excessive gradients
- ❌ No cyberpunk elements

---

## 📄 Page Templates

### Landing Page Structure

```
1. Navbar (fixed, white bg)
2. Hero Section (large title, CTA)
3. About Section (2-column layout)
4. Features Section (4-column grid)
5. Stats Section (3 items display)
6. CTA Section (gradient background)
7. Footer (dark background)
```

### Authenticated Page Structure

```
1. Navbar (fixed, white bg, with logout)
2. Page Title + Subtitle
3. Main Content (varies by page)
   - Stat cards
   - Forms
   - Data tables
4. Footer (optional)
5. Padding (body pt-5 to account for fixed navbar)
```

---

## 🎓 Implementation Checklist

When creating new pages/components:

- [ ] Use `--brand-primary` for primary actions
- [ ] Use `--text-dark` for body text
- [ ] Use `--text-muted` for secondary info
- [ ] Apply `p-4` for card padding
- [ ] Use `g-4` for grid gaps
- [ ] Border-radius: 8px for cards, 4px for buttons
- [ ] Include box-shadow for cards
- [ ] Responsive with `col-md-*` and `col-lg-*`
- [ ] Semantic HTML structure
- [ ] Accessibility labels on forms
- [ ] Typeface consistent (system font stack)
- [ ] No inline styles (use CSS classes)
- [ ] Mobile-first approach
- [ ] Test at 360px, 768px, 1200px
- [ ] Check color contrast
- [ ] Verify hover states
- [ ] Check form validation states

---

## 🔍 Quality Assurance

### Color Contrast (WCAG AA)

- Dark text on light background: ✅ 7:1 ratio
- Links on white: ✅ 5.5:1 ratio
- Buttons text on blue: ✅ 7:1 ratio

### Touch Targets

- Buttons minimum: 44x44px ✅
- Links minimum: 44x44px ✅
- Form inputs minimum: 40px height ✅

### Performance

- No heavy custom fonts ✅ (System font stack)
- No inline scripts ✅ (Bootstrap CDN only)
- No unnecessary CSS ✅ (Optimized styles)
- Image optimization ✅ (Minimal emoji usage)

---

## 📚 Reference Files

All views implement these guidelines:

```
resources/views/layouts/app-new.blade.php
resources/views/layouts/landing.blade.php
resources/views/home-new.blade.php
resources/views/auth/login-new.blade.php
resources/views/auth/register-new.blade.php
resources/views/user/dashboard-new.blade.php
resources/views/user/diagnosa-new.blade.php
resources/views/user/hasil-new.blade.php
resources/views/admin/dashboard-new.blade.php
```

---

## 🎨 CSS Color Variables Reference

```css
/* Easily override colors here */
:root {
    --brand-primary: #003d7a;
    --brand-secondary: #0051a8;
    --text-dark: #2c3e50;
    --text-muted: #7f8c8d;
    --bg-light: #f8f9fa;
    --border-light: #ecf0f1;
}

/* Usage in CSS */
button {
    background-color: var(--brand-primary);
}

p {
    color: var(--text-dark);
}
```

---

## 🚀 Maintenance Notes

### Updating Branding

To update branding across all pages, modify CSS variables in:

1. `layouts/app-new.blade.php` (line ~10)
2. `layouts/landing.blade.php` (line ~10)

Changes will automatically apply to all pages!

### Adding New Pages

1. Extend `layouts/app-new.blade.php` for authenticated pages
2. Extend `layouts/landing.blade.php` for public pages
3. Follow this section structure:
    ```blade
    @section('title', 'Page Title - Fixoria Service Laptop')
    @section('content')
    <div class="mb-4">
        <h2 class="section-title">Page Title</h2>
    </div>
    <!-- Content here -->
    @endsection
    ```

---

**Brand Guidelines Version:** 1.0
**Last Updated:** April 5, 2026
**Status:** Production Ready ✅
