# DRES Littoral - Image Assets Reference

This file lists the expected image filenames, exact locations, and where each one is used in the app.

## Required image folder

- `public/assets/images/`

## Current image mapping

1. `public/assets/images/armoiries_cameroun.png`
- Used in: `app/Views/templates/layout.php` (navbar logo)
- Status: downloaded

2. `public/assets/images/hero_littoral.png`
- Used in: `public/assets/css/custom.css` (`.home-hero` background)
- Status: downloaded

3. `public/assets/images/paul_biya.jpg`
- Used in: `app/Controllers/Home.php` (`AUTHORITIES[0].photo`)
- Status: downloaded

4. `public/assets/images/dion_ngute.jpg`
- Used in: `app/Controllers/Home.php` (`AUTHORITIES[1].photo`)
- Status: downloaded

5. `public/assets/images/nalova_lyonga.jpg`
- Used in: `app/Controllers/Home.php` (`AUTHORITIES[2].photo`)
- Status: placeholder (replace with official portrait if available)

6. `public/assets/images/sg_nkot.jpg`
- Used in: `app/Controllers/Home.php` (`AUTHORITIES[3].photo`)
- Status: placeholder (replace with official portrait if available)

7. `public/assets/images/deleguee_thamar_eboa.jpg`
- Used in:
  - `app/Controllers/Home.php` (`AUTHORITIES[4].photo`)
  - `app/Views/home.php` (welcome portrait panel)
- Status: placeholder (replace with official portrait if available)

8. `public/assets/images/placeholder_officiel.jpg`
- Used in: `app/Views/home.php` as runtime fallback (`onerror`) for authority and welcome photos
- Status: generated fallback

## Replacement rule

To replace a placeholder, keep the exact same filename and path in `public/assets/images/`.
No code change is needed if filename/path stay unchanged.
