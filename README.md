# Core Finish website

WordPress theme and plugin for corefinish.com.au. No page builder, no ACF, no build step.

| Path | What it is |
| --- | --- |
| `wp-content/themes/corefinish` | The design: templates, styles, script, fonts |
| `wp-content/plugins/corefinish-core` | Content types, business details, quote form and leads, SEO and schema, starter content |
| `brand` | Rebuilt logo as SVG and PNG |

Needs WordPress 6.2+ and PHP 7.4+. Tested on WordPress 6.5.5 with PHP 8.3.

## Install

1. Copy both folders into the site's `wp-content`.
2. Activate the **Core Finish Core** plugin, then the **Core Finish** theme.
3. Open **Core Finish** in the admin menu and press **Add starter content**. This creates the pages, services, region hubs, ad landing page, projects and menu. Running it again never overwrites edits. With WP-CLI: `wp corefinish seed`.
4. Delete the default "Sample Page" and "Hello world!" post.
5. Set PHP `upload_max_filesize` to at least 10M and `post_max_size` to at least 55M, so six 8 MB photos fit.
6. Set up SMTP. Without it, hosts often drop quote emails. Requests are saved under **Quote requests** either way, with a warning on any that failed to send.
7. On Nginx, block direct access to lead photos (Apache is covered by the bundled `.htaccess`):

   ```nginx
   location ^~ /wp-content/uploads/cf-leads/ { deny all; }
   ```

## Editing

| To change | Go to |
| --- | --- |
| Phone, email, licence, insurance, warranty, Google rating, Tag Manager | Core Finish |
| Services | Services. "What is included" and FAQs are fields below the editor |
| Region and suburb pages | Service areas |
| Google Ads landing pages | Ad landing pages |
| Gallery | Projects. Needs a featured image and a project type |
| Reviews | Reviews. Real ones only |
| Process steps | Pages > Our process |

Editors who are logged in see dashed "To do" notes where real content is missing. Visitors never see them.

### Add a suburb page

Service areas > Add. Set the parent to its region, for example Brisbane, which gives `/service-areas/brisbane/suburb/`. Write "Homes in this area" fresh each time. Copies with only the suburb name swapped are what Google treats as doorway pages. Paddington is the worked example, and it stays out of Google until "Hide from Google" is unticked.

### Add an ad landing page

Ad landing pages > Add. Match the headline to the ad group. These pages live at `/lp/...`, have no menu, and are always noindex.

## Tracking

Add the Tag Manager ID under Core Finish. The site sends these events to the data layer:

| Event | When |
| --- | --- |
| `generate_lead` | A quote request was saved. Includes `lead_id`, sent once per request |
| `phone_click` | A phone link was tapped |
| `email_click` | An email link was tapped |

`gclid`, `gbraid`, `wbraid` and UTM values are stored with each request and shown in the email.

## Colours

| Name | Hex | Use |
| --- | --- | --- |
| Red | `#EE1716` | Logo and graphics |
| Red for text and buttons | `#D81312` | White text on the logo red falls just short of the 4.5:1 contrast standard |
| Charcoal | `#43484C` | Logo wordmark, dark sections |
| Ink | `#24272A` | Text, footer |
| Mist | `#F1F3F4` | Light sections |

Type is Archivo, self-hosted (SIL Open Font License).

## Before launch

- [ ] Written permission for every photo, or replacements. Several carry a real estate agency's watermark.
- [ ] Emil confirms the photos show his work.
- [ ] Emil approves all copy, especially the process steps, service inclusions and FAQs.
- [ ] Emil's story, team and a photo of him.
- [ ] Certificate of insurance, then the insurer and cover amount on the About page.
- [ ] Warranty: the old site lists 5 years for peeling, blistering and flaking. Switch it on under Core Finish if it still stands.
- [ ] Which base address to publish. The site shows only "Waterford West QLD 4133".
- [ ] Final suburb list.
- [ ] Real reviews and the Google reviews link.
- [ ] Review and publish the Privacy page (saved as a draft).
- [ ] Domain access, DNS, SSL, SMTP.
- [ ] Plan for masterpaintersbrisbane.com.au: it is live with the same phone number. Redirect its pages here at launch.
- [ ] Update directory listings from "Emil's Painting" to Core Finish.
- [ ] Send a test request with photos on the live server.
