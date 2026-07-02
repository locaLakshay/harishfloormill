# Atta Chakki WordPress Theme - Setup Guide

## 📋 Theme Information
- **Theme Name**: Atta Chakki
- **Location**: `/wp-content/themes/atta-chakki/`
- **Version**: 1.0.0
- **Built With**: Bootstrap 5, Montaga Font, Font Awesome Icons

## 🚀 Quick Start

### Step 1: Activate the Theme
1. Log in to your WordPress dashboard
2. Go to **Appearance → Themes**
3. Look for "Atta Chakki" theme
4. Click **Activate**

### Step 2: Configure Theme Settings
1. Go to **Appearance → Theme Settings**
2. Update the following information:
   - **Phone Number**: Your business phone
   - **Email Address**: Your business email
   - **Business Address**: Your company location

### Step 3: Set Up Logo
1. Go to **Appearance → Customize**
2. Click on **Site Identity**
3. Upload your logo (recommended size: 200x200px)
4. Click **Publish**

### Step 4: Create Home Page
1. Go to **Pages → Add New**
2. Title: "Home"
3. In the right sidebar, under "Template", select **Home Page**
4. Click **Publish**
5. Go to **Settings → Reading**
6. Set "Your homepage displays" to **Static page**
7. Select your "Home" page as the front page

### Step 5: Set Up Navigation Menu
1. Go to **Appearance → Menus**
2. Click **Create a new menu**
3. Name it "Main Menu"
4. Add pages/links:
   - Home
   - Shop/Products
   - Blog
   - About Us
   - Contact Us
5. Check "Display location" - **Primary Menu**
6. Click **Save Menu**

## 📝 Adding Content

### Adding Products
1. Go to **Dashboard → Products**
2. Click **Add New Product**
3. Fill in:
   - Product Name
   - Description
   - Set Featured Image (product image)
   - Click **Publish**

Products will automatically appear on the home page.

### Adding Testimonials
1. Go to **Dashboard → Testimonials**
2. Click **Add New**
3. Customer Name as title
4. Testimonial text in the content area
5. Click **Publish**

### Adding Blog Posts
1. Go to **Posts → Add New**
2. Write your content
3. Set Featured Image
4. Click **Publish**

## 🎨 Theme Customization

### Colors Used
- **Primary Green**: #1B733B
- **Accent Orange**: #E69316
- **Dark Orange**: #D66C07
- **Light Background**: #f5e6d3

To customize colors, edit `/wp-content/themes/atta-chakki/style.css`

### Changing Fonts
The theme uses **Montaga** from Google Fonts. To change:
1. Edit `functions.php`
2. Modify the font URL in `atta_chakki_scripts()`
3. Update the CSS in `style.css`

## 📱 Mobile Responsive
The theme is fully responsive and works perfectly on:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🔧 Plugin Recommendations

### For Email Newsletter
- **Mailchimp for WordPress**: Integrates with newsletter section

### For Contact Forms
- **WPForms**: Create contact forms easily

### For SEO
- **Yoast SEO**: Search engine optimization

### For Performance
- **WP Super Cache**: Caching plugin
- **Smush**: Image optimization

## ⚙️ Advanced Features

### Custom Post Types
The theme includes:
- **Products**: For showcasing your flour products
- **Testimonials**: For customer reviews

### Widget Areas
- Primary Sidebar (for posts/pages)
- Footer Widget 1-4 (for footer content)

### Template Options
- **Home Page**: Full-featured homepage with all sections
- **Single Post**: For individual blog posts
- **Archive**: For displaying product/post lists
- **404**: Custom error page

## 🐛 Common Issues

### Menu not showing?
- Create a menu in **Appearance → Menus**
- Assign it to **Primary Menu** location

### Logo not appearing?
- Go to **Appearance → Customize → Site Identity**
- Upload logo (minimum 100x100px)

### Home page showing blog posts?
- Go to **Settings → Reading**
- Select **Static page** option
- Choose your Home page

## 📞 Support

If you need help with:
- Theme customization
- Adding content
- Troubleshooting issues

Please contact your theme provider or check the README.md file in the theme folder.

## 📂 File Structure

```
atta-chakki/
├── style.css              # Main stylesheet
├── functions.php          # Theme functions
├── header.php             # Header template
├── footer.php             # Footer template
├── index.php              # Main template
├── single.php             # Single post template
├── archive.php            # Archive template
├── search.php             # Search results template
├── 404.php                # 404 error template
├── comments.php           # Comments template
├── template-home.php      # Home page template
├── js/
│   └── main.js           # Custom JavaScript
├── template-parts/
│   ├── content.php       # Post content template
│   ├── content-none.php  # No posts template
│   └── content-search.php # Search results content
├── README.md             # Theme documentation
└── languages/            # Translation files
```

---

**Version**: 1.0.0  
**Last Updated**: 2025  
**License**: GPL v2 or later
