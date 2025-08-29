# The Meta Future WordPress Theme

A modern, responsive WordPress theme built with Tailwind CSS and vanilla JavaScript, converted from a Next.js application. Perfect for digital marketing agencies, web development companies, and technology service providers.

## Features

- 🎨 **Modern Design**: Clean, professional design with beautiful gradients and animations
- 📱 **Fully Responsive**: Optimized for all devices and screen sizes
- ⚡ **Fast Performance**: Built with performance in mind using modern web technologies
- 🎯 **SEO Optimized**: Clean markup and SEO-friendly structure
- 🛠 **Customizable**: WordPress Customizer integration for easy customization
- 🔧 **Developer Friendly**: Clean, well-documented code
- 📝 **Content Types**: Support for services, portfolio, and testimonials
- 📧 **Contact Forms**: Built-in contact and newsletter subscription forms
- 🌈 **Tailwind CSS**: Utility-first CSS framework for rapid development
- ✨ **Interactive Elements**: Smooth animations and hover effects

## Theme Structure

```
tmf-theme/
├── assets/
│   ├── images/
│   │   └── logo.png
│   └── js/
│       └── main.js
├── template-parts/
│   ├── hero-banners.php
│   ├── technology-logos.php
│   ├── featured-blog.php
│   ├── main-services.php
│   ├── process-flow.php
│   ├── second-blog.php
│   ├── testimonials.php
│   ├── recent-blogs.php
│   └── newsletter-subscription.php
├── header.php
├── footer.php
├── index.php
├── page.php
├── single.php
├── archive.php
├── functions.php
├── style.css
└── README.md
```

## Installation

1. **Download the Theme**
   - Download or clone this repository
   - Rename the folder to `tmf-theme` or your preferred name

2. **Upload to WordPress**
   - Upload the theme folder to `/wp-content/themes/` directory
   - Or upload as a ZIP file through WordPress Admin > Appearance > Themes > Add New

3. **Activate the Theme**
   - Go to WordPress Admin > Appearance > Themes
   - Find "The Meta Future" theme and click "Activate"

4. **Configure Theme Settings**
   - Go to Appearance > Customize
   - Update company information (phone, email, address)
   - Upload your logo
   - Configure menus

## Required Plugins

While the theme works standalone, these plugins are recommended for enhanced functionality:

- **Contact Form 7** - For advanced contact forms
- **Yoast SEO** - For SEO optimization
- **WP Rocket** - For performance optimization

## Theme Customization

### Customizer Options

Navigate to **Appearance > Customize** to access:

- **Theme Options**
  - Company phone number
  - Company email address
  - Company address
- **Site Identity**
  - Upload custom logo
  - Site title and tagline
- **Menus**
  - Configure primary and footer navigation

### Custom Post Types

The theme includes these custom post types:

1. **Services** (`/wp-admin/edit.php?post_type=service`)
   - For showcasing your services
   - Supports title, content, excerpt, and featured image

2. **Portfolio** (`/wp-admin/edit.php?post_type=portfolio`)
   - For case studies and portfolio items
   - Supports title, content, excerpt, and featured image

3. **Testimonials** (`/wp-admin/edit.php?post_type=testimonial`)
   - For client testimonials
   - Add company name in custom fields

### Color Scheme

The theme uses a purple and blue gradient color scheme:
- Primary: `#7c3aed` (Purple)
- Secondary: `#3b82f6` (Blue)
- Accent colors: Various gradients between purple, blue, and green

### Typography

- **Font**: Inter (Google Fonts)
- **Headings**: Bold, modern styling
- **Body**: Clean, readable typography

## Development

### Technologies Used

- **WordPress** - Content management system
- **Tailwind CSS** - Utility-first CSS framework
- **Vanilla JavaScript** - For interactive functionality
- **Lucide Icons** - Modern icon library
- **PHP** - Server-side functionality

### Code Structure

- **Header/Footer**: Standard WordPress header and footer
- **Template Parts**: Modular components for easy maintenance
- **Functions**: WordPress hooks and custom functionality
- **JavaScript**: Modern ES6+ features with fallbacks

### Custom Functions

Key functions included in `functions.php`:

- `tmf_theme_setup()` - Theme initialization
- `tmf_scripts()` - Enqueue styles and scripts
- `tmf_custom_post_types()` - Register custom post types
- `tmf_newsletter_subscription()` - AJAX newsletter handler
- `tmf_contact_form()` - AJAX contact form handler

## AJAX Functionality

The theme includes AJAX functionality for:

- **Newsletter Subscription**: Non-blocking form submission
- **Contact Forms**: Smooth form handling
- **Loading States**: User feedback during form submission

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- IE 11+ (limited support)

## Performance Features

- **Optimized Images**: Responsive image loading
- **Minified Assets**: Compressed CSS and JavaScript
- **Modern CSS**: Efficient Tailwind utilities
- **Lazy Loading**: Images load as needed
- **Caching Ready**: Compatible with caching plugins

## SEO Features

- **Clean Markup**: Semantic HTML structure
- **Meta Tags**: Proper meta tag implementation
- **Schema Markup**: Structured data ready
- **Fast Loading**: Optimized for Core Web Vitals
- **Responsive**: Mobile-first design

## Accessibility

- **WCAG Compliant**: Follows accessibility guidelines
- **Keyboard Navigation**: Full keyboard support
- **Screen Reader Friendly**: Proper ARIA labels
- **Color Contrast**: Meets accessibility standards

## Support

For support and customization:

1. Check the WordPress Codex for general WordPress questions
2. Review the theme documentation
3. Contact the theme developer for custom modifications

## Changelog

### Version 1.0.0
- Initial release
- Complete Next.js to WordPress conversion
- Tailwind CSS integration
- Custom post types
- AJAX functionality
- Responsive design
- SEO optimization

## License

This theme is licensed under GPL v2 or later.

## Credits

- **Original Design**: Based on The Meta Future Next.js application
- **Icons**: Lucide Icons (https://lucide.dev/)
- **Fonts**: Inter (Google Fonts)
- **CSS Framework**: Tailwind CSS (https://tailwindcss.com/)

---

Built with ❤️ by The Meta Future Team
