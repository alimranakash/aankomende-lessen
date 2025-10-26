# Aankomende Lessen - Elementor Widget Plugin

A custom WordPress plugin that provides an Elementor widget for displaying upcoming yoga lessons in an expandable card format.

## Features

- **Custom Elementor Widget**: Easily add upcoming lessons to any page using Elementor
- **Expandable Cards**: Click on lesson cards to reveal full details
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile devices
- **Customizable Styling**: Control colors, typography, and card styling through Elementor controls
- **Custom Post Type**: Dedicated "Lesson" post type for managing lessons
- **Meta Fields**: Add lesson date, time, and description for each lesson
- **Sample Data**: Comes with sample lessons to get you started

## Installation

1. Upload the `aankomende-lessen` folder to `/wp-content/plugins/`
2. Activate the plugin through the WordPress admin panel
3. Ensure Elementor is installed and activated

## Usage

### Creating Lessons

1. Go to **Lessons** in the WordPress admin menu
2. Click **Add New** to create a new lesson
3. Fill in the lesson details:
   - **Title**: The name of the lesson (e.g., "Restorative Yoga Les")
   - **Content**: Full description of the lesson
   - **Featured Image**: Lesson thumbnail image
   - **Lesson Details** (meta box):
     - Lesson Date (e.g., "Dinsdag 7 oktober")
     - Start Time (e.g., "18:00")
     - End Time (e.g., "20:15")
     - Short Description (e.g., "Een zachte uitnodiging om te rusten")
4. Click **Publish**

### Adding the Widget to a Page

1. Edit a page with Elementor
2. Search for "Upcoming Lessons" in the widget panel
3. Drag the widget to your page
4. Configure the widget settings:
   - **Widget Title**: Main heading (default: "Aankomende Lessen")
   - **Lessons Per Page**: Number of lessons to display (default: 4)
   - **Order By**: Sort by Date or Title
5. Customize the styling:
   - **Title Style**: Color and typography of the main title
   - **Card Style**: Background, border, and shadow
   - **Lesson Title Style**: Color and typography of lesson titles
   - **Description Style**: Color and typography of descriptions
   - **Meta Info Style**: Color and typography of date/time info

## Widget Customization

### Available Controls

#### Content Tab
- Widget Title
- Lessons Per Page
- Order By (Date/Title)

#### Style Tabs
- Title Style (color, typography)
- Card Style (background, border, shadow)
- Lesson Title Style (color, typography)
- Description Style (color, typography)
- Meta Info Style (color, typography)

## File Structure

```
aankomende-lessen/
├── aankomende-lessen.php          # Main plugin file
├── includes/
│   ├── widgets/
│   │   └── class-lesson-widget.php # Elementor widget class
│   ├── class-assets.php            # Asset enqueuing
│   ├── class-lesson-meta.php       # Meta fields handler
│   └── class-sample-data.php       # Sample data generator
├── assets/
│   ├── css/
│   │   ├── widget.css              # Frontend styles
│   │   └── admin.css               # Admin styles
│   └── js/
│       └── widget.js               # Frontend interactivity
└── README.md                       # This file
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Elementor plugin (free or pro)

## Features Explained

### Expandable Cards
Each lesson is displayed as a card with:
- Lesson thumbnail image
- Lesson title
- Short description
- Date and time information
- Expandable content area with full details

Click on any card to expand/collapse and view the full lesson description.

### Responsive Design
The widget automatically adapts to different screen sizes:
- Desktop: Full layout with all information visible
- Tablet: Optimized spacing and sizing
- Mobile: Compact layout with adjusted font sizes

### Styling Options
All styling can be customized through Elementor's visual controls:
- Change colors for titles, descriptions, and meta information
- Adjust typography (font family, size, weight)
- Customize card appearance (background, borders, shadows)

## Troubleshooting

### Widget not appearing in Elementor
- Ensure Elementor is installed and activated
- Clear your browser cache
- Deactivate and reactivate the plugin

### Lessons not displaying
- Check that you have created at least one lesson in the admin
- Verify the lesson is published (not in draft)
- Check the "Lessons Per Page" setting in the widget

### Styling not applying
- Clear Elementor cache (Elementor > Settings > General > Clear Cache)
- Ensure you're using the latest version of Elementor

## Support

For issues or feature requests, please contact the plugin author.

## License

This plugin is licensed under the GPL v2 or later.

