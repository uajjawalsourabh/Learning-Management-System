# Global CSS Design Tokens

These CSS variables form the core of the LMS UI and are injected globally via `:root`.

```css
:root {
    /* Colors */
    --primary: #4F46E5;
    --primary-hover: #4338CA;
    --secondary: #10B981;
    --accent: #8B5CF6;
    --background: #F8FAFC;
    --surface: #FFFFFF;
    
    /* Text */
    --text-main: #0F172A;
    --text-muted: #64748B;
    
    /* Borders */
    --border-light: rgba(226, 232, 240, 0.8);
    
    /* Shadows */
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    --shadow-float: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
```