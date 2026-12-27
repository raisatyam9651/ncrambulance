# Noida sector pages

- Copy: `ambulance/noida/sector-{n}/index.php`, one hand-written text per page. Format: `noida_parse()` in `inc/noida.php`.
- Directory of all located sectors: `ambulance/noida/sectors/index.php`.
- Check after every edit: `python tools/noida/audit.py` (about 20 seconds).

## Rule for adding a page (Google doorway policy)
Add a sector page only when it says something the directory row does not: named societies or landmarks, a hospital choice, an access problem.
Never copy a page and change the number. The audit fails above 0.20 text similarity. A sector without its own facts stays in the directory.

## Data
- Places and sector outlines: OpenStreetMap, 27 Dec 2026 (`1-fetch-osm.py` downloads it). Credit stays on every map.
- `data/noida/measured.json`: OSRM driving distance from the middle of the sector. Medanta, District Hospital and ESIC are measured to the middle of their sector.
- "24-hour emergency" is shown only where the hospital's own site says so (Fortis, Kailash 27 and 71, Apollo, Medanta, Felix; checked 27 Dec 2026). Others say "Phone ahead".
- Jaypee Hospital, Sector 128 is now Max Super Speciality Hospital. The District Hospital is in Sector 39, not 30.
