# 🎨 UI Redesign - Visual Reference Guide

## 📐 Design System

### Color Palette

#### Primary Colors
```
Primary Green:      #10b981  (Emerald)
Primary Dark:       #059669  (Deep Emerald)  
Primary Light:      #d1fae5  (Light Mint)
```

#### Secondary Colors
```
Secondary Purple:   #8b5cf6  (Purple)
Accent Orange:      #f59e0b  (Amber)
Danger Red:         #ef4444  (Red)
```

#### Neutral Colors
```
Background Light:   #f0f9ff  (Light Blue)
Background Dark:    #0f172a  (Very Dark Blue)
Text Dark:          #1f2937  (Dark Gray)
Text Light:         #6b7280  (Gray)
White:              #ffffff  (Pure White)
```

#### Usage
- **Primary**: Buttons, accents, main CTAs
- **Secondary**: Gradients, decorative elements
- **Accent**: Highlights, emphasis
- **Neutral**: Text, backgrounds, borders

---

## 🎭 Typography

### Font Family
```
Font: Poppins (Google Fonts)
Weights: 400, 500, 600, 700
```

### Scale
```
H1: 48px (Hero titles)
H2: 36px (Section titles)
H3: 28px (Subsection titles)
H4: 20px (Card titles)
Body: 16px (Main text)
Small: 14px (Secondary text)
Tiny: 13px (Captions)
```

### Line Heights
```
Headings: 1.2
Body: 1.6-1.8
```

---

## ✨ Effects & Styles

### Shadows
```css
--shadow:       0 4px 6px rgba(0, 0, 0, 0.07)
--shadow-lg:    0 20px 25px rgba(0, 0, 0, 0.1)
--shadow-hover: 0 25px 50px rgba(0, 0, 0, 0.15)
```

### Border Radius
```
Small Cards:    8px
Medium Cards:   12px
Large Cards:    16px
Buttons:        50px (pill-shaped)
```

### Transitions
```
Quick:    0.2s ease
Normal:   0.3s ease
Smooth:   0.6s cubic-bezier(0.4, 0, 0.2, 1)
Slow:     0.8s ease
```

---

## 🎬 Animations

### Available Keyframes
```
1. slideInDown   - Slide dari atas
2. slideInUp     - Slide dari bawah
3. fadeIn        - Fade in smooth
4. float         - Float naik turun
5. pulse         - Pulse opacity
6. glow          - Glow box-shadow
7. shimmer       - Shimmer effect
```

### Animation Usage
```css
animation: slideInUp 0.8s ease forwards;
animation-delay: 0.2s;
```

---

## 🎯 Component Styles

### Buttons

#### Primary Button
```
Background: linear-gradient(135deg, #10b981 0%, #8b5cf6 100%)
Padding: 14px 28px (desktop), 12px 24px (mobile)
Border Radius: 50px
Box Shadow: 0 4px 15px rgba(16, 185, 129, 0.4)
Hover: translateY(-3px), enhanced shadow
```

#### Secondary Button
```
Same as primary tetapi dengan opacity 0.8
```

### Cards

#### Base Card
```
Background: white with 0.95 opacity
Backdrop Filter: blur(10px)
Border: 1px solid rgba(16, 185, 129, 0.1)
Border Radius: 16px-20px
Box Shadow: 0 4px 25px rgba(0, 0, 0, 0.1)
Padding: 20px-50px
```

#### Hover Effect
```
Transform: translateY(-10px to -15px)
Box Shadow: 0 25px 50px rgba(0, 0, 0, 0.15)
```

### Input Fields

#### Base Input
```
Background: rgba(255, 255, 255, 0.8)
Border: 2px solid #e5e7eb
Border Radius: 10px
Padding: 14px 16px
Font Size: 15px
```

#### Focus State
```
Border Color: #10b981
Box Shadow: 0 0 0 3px rgba(16, 185, 129, 0.1)
Transform: translateY(-2px)
```

---

## 📐 Spacing Scale

```
4px   - xs (minimal gap)
8px   - sm
12px  - md
16px  - lg
20px  - xl
25px  - 2xl
30px  - 3xl
40px  - 4xl
50px  - 5xl
60px  - 6xl
80px  - 7xl
```

---

## 📱 Responsive Grid

### Breakpoints
```
Desktop:  > 1024px  (12 columns)
Tablet:   768-1024px (8 columns)
Mobile:   480-768px  (4 columns)
Small:    < 480px    (2 columns)
```

### Container Sizes
```
Max Width Desktop:    1400px
Max Width Tablet:     1200px
Max Width Mobile:     100% - padding
Padding Horizontal:   5% desktop, 3% mobile
```

---

## 🔄 Interactive States

### Button States
```
Default:   Normal styling
Hover:     Scale 1.05, shadow-lg, brightness +5%
Active:    Scale 0.98, shadow-md
Disabled:  Opacity 0.5, cursor not-allowed
Focus:     Border glow, outline
```

### Form States
```
Idle:      Normal border
Focus:     Green border, blue glow
Valid:     Green checkmark, green border
Invalid:   Red border, red glow
Disabled:  Gray, cursor not-allowed
```

### Navigation States
```
Default:   Normal text color
Hover:     Primary color, underline animation
Active:    Primary color, full underline
```

---

## 🎬 Animation Timing

### Fast Animations (200-300ms)
```
Button clicks
Icon changes
Quick fades
```

### Normal Animations (400-600ms)
```
Slide transitions
Carousel movements
Menu animations
```

### Slow Animations (800ms+)
```
Page load animations
Scroll reveal animations
Parallax effects
```

---

## 🌈 Gradient Combinations

### Primary Gradient
```
linear-gradient(135deg, #10b981 0%, #8b5cf6 100%)
Used for: Buttons, headings, accents
```

### Light Gradient
```
linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%)
Used for: Backgrounds, subtle overlays
```

### Dark Gradient
```
linear-gradient(135deg, #0f172a 0%, #1e293b 100%)
Used for: Footer, dark backgrounds
```

### Rainbow Gradient
```
linear-gradient(90deg, #10b981, #8b5cf6, #f59e0b)
Used for: Decorative lines, accents
```

---

## 📊 Layout Patterns

### Hero Section
```
Flex layout, 60px gap
Text: 550px max-width
Image: 450px max-width
Background: Gradient + radial blur elements
Animation: Text slideUp, image float
```

### Card Grid
```
Display: Grid or Flex
Gap: 20-25px
Columns: 3 desktop, 2 tablet, 1 mobile
Card Size: 280-300px width
```

### Section Spacing
```
Top: 60-80px padding
Bottom: 60-80px padding
Between sections: 40-60px margin
```

---

## 🎯 Focus Order (Accessibility)

```
1. Logo (home link)
2. Navigation links
3. CTA buttons
4. Form inputs
5. Submit buttons
6. Content links
7. Scroll to top
```

---

## 🎨 Dark Mode Considerations (Future)

### Potential Dark Colors
```
Background:  #0f172a (Current --bg-dark)
Surface:     #1e293b
Text:        #f1f5f9
Accent:      #10b981 (same primary)
```

---

## 📋 Component Checklist

- [x] Navbar
- [x] Hamburger Menu
- [x] Hero Section
- [x] About Cards
- [x] Profil Table
- [x] Berita Carousel
- [x] Steps Section
- [x] Pricing Table
- [x] Pagination
- [x] Login Form
- [x] Register Form
- [x] Footer
- [x] Scroll-to-Top
- [x] Various Buttons

---

## 🎓 Usage Examples

### Using Gradients
```css
background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
```

### Animation on Hover
```css
transition: all 0.3s ease;

&:hover {
  transform: translateY(-10px);
  box-shadow: var(--shadow-hover);
}
```

### Responsive Text
```css
font-size: 48px; /* desktop */

@media (max-width: 768px) {
  font-size: 32px; /* tablet */
}

@media (max-width: 480px) {
  font-size: 24px; /* mobile */
}
```

---

## 🚀 Performance Tips

1. Use `transform` dan `opacity` untuk animations (GPU)
2. Avoid animating `width`, `height`, `position`
3. Use `will-change` sparingly
4. Debounce scroll events
5. Use CSS variables untuk consistency

---

**Design System Maintained & Documented** ✅

*Reference Guide v1.0 - December 14, 2025*
