CONTACT FORM 7 FORMS FOR THE CREST COST CONSULTANTS THEME
=========================================================

The booking form (in the hero, the pop-up and "Planning a Project..." on every page) and the Contact Us page's form are
Contact Form 7 forms. The theme finds each one by its TITLE, so the titles below must be typed exactly.

1. Install and activate the Contact Form 7 plugin (Plugins > Add New > "Contact Form 7").

2. Contact > Add New. Title: Free Project Cost Review
   - Form tab: delete what is there and paste the whole of booking-form.txt.
   - Mail tab: fill in the fields as listed in booking-mail.txt (the message body itself is laid out by the theme, see the note there).
   - Messages tab: change the two messages listed at the foot of booking-mail.txt.
   - Save.

3. Contact > Add New. Title: Send Us a Message
   - Form tab: paste the whole of contact-form.txt.
   - Mail tab: as in contact-mail.txt. Messages tab: as at the foot of contact-mail.txt.
   - Save.

4. Nothing else to do on the pages: functions.php (CREST_BOOKING_FORM, CREST_CONTACT_FORM) picks the forms up by title.
   If you would rather use a form's id, put the number there instead of the title.

Notes
- Paste the Form tab content while logged in as an Administrator, so the HTML in it is kept as written.
- Do not add the shortcode to a page: the theme places the forms itself.
- The booking form's upload field takes up to 5 files, 10 MB in total (the theme adds that to the plugin's field; the plugin's own
  limit:10mb is per file).
- The emails: the theme lays out every form email (crest_mail_html() in functions.php), so each answer sits on its own labelled row
  and the email reads the same in any email program or mail log; the Mail tab's message body is replaced (its To, Subject, Reply-To
  and attachments still apply).
- If the plugin is off, or a form with the title is missing, the theme shows its own built-in version of the same form, so nothing
  breaks; the Contact Form 7 one takes over as soon as the form exists.
