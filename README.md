# Events — Microweber template (v3)

Self-contained Microweber template: template code + bundled default-content
media (images/videos inside `mw_default_content.zip`). No external media
dependency — installs fully offline.

## Install (git-clone into a Microweber site)

```bash
git clone https://github.com/microweber-templates/Events-v3.git ExtraTemplates/Events
php artisan microweber:install --template=Events --default-content=1   # fresh site
# or activate from Admin → Templates on an existing site
```

Microweber discovers templates in `ExtraTemplates/` automatically
(`config('microweber.extra_templates_paths')`).

- Package: `microweber-templates/events` (type `microweber-template`), a child of **Base**.
- Media: bundled in `mw_default_content.zip` under `storage/` and restored
  locally on install (`{SITE_URL}storage/...` references).
