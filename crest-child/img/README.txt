THE PHOTOS, SERVED SMALL
========================

The site's photos in the Media Library (wp-content/uploads/2026/11/Photo-....png) are PNG files of 2 to 3 MB each.
This folder holds the same photos as WebP files, which are 20 to 60 times smaller:

  {photo name}-640.webp, -960.webp, -1280.webp   for the <img> photos on the pages (the browser picks the size it needs)
  hero/{photo name}.webp                          a softer 1200-pixel copy for the hero background (it is blurred under the dark wash anyway)
  logo-white-290.webp, logo-white-580.webp        the white logo in the header and footer
  manifest.json                                   the list of photos and their sizes, read by functions.php

functions.php (crest_images_rewrite) swaps each PNG for its WebP files as the page is sent. The PNG addresses in the theme's page files
and in the Media Library stay as they are, so a photo that has no WebP files here simply shows as the PNG.

To add a new photo: upload the PNG to the Media Library as before, add its address in functions.php as before, then build its WebP
files with recover/tools/imgconv.py (Python with Pillow):  python imgconv.py <folder with the PNG> <this img folder>
and upload the new files and the updated manifest.json. The converter is only ever run on your computer; it is not part of the site.
