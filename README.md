# Aleeverse — Personal Developer Portfolio

A modern, responsive personal portfolio web application built with **Laravel**, **Tailwind CSS**, and **Vanilla JavaScript**. Designed around a tactile **Warm Stone Neumorphism** aesthetic, the site showcases full-stack engineering projects, technical capabilities, and interactive UI physics without relying on heavy frontend frameworks.

**Live Demo:** [aleeverse.ct.ws](https://aleeverse.ct.ws)

---

## Key Features

- **Custom Warm Stone Neumorphism UI:** Crafted with custom elevation utilities (`.neu-card`, `.neu-pill`, `.neu-btn`, `.neu-inset`) using warm neutral surfaces and directional shadows for subtle physical depth.
- **Interactive Physics ID Card:** A draggable "Developer Pass" badge powered by custom Vanilla JavaScript momentum, spring, and wind-wobble physics, dynamically tethered via an SVG lanyard. Automatically adapts on mobile viewports to a physical mounting hook so it never obstructs hero typography.
- **Seamless Tech Stack Marquee:** Infinite hardware-accelerated CSS scrolling ticker highlighting core frontend, backend, database, and DevOps technologies.
- **Structured Portfolio & Education Layouts:** Clean 2x2 Bento grids and editorial timeline layouts built for fast readability across desktop and mobile devices.
- **Database-Free Architecture:** Lightweight Laravel Blade routing optimized for fast static/shared hosting deployment.

---

## Color System (60-30-10 Rule)

| Role | Token | Hex | Usage |
| :--- | :--- | :--- | :--- |
| **Primary Surface (60%)** | `surface` | `#EBE9E4` | Base background, cards, pills, and tactile buttons |
| **Highlight / Canvas** | `canvas` | `#FAF9F7` | Top-left neumorphic light source and primary button text |
| **Secondary / Text (30%)** | `text-main` | `#1D4A35` | Headings, primary typography, and lanyard strap |
| **Accent (10%)** | `accent` | `#F2462E` | Primary CTAs, active navigation states, and key highlights |

---

## Tech Stack

- **Backend & Templating:** PHP, Laravel (Blade Engine)
- **Styling:** Tailwind CSS v3, Custom CSS Utilities, Google Fonts (`Poppins`)
- **Interactivity:** Vanilla JavaScript (ES6+ Pointer Events & `requestAnimationFrame` Physics)
- **Icons:** Font Awesome
- **Build Tool:** Vite

---

## Project Structure

```text
aleeverse/
├── app/                  # Laravel core application files
├── public/
│   └── assets/images/    # Profile and project visual assets
├── resources/
│   ├── css/
│   │   └── app.css       # Tailwind directives & custom Neumorphism components
│   ├── js/
│   │   └── app.js        # Vite JS entry point
│   └── views/
│       ├── welcome.blade.php   # Main landing page & interactive ID card physics
│       └── projects.blade.php  # Extended projects showcase
├── routes/
│   └── web.php           # Application routes
├── tailwind.config.js    # Custom color tokens, typography, and keyframe animations
└── vite.config.js        # Asset bundling configuration
```

---

## Local Development Setup

1. **Clone the repository**
   ```bash
   git clone [https://github.com/alipsaefulloh/aleeverse.git](https://github.com/alipsaefulloh/aleeverse.git)
   cd aleeverse
   ```

2. **Install PHP and Node dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run the development server**
   Start Vite for hot-reloading assets and serve the Laravel application (or access via Laragon):
   ```bash
   npm run dev
   php artisan serve
   ```

---

## Production Build & Deployment

To compile and minify CSS/JS assets for production hosting (such as InfinityFree):

```bash
npm run build
```

Upload the compiled `public/build` directory along with the application files (`app/`, `bootstrap/`, `config/`, `public/`, `resources/`, `routes/`, `vendor/`, and `.env`) to your server's `htdocs` directory.

---

## Contact

- **GitHub:** [@alipsaefulloh](https://github.com/alipsaefulloh)
- **LinkedIn:** [Alip Saefulloh](https://linkedin.com/in/alipsaefulloh)
- **Instagram:** [@aleef.sa](https://instagram.com/aleef.sa)

---

## License

This project is open-source and available under the [MIT License](LICENSE).