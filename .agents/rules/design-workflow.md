---
trigger: always_on
---

# Design & UI Workflow (Mandatory)

Whenever creating, redesigning, styling, or reviewing UI/UX in this repository (`Bengkel Mas Das Balai Karya`):

1. **Art Direction & Anti-Slop (`frontend-design`)**: Read and follow `.agents/skills/frontend-design/SKILL.md` before writing UI code. Ground every visual choice in real workshop content/assets, draft a compact token & layout plan (palette, typography, layout, restraint), and strip generic AI-slop defaults.
2. **Design System & Stack Guidance (`ui-ux-pro-max`)**: Read `.agents/skills/ui-ux-pro-max/SKILL.md` and consult its local Python search script (`.agents/skills/ui-ux-pro-max/scripts/search.py`) for UX/layout/accessibility/typography/color patterns using the project's actual stack (`laravel` / `html-tailwind`).
3. **UI & Accessibility Audit (`web-design-guidelines`)**: After UI edits, read `.agents/skills/web-design-guidelines/SKILL.md` and `.agents/skills/web-design-guidelines/references/command.md`, then check changed views for accessibility, contrast, focus states, forms, images, animations, and mobile responsiveness.
4. **Live Browser Verification**: When Chrome DevTools MCP or browser subagent tools are available, inspect rendered pages on desktop and mobile viewports (screenshots/DOM/console checks) before finalizing UI changes.
5. **Project Safety Constraints**: Keep Laravel Blade views as `.blade.php`, never delete commented-out disabled features (customer auth, kuesioner, K-Means, AHP), and keep all real brand assets & contacts intact.

