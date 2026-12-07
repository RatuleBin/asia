# Current-site media reused in the redesign

Reviewed https://www.densonconstructionservices.com/ on 2026-12-07 and the user's supplied current-site screen recording. The user explicitly requested reuse of current-site media. This is not a claim that the website's assets are public-domain or transferable to unrelated projects.

## Images

The repository already contains optimized copies of Denson's current-site assets. No external stock photos or video are used by this update.

| Current-site asset | Local asset / usage |
| --- | --- |
| `/media/harrison.jpg` | `assets/img/hero-harrison.webp`, hero and gallery imagery |
| `/img/svc/bathroom-renovation-detroit.jpg` | `assets/img/svc-renovations.webp` |
| `/img/svc/kitchen-remodel-detroit-general-contractor.jpg` | `assets/img/svc-contracting.webp` |
| `/img/svc/new-construction-framing-detroit.jpg` | `assets/img/svc-new-construction.webp` |
| `/img/svc/attic-insulation-energy-efficiency-detroit.jpg` | `assets/img/svc-energy.webp` |
| `/img/svc/furnace-water-heater-hvac-install-detroit.jpg` | `assets/img/svc-hvac.webp` |
| `/img/svc/electrical-plumbing-rough-in-detroit.jpg` | `assets/img/svc-electrical.webp` |
| `/img/svc/construction-management-detroit.jpg` | `assets/img/svc-management.webp` |
| Balfour / Glastonbury / Morrell / Harrison project galleries | Existing local `assets/img/work/` galleries, hero reel, comparisons and project pages |

## Motion

The service-card rotation and large image-filled DCS lettering were observed in the user's recording. Their **visual treatments were recreated**, not downloaded as video or copied from unavailable live-site JavaScript. Original live-site source files or 3D model binaries were not available through the page-content fetch.

- Hero: four local project photographs with native crossfade/Ken Burns motion and explicit carousel controls.
- Services: seven local-image cards, with 3D reverse on mouse hover or visible keyboard focus. Touch users can open service details directly; essential text remains outside the rotating face.
- DCS wordmark: an SVG text mask over `assets/video/detroit-project-film.mp4`. This existing 12-second self-hosted film is an **edited sequence of project photographs**, not live-action footage. Its caption says so.
- Reduced-motion and global stop-animation settings remain supported.

## Actual video links from the current site

The fetched page links to these YouTube videos/playlists, already supported in the redesign's media section:

- Full interviews: https://www.youtube.com/watch?v=8mBvADDadmg&list=PLSxLnJqOZ8_rixUcXaIuXDv3UjgPcnGJV
- Clips: https://www.youtube.com/watch?v=N7h34o1qnUU&list=PLSxLnJqOZ8_r9UaPsqMp9Cu6fpdHhMAFC

No raw construction-video MP4 was identifiable in the fetched page content. YouTube videos remain linked/embedded via the existing media flow, not downloaded, stripped of attribution, or misrepresented as a silent project background. The exact underlying media in the original DCS text-mask animation could not be recovered; this version uses verified local Denson photography instead.

## Subsequent UI redesign

The current implementation intentionally moves away from copying the original site's appearance. Its asset provenance remains as documented above, but the rotating-card treatment and masked DCS lettering have been removed. The same local images now support an immersive photographic hero, simpler service cards and an unmasked project-film feature. Existing YouTube integrations are unchanged.
