# Velorax WordPress Theme — Installation & Setup Guide (English)

Follow these instructions to install **Velorax**, import any of the 3 niche demo presets, and configure your site in under 5 minutes.

---

## 1. Prerequisites

Before installing the theme, verify your hosting environment meets the minimum requirements:
- **WordPress:** `6.4` or higher
- **PHP:** `8.0` or higher (PHP `8.2` recommended)
- **Memory Limit:** `128M` or higher (for smooth XML/image demo import)

---

## 2. Installing the Theme

### Option A: Upload via WordPress Dashboard (Recommended)
1. Log in to your WordPress Admin Dashboard (`/wp-admin/`).
2. Navigate to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Click **Choose File** and select `velorax.zip` from the package root.
4. Click **Install Now**.
5. Once installation completes, click **Activate**.

### Option B: Upload via FTP / SFTP
1. Unzip `velorax.zip` locally so you have the `velorax/` folder.
2. Connect to your server via FTP/SFTP and open `/wp-content/themes/`.
3. Upload the entire `velorax/` directory into `/wp-content/themes/velorax/`.
4. In WordPress Admin, go to **Appearance → Themes**, find **Velorax**, and click **Activate**.

---

## 3. Importing Demo Data

Velorax supports **One Click Demo Import** (recommended) as well as standard WordPress XML import.

### Method 1: One Click Demo Import (Automatic)
1. Go to **Plugins → Add New**.
2. Search for **One Click Demo Import**, click **Install Now**, and then **Activate**.
3. Navigate to **Appearance → Import Demo Data**.
4. Choose a preset from remote demos or select **Manual Import** (`Switch to manual import`) and upload any of the 3 niche bundles from the package `demo-data/` folder:
   - **Velorax AI & SaaS Flagship:** `demo-data/velorax-demo-content.xml` + `velorax-widgets.wie` + `velorax-customizer.dat`
   - **Velorax Digital & AI Agency:** `demo-data/velorax-demo-agency.xml` + `velorax-widgets.wie` + `velorax-customizer-agency.dat`
   - **Velorax FinTech & Cybersecurity:** `demo-data/velorax-demo-fintech.xml` + `velorax-widgets.wie` + `velorax-customizer-fintech.dat`
5. Wait 30–60 seconds for pages, posts, case studies, menus, widgets, and Customizer settings to finish importing.

### Method 2: Manual WXR XML Import
1. Go to **Tools → Import**.
2. Under **WordPress**, click **Install Now**, then **Run Importer**.
3. Upload `demo-data/velorax-demo-content.xml` (or agency/fintech XML).
4. Map the imported posts to your admin user and submit.
5. Assign your static homepage under **Settings → Reading** (**Homepage:** `Home`, **Posts page:** `Blog`).
6. Assign **Velorax Primary** to **Primary Navigation** under **Appearance → Menus**.

---

## 4. Essential Post-Install Configuration

### 1. Flush Permalinks
1. Go to **Settings → Permalinks**.
2. Select **Post name** (`/%postname%/`) and click **Save Changes**.

### 2. Customize Branding, Colors, Homepage Mode & Hero Content
1. Open **Appearance → Customize → Velorax Theme Options**.
2. Configure:
   - **Appearance & Colors:** Choose **Homepage Layout Mode** (`Built-in Flagship Sections` or `Gutenberg Block Editor Content` to compose visually using **Velorax SaaS & Agency** block patterns), default color mode (`Obsidian Dark` or `Clean Editorial Light`), and accent colors.
   - **Homepage Hero:** Edit the eyebrow badge, display headline, subtitle, and primary/secondary CTA buttons.
   - **Header & Footer:** Update the top-right CTA button and footer copyright line.
3. Upload your own SVG/PNG logo under **Appearance → Customize → Site Identity**.

### 3. Manage Case Studies
- Create standard WordPress posts and assign them to the **Case Studies** category (`case-studies`).
- Optional post custom fields `_velorax_client_name` and `_velorax_key_metric` display client labels and KPI badges on cards automatically.
