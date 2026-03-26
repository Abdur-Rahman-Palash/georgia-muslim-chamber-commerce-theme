# Georgia Muslim Chamber of Commerce - WordPress Theme Documentation

## Overview

This is a professional, modern WordPress theme built specifically for the Georgia Muslim Chamber of Commerce. The theme emphasizes:

- **Professional Design**: Clean, minimal interface with trust-building colors
- **Easy Content Management**: No coding required - WordPress dashboard handles everything
- **High Performance**: Optimized for speed and SEO
- **Accessibility**: WCAG 2.1 AA compliant
- **Responsive Design**: Works perfectly on mobile, tablet, and desktop

## Theme Colors

- **Primary Green**: `#1a5f3f` - Trust, stability, professional
- **Secondary Green**: `#2d8659` - Growth, balance
- **Accent Gold**: `#d4a574` - Warmth, community
- **Dark Text**: `#222222` - Readability
- **Light Gray**: `#f8f9fa` - Clean background

## Key Features

### 1. **Custom Post Types**

#### Events
- Create, manage, and display association events
- Meta fields: Date, Time, Location
- Archive page showing all events
- Single event page with registration info

To add an event:
1. Go to WordPress Admin → Events
2. Click "Add New Event"
3. Fill in details (date, time, location)
4. Upload featured image
5. Publish

#### Members/Businesses
- Showcase member businesses and organizations
- Display with photos, descriptions, categories
- Member directory page

To add a member:
1. Go to WordPress Admin → Members
2. Click "Add New Member"
3. Upload business logo/photo
4. Add business category
5. Publish

### 2. **Navigation & Menus**

Two main menus configured:
- **Primary Menu** (Top Navigation) - Main site navigation
- **Footer Menu** - Quick links in footer

Configure in: WordPress Admin → Appearance → Menus

### 3. **Widgets**

Available widget areas:
- **Primary Sidebar** - Displays on pages and posts
- **Footer Column 1** - Left footer area
- **Footer Column 2** - Center footer area
- **Footer Column 3** - Right footer area

Configure in: WordPress Admin → Appearance → Widgets

### 4. **Homepage Template**

Special homepage template (`page-homepage.php`) includes:
- Hero section with CTA buttons
- About section with features
- Upcoming events carousel
- Featured members grid
- Call-to-action section
- Join membership button

**To use as homepage:**
1. Create a new page called "Home"
2. Set template to "Homepage"
3. Go to Settings → Reading
4. Set "Your homepage displays" to "A static page"
5. Select your Home page

### 5. **Accessibility Features**

✓ Skip-to-content link for keyboard navigation
✓ ARIA labels on navigation
✓ Focus states on all interactive elements
✓ Screen reader-friendly content
✓ Semantic HTML5 structure
✓ Color contrast compliant (WCAG AA)

### 6. **SEO Optimization**

- Clean permalink structure
- Proper heading hierarchy (H1 → H6)
- Meta descriptions in posts
- Image alt text support
- XML sitemap ready
- Mobile-friendly responsive design

## File Structure

```
Georgia Muslim Chamber of Commerce/
├── index.php                 # Main template
├── header.php                # Site header (navigation)
├── footer.php                # Site footer
├── functions.php             # Theme setup, hooks, custom post types
├── style.css                 # Main stylesheet + theme header
├── single-gmcc_event.php     # Single event page
├── archive-gmcc_event.php    # Events listing page
├── page-homepage.php         # Homepage template
├── css/
│   ├── bootstrap.min.css     # Bootstrap framework
│   └── custom.css            # Custom styles & overrides
├── js/
│   ├── bootstrap.min.js      # Bootstrap JS
│   └── navigation.js         # Navigation accessibility
├── images/                   # Images folder
└── template-parts/
    ├── content.php           # Default post display
    └── content-none.php      # No content found page
```

## Installation & Setup

### Step 1: Activate Theme
1. Go to WordPress Admin → Appearance → Themes
2. Find "Georgia Muslim Chamber of Commerce"
3. Click "Activate"

### Step 2: Configure Basic Settings
1. Go to Settings → General
   - Site Title: "Georgia Muslim Chamber of Commerce"
   - Tagline: "Supporting Muslim Businesses in Georgia"
   - Site URL & WordPress URL should be correct

2. Go to Settings → Permalinks
   - Select "Post name" for clean URLs
   - Save changes

### Step 3: Setup Menus
1. Go to Appearance → Menus
2. Create "Main Menu"
   - Add: Home, About, Events, Members, Contact, Join/Resources
3. Create "Footer Menu"
   - Add: Privacy, Terms, Contact
4. Assign menus:
   - Primary Menu → Main Menu
   - Footer Menu → Footer Menu

### Step 4: Logo & Branding
1. Go to Appearance → Customize
2. Site Identity section
3. Upload custom logo (recommended: 400x100px)
4. This displays in header and footer

### Step 5: Homepage Setup
1. Create a new Page: "Home"
2. Set page template to "Homepage"
3. Go to Settings → Reading
4. Set "Your homepage displays" to "A static page"
5. Choose your "Home" page

### Step 6: Create Initial Pages
Create these key pages:
- Home (using Homepage template)
- About Us
- Contact
- Join / Membership
- Events
- Members Directory
- News/Blog

## Customization Guide

### Change Brand Colors

Edit `style.css` line 10-15:
```css
:root {
	--primary-color: #1a5f3f;      /* Change this */
	--secondary-color: #2d8659;    /* Change this */
	--accent-color: #d4a574;       /* Change this */
	...
}
```

### Add Social Media Links

Edit `footer.php` lines 40-54:
```php
<div class="social-links mt-3">
	<a href="YOUR_FACEBOOK_URL" class="social-link me-2" title="Facebook">f</a>
	<a href="YOUR_TWITTER_URL" class="social-link me-2" title="Twitter">𝕏</a>
	<a href="YOUR_LINKEDIN_URL" class="social-link" title="LinkedIn">in</a>
</div>
```

### Update Contact Information

Edit `footer.php` or `header.php`:
```php
<a href="tel:+14045551234">PHONE_NUMBER</a>
<a href="mailto:info@georgiamuslimc.org">EMAIL</a>
```

### Customize Homepage

Edit `page-homepage.php` to:
- Change hero section text
- Update "About Us" section
- Modify CTA buttons
- Adjust member/event display

### Add Custom Styling

Add to `css/custom.css`:
```css
/* Your custom styles here */
.your-class {
	color: var(--primary-color);
}
```

## Template Hierarchy

WordPress uses this order to display content:

1. **Homepage** → `page-homepage.php`
2. **Single Event** → `single-gmcc_event.php`
3. **Event Archive** → `archive-gmcc_event.php`
4. **Single Post/Page** → `index.php` + `template-parts/content.php`
5. **Search/Archives** → `index.php`
6. **No Results** → `template-parts/content-none.php`

## Performance Tips

✓ Use optimized images (compress before uploading)
✓ Limit widgets on sidebar
✓ Use WordPress caching plugins (e.g., WP Super Cache)
✓ Enable Gzip compression on server
✓ Minify CSS/JS (already done in system)
✓ Use CDN for media files
✓ Keep WordPress, plugins, themes updated

## SEO Best Practices

1. **Each page should have:**
   - Clear, descriptive title (SEO Plugin: Yoast SEO)
   - Compelling meta description
   - Proper heading structure (H1 for title, H2+ for subtitles)
   - Internal links to related content

2. **Images:**
   - Always add alt text
   - Use descriptive filenames
   - Compress before uploading

3. **Keywords:**
   - Target 1-2 primary keywords per page
   - Use in title, headings, first paragraph
   - Natural usage, no keyword stuffing

4. **Content:**
   - Update regularly (events, news)
   - Minimum 300 words per post
   - Use clear, scannable formatting

## Recommended Plugins

For full functionality, install these free plugins:

1. **Yoast SEO** - SEO optimization
2. **Elementor** or **Divi** - Page builder (optional)
3. **Contact Form 7** - Contact forms
4. **WP Super Cache** - Performance caching
5. **Jetpack** - Security & related posts
6. **UpdraftPlus** - Automatic backups
7. **WP Mail SMTP** - Email reliability

## Troubleshooting

### Homepage Shows Blog Posts
- Go to Settings → Reading
- Ensure "Your homepage displays" is set to "A static page"
- Select your "Home" page

### Navigation Not Showing
- Go to Appearance → Menus
- Create a menu and assign to "Primary Menu"
- Ensure menu is published

### Images Not Appearing
- Check image upload was successful in Media Library
- Verify file extension is supported (jpg, png, gif)
- Check image alt text is filled in

### Styling Issues
- Clear browser cache (Ctrl+F5)
- Clear server cache if using caching plugin
- Check CSS file was properly loaded

## Support & Updates

For theme updates or issues:
1. Check WordPress Admin → Appearance → Themes for updates
2. Backup site before updating
3. Test on staging site first
4. Update carefully - always have backups

## Translation Ready

Theme is ready for translation using WordPress language files. To add translations:
1. Create `/languages/` folder
2. Add `.po` and `.mo` files
3. Select language in Settings → General

## Security Best Practices

✓ Keep WordPress updated
✓ Use strong passwords
✓ Install security plugins (Wordfence, Sucuri)
✓ Regular backups
✓ Limit login attempts
✓ Use HTTPS
✓ Keep plugins updated
✓ Remove unused plugins/themes

## Getting Help

**WordPress Documentation**: https://wordpress.org/support/
**Theme Customization**: Contact your developer
**Security Issues**: Install Wordfence Security plugin

---

**Theme Version**: 1.0.0
**Last Updated**: March 2026
**Compatibility**: WordPress 5.9+ | PHP 7.4+
**License**: GPL v2 or later
