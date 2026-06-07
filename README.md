# Interactive FAQ Accordion with Search & Media for Elementor

[![WordPress Version Support](https://img.shields.io/badge/WordPress-5.8%20or%20higher-blue.svg)](https://wordpress.org)
[![PHP Version Support](https://img.shields.io/badge/PHP-7.4%20or%20higher-purple.svg)](https://secure.php.net)
[![Elementor Version Support](https://img.shields.io/badge/Elementor-3.0.0%20or%20higher-rose.svg)](https://elementor.com)

**Interactive FAQ Accordion with Search & Media** is a premium, feature-rich Elementor addon designed to build highly interactive, responsive, and SEO-optimized FAQ sections. It offers out-of-the-box support for both **Elementor's native repeaters** and **Advanced Custom Fields (ACF)** repeaters, complete with dynamic sticky media panels, AJAX search, accessible keyboard navigation, and automatic JSON-LD FAQ schema.

---

## 🚀 Key Features

### 🖼️ 1. Image Accordion Layout
- **Dynamic Sticky Column Layout**: Swap between a **Normal Accordion** list or a premium **Image Accordion** layout. The Image Accordion places a sticky image column on either side (Left vs Right) that stays anchored as users scroll, providing an immersive, tactile visual flow.
- **Dynamic Sticky Offset**: Features responsive `image_sticky_top_offset` control for shifting the sticky boundary downward on desktop, tablet, and mobile, avoiding overlaps with sticky global headers.
- **Image Transition Swap Engine**: Swaps images on active FAQ clicks with hardware-accelerated, high-fidelity CSS transitions:
  - **Fade**: Classic, smooth opacity cross-fades.
  - **Zoom**: Modern zoom scaling (zoom-in entering, zoom-out leaving) combined with fades.
  - **Slide**: Premium vertical translates (sliding-in from the bottom, sliding-out to the top) combined with fades.
- **Customizable Transition Timing**: Exposes an `image_transition_duration` slider control (100ms–3000ms range) in the Layout panel. This setting is perfectly synchronized with both CSS transition curves and JavaScript's double-buffered swap cleanup timer (`setTimeout`), preventing premature animation cuts or residual elements.
- **Double-Buffered rendering**: Pre-renders the next image off-screen and performs DOM garbage-collection after animations complete to prevent flickering.
- **Empty State Responsive Stretch**: Automatically hides the `.ifaq-image-column` when zero results are found (underneath search or filter empty states), automatically expanding the main accordion list to 100% of the content width and eliminating blank placeholder outlines.
- **Responsive Stacking**: Automatically stacks side-by-side columns vertically on mobile viewports (`767px` and below) to maintain pixel-perfect readability.

### 🔌 2. Triple Data-Source Mapping (Elementor, ACF & Custom Post Types)
- **Elementor Repeater**: Built-in media-picker, question, answer, and category inputs.
- **ACF Repeater Integration**: Fetch FAQs directly from any custom ACF Repeater field. Connect ACF subfield keys cleanly and parse the image subfields effortlessly.
- **Custom Post Type Data Source**: Query questions, answers, and images directly from any registered public post type dynamically. Post title maps to the question, post content maps to the answer, taxonomy terms map to category filters, and featured thumbnail attachments resolve to sticky panel images automatically. Includes options to limit post count, and order/sort dynamically.
- **Universal Attachment Resolver**: Robust PHP resolver parses ACF and Featured Image outputs dynamically, automatically extracting direct URLs and alt texts regardless of backend return configurations:
  - **Array format**: Extracts `url` and `alt` properties.
  - **URL String format**: Directly renders URL string with clean alt tags.
  - **Attachment ID format**: Loads attachment image metadata and fetches target alt strings directly from WordPress databases.

### 🔍 3. Intelligent AJAX & Client Search
- **AJAX Search Engine**: Instantly queries, highlights keywords dynamically, and displays live results counts. Uses debounced inputs to keep network footprints light.
- **Client-Side Fallback**: Instant client-side search query resolves automatically for smaller FAQ blocks.
- **Search Error Validation**: Built-in validation blocks blank searches and trims leading whitespace, providing error warnings visually.
- **Text-Only Design**: Removed generic wrappers, blue background icons, and borders to enforce a highly customizable, text-only design system.

### 🗂️ 4. Category Filtering with Skeleton Loading
- **Skeleton loading AJAX Filtering**: When category filters are clicked, the widget executes a server-side AJAX query while presenting a polished, hardware-accelerated skeleton shimmer loader on the FAQ cards and the sticky image column.
- **Placeholders Safety Clamping**: Restricts skeleton placeholders to a minimum of 3 blocks to ensure the live loading state is highly visible even when transitioning from an empty list.
- **Multiple Layout Types**: Filter FAQ cards using **Buttons**, **Tabs**, or **Dropdowns** dynamically.
- **Filter Count Badges**: Renders optional numeric indicators beside categories to show available question counts under each section.
- **Intelligent "All" Reset**: Selecting the `"All"` category (button, tab, or select dropdown) automatically resets any active search term and input query, clears highlighted text, resets the visible result counts, and restores all FAQ items (limited to default pagination Page 1) for a seamless browsing experience. We explicitly bypass input focus during this reset to prevent annoying virtual keyboard popups on mobile devices.

### 📄 5. Dynamic Load More Pagination
- **Automatic Reveal Pagination**: Limits the initial display to a configurable default size (e.g. `10` items) and reveals successive batches (e.g. `5` items per click) smoothly.
- **Dynamic Search & Filter Integration**: Reset pagination dynamically to Page 1 of the new matches whenever category filters or search queries change.
- **Media Icon Selector**: Integrates SVG/font icon pickers for the Load More button, including custom alignment, size, padding, spacing gap, border-radius, and normal/hover coloring.

### ♿ 6. WCAG Compliant Accessibility
- **Full Keyboard Navigation**: Fully operable without a mouse. Supports navigation via Up/Down arrow keys, Home/End buttons to snap to edges, and Space/Enter keys to toggle active panels.
- **Aria attributes**: Integrated native `aria-expanded`, `aria-controls`, `aria-hidden`, and `role="button"` properties to ensure screen readers parse active states beautifully.

### 📈 7. Search Engine Optimization (SEO)
- **Automatic FAQ Schema**: Generates search-engine-ready JSON-LD Schema markup globally or on a granular per-item level to earn rich search results on Google.

### 🗂️ 8. Premium Stacked Grid Layout (Normal Accordion)
- **Top-Bar Flex Grid**: When search or category filters are enabled in the Normal layout, the widget transitions into a beautiful stacked layout. The search bar and categories sit neatly on top as a horizontal row spanning the full width of the container, and the FAQ accordion cards render directly below it.
- **Manageable Desktop Gap Spacing**: Exposes a responsive **Search & Filter Gap** slider in the Search Box Styles tab to control the exact vertical spacing between the top bar components and the FAQ cards.
- **Responsive Stacking Reflow**: On screens 767px and below, the search bar and category buttons stack vertically (`flex-direction: column`) to maintain pixel-perfect mobile readability.

---

## 🎨 Granular Style Tab Customizations

Style every pixel directly from the Elementor Style panel:
- **Search Box Styles**: Custom input typography, colors, padding, borders, background, search icon size, clear buttons, focus borders/backgrounds, and **Results Count Text** (full typography, color, responsive alignment, and responsive margin controls).
- **Search & Filter Container Styles**: Full responsive Flexbox Container options to manage the Direction, Justify Content (horizontal eicons), Align Items, Column Gap, Row Gap, and Flex Wrapping rules, as well as customizable Margin, Padding, Classic/Gradient Backgrounds, Borders, and Border Radii of the container wrapping the search box and category filters (with result labels and alerts showing directly below it).
- **Category Filter Styles**: Neatly grouped under three standard Elementor tabs (**Normal**, **Hover**, and **Active**).
  - Customize typography, Text Color, Background Color per state.
  - Granular Border Type, border widths, border colors, responsive border-radius, and responsive paddings are kept underneath the tabs for unified layouts.
- **Accordion Styles**:
  - Distance from content, spacing between items, responsive card padding (applied on the inner button elements to prevent empty clickable gaps).
  - Normal, Hover, and Active tabs for background types, border types, borders, and border-radii.
  - **Transition Duration (ms)**: Exposes a `Transition Duration (ms)` slider control (`accordion_transition_duration`) to control the transition speed for smooth state styling shifts (colors, background-color, borders, shadows) when hovering and clicking accordion items, toggle icons, and titles.
- **Border-Radius Clipping Fixes**: Parent card wrappers establish hardware-accelerated stacking contexts via `transform: translateZ(0)` and `isolation: isolate`, completely avoiding subpixel clipping bleed on Chrome, Safari, and other WebKit engines.
- **Header Styles**: Granular normal/hover/active states for Title Typography, text colors, text shadows, text stroke widths, custom icons size, and icon normal/hover/active color states.
- **Content Styles**: Granular typography, color, margins, background types, border types, and border-radii for answer text panels.

---

## 📂 Plugin Structure

```bash
interactive-faq-accordion/
├── assets/
│   ├── css/
│   │   └── faq-accordion.css  # Core layout grid, sticky styling, and transition classes
│   └── js/
│       ├── faq-accordion.js   # Dynamic transition swap, AJAX category skeleton loaders, debounced search
│       └── faq-accordion-editor.js # Elementor live editor re-init binding
├── includes/                  # Core initialization and dynamic search hooks
├── widgets/
│   └── class-faq-accordion-widget.php  # Main Elementor widget controls, styles, and HTML markup
├── interactive-faq-accordion.php        # Core plugin entry point
└── README.md                  # Developer manual and setup documentation
```

---

## 🛠️ Installation & Setup

1. **Upload**: Copy the `interactive-faq-accordion` folder to your site's `/wp-content/plugins/` directory.
2. **Activate**: Head to the **Plugins** menu inside the WordPress dashboard and click **Activate** on "Interactive FAQ Accordion with Search".
3. **Elementor Activation Lock**: The plugin features a built-in activation dependency validator. If the **Elementor** plugin is not installed and activated on your backend, this plugin will refuse to activate, deactivating itself automatically and displaying a clean error screen. Furthermore, if Elementor is ever deactivated while this plugin is active, this plugin will automatically deactivate itself in the backend to prevent crashes.
4. **Drag & Drop**: Create or edit any page with Elementor, search for "Interactive FAQ Accordion" in the left sidebar, and drag the widget onto your canvas!

---

## ⚙️ Developer Extensibility

### PHP Hooks & Filters
You can modify the search behavior or schemas by using the hooks registered in the codebase:

- **AJAX Search Actions**:
  - `wp_ajax_ifaq_search_faqs` & `wp_ajax_nopriv_ifaq_search_faqs` are registered to handle dynamic search queries.
- **HTML Wrapping Elements**:
  - Customize semantic headings using the `title_tag` select dropdown natively.

### Elementor Editor Syncing
- **Preview Stacking Handshakes**: Accordion items output custom `elementor-repeater-item-{$id}` classes to bind and synchronize scroll offsets between Elementor side panels and the active preview viewport, eliminating editor jumping bugs.

---

## 📝 License

This plugin is licensed under the GPLv2 or later.
