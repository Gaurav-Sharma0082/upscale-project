# Dr. Sophia Chachula — Homepage Replication

A responsive PHP + Bootstrap 5 homepage recreation based on the supplied ScaleUp42 trial brief.

## Run locally
1. Install XAMPP (or another PHP-enabled local server).
2. Copy this folder into `htdocs`.
3. Start Apache.
4. Open `http://localhost/dr-sophia-replica/`.

## Project structure
- `header.php` — document head, top bar, navigation.
- `index.php` — all homepage sections.
- `footer.php` — footer and scripts.
- `data.php` — reusable clinic variables and arrays.
- `assets/css/style.css` — custom responsive styling.
- `assets/js/script.js` — condition tabs and mobile-nav behavior.
- `assets/images/` — local image assets.

## PHP concepts demonstrated
- Variables: clinic contact details reused in header/footer.
- Indexed and associative arrays: content data.
- Nested array: navigation dropdown items.
- `foreach`: clinical-focus, services, blog and navigation.
- `while`: FAQ accordion.
- `if / else`: dropdown rendering and active FAQ / carousel item.
- `require_once`: header, data and footer includes.

## Before submission
The brief requires images to be downloaded from the live site and committed locally. The image files in `assets/images/` are currently placeholders where original image files could not be reliably retrieved in this environment. Replace each placeholder with the corresponding original image, keeping the filenames used by the templates. Also verify the actual clinic email, phone, booking links, social profiles and exact original copy from the live site before submitting. The current contact details are safe demo values, not verified contact details.

## Important
This is a learning/demo replication. The brief asks the candidate to understand and explain every line of code. Review and customize the code yourself before GitHub submission.
