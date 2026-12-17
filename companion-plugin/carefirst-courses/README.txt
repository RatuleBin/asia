CAREFIRST COURSES: WordPress plugin for CareFirst Academy
==========================================================
Build courses, sell them with Stripe Checkout, enroll students automatically, and manage students,
payments, reviews and progress from the WordPress admin.

Requires: WordPress 6.0+, PHP 7.4+, HTTPS. Works with any theme (the student dashboard is built in).
Brand: LakeCare primary teal #1F6D78, dark teal #174F57, slate text #52676A, headings in Judson and text in Inter. The theme provides the font pair.

INSTALL
1. Plugins > Add New > Upload Plugin > carefirst-courses.zip > Install > Activate.
   (A "Student Dashboard" page is created for you automatically.)
2. Open the WordPress admin sidebar > Academy Settings (or CareFirst Academy > Settings). Use "Import starter courses" to add the three starter outlines as drafts. They stay out of the public catalog until an administrator replaces the placeholder content/prices, reviews them, and publishes them.
3. The public course platform is `/academy-courses/`; it includes free student account registration, course details and course enrollment. Account registration alone does not grant course access.
4. Connect Stripe (below) when you are ready for real payments. Stripe Checkout displays payment methods enabled for your Stripe account and supported by the selected currency/region.

STARTER COURSES (3 courses)
  Faith & Spiritual Growth: The Hidden Heart, The Open Heart, The Clean Heart,
                            CARE Law 101: The Law of Legalism, CARE Law 102: Living Free in Christ
  Personal Development:     Born To
  Professional Development: Foundational Career Readiness, Unique You, The Calling Card, Marketing U,
                            Interview: The Value Fit, Keep the Job
Each item above is a sample video lesson outline. Add approved lesson text, videos, files and quiz questions from the course editor.
IMPORTANT: descriptions and prices ($39 / $39 / $49) are placeholders. Edit course content and set approved prices before public offering.

DEMO CATALOG PREVIEW (optional)
- CareFirst Academy > Settings > "Add demo layout preview" imports the clearly marked sample course card with temporary copy and artwork. It can appear on `/academy-courses/` to demonstrate the layout, but its title and description are replaced with generic preview copy, it has no price or reviews, and enrollment is blocked in both the interface and checkout handler.
- Replace the sample material with client-approved content before converting a course into a real offering. Uncheck "Mark as a temporary demo preview" only after all placeholder copy and lesson content have been replaced.
- To test complimentary enrollment, use a separate staging course. Automatic demo payment mode remains available for payment-flow testing and records test enrollments; "Remove all demo enrollments" deletes those test enrollments and progress but keeps student accounts.
The cover images are generated in your brand colours; replace any with a photo using the "Course image" box.

SHORTCODES (any page, including Elementor's Shortcode widget)
  [carefirst_courses]                                  grid of all published courses with Enroll buttons (wide, centred)
  [carefirst_courses width="inherit"]                   keep the theme's narrower content width instead
  [carefirst_enroll course="faith-spiritual-growth" label="Enroll now"]
  [carefirst_student_register]                       standalone account form; does not grant course access
  [carefirst_reviews course="faith-spiritual-growth"]   public reviews of one course
  [carefirst_dashboard]                                the student dashboard (already on the Student Dashboard page)

STUDENT DASHBOARD (built in)
- Full screen, no theme header/footer. Students see their courses with progress, open a course, watch videos
  (YouTube / Vimeo / uploaded), read lesson text, open PDFs and downloads, and take quizzes.
- Quizzes: 70% or more passes (change with add_filter( 'carefirst_lms_pass_mark', fn() => 80 )). Retakes allowed.
- The "Final exam" unlocks after every other lesson is complete. Progress and study time are saved to the
  database, so it follows the student across devices.
- Administrators can open every course in Preview mode (progress is not saved).
- Students have a separate restricted `carefirst_student` WordPress role. Public registration creates only that role; staff/admin/designer accounts retain their existing roles. Students never see the black WordPress toolbar and cannot open /wp-admin; after sign-in they land on the front-end dashboard. To turn this off: add_filter( 'carefirst_lms_block_admin', '__return_false' ); and
  add_filter( 'carefirst_lms_hide_admin_bar', '__return_false' );

DEMO MODE (explicitly enabled for testing only)
- Stripe only is the safe default. Paid course enrollment stays unavailable until a valid Stripe secret key is configured.
- Select Automatic demo mode only while testing. Without a valid Stripe key, paid courses then enroll without payment and are recorded as demo enrollments.
- Saving a valid secret key switches Automatic mode to real Stripe Checkout. Approved zero price complimentary courses use a separate enrollment flow in either mode.

HAND-OVER CHECKLIST
1. CareFirst Academy > Settings > Demo enrollments > "Remove all demo enrollments". Delete practice student accounts.
2. Connect Stripe with your own account (test keys first, then live keys).
3. Settings > Payment mode > "Stripe only" > Save. Paid courses then require Stripe checkout; courses explicitly approved as complimentary remain free.
4. Buy a course once with the Stripe test card 4242 4242 4242 4242, then switch to live keys.

CONNECT STRIPE (about 5 minutes)
1. stripe.com > Developers > API keys > copy the SECRET key (sk_test_... to practise, sk_live_... for real sales).
   Do NOT use the Publishable key (pk_...): Stripe rejects it, and this plugin will not save it.
2. CareFirst Academy > Settings > paste it into "Secret key" > Save.
3. Stripe > Developers > Webhooks > Add endpoint:
   - URL: shown on the Settings page (https://yoursite.com/wp-json/carefirst/v1/stripe-webhook)
   - Events: checkout.session.completed, checkout.session.async_payment_succeeded,
     checkout.session.async_payment_failed, checkout.session.expired, charge.refunded, charge.dispute.created
4. Copy the "Signing secret" (whsec_...) into "Webhook signing secret" > Save.
5. CareFirst Academy > Settings > Payment methods: leave all unchecked to use the active payment methods configured in Stripe, or select explicit methods. Availability depends on Stripe account eligibility, currency and customer location; test selections before launch.
Student/admin email controls are also in Settings: student setup/enrollment emails can be turned off, and paid-sale notifications can be sent to a chosen email address. Reliable WordPress mail delivery (often via an SMTP provider) is required.
Optional (more secure): put the keys in wp-config.php instead of the database:
   define( 'CAREFIRST_LMS_STRIPE_SECRET', 'sk_live_...' );
   define( 'CAREFIRST_LMS_STRIPE_WEBHOOK_SECRET', 'whsec_...' );

ADD / EDIT / DELETE COURSES
CareFirst Academy > Courses > Add course.
- Title, Excerpt (short description) and Course image appear on the website cards.
- "Course details & pricing": price, currency, badge, instructor, open/closed for enrollment, card features. For an approved complimentary course, set price to zero and check the complimentary access box; unpriced courses remain unavailable.
- "Curriculum": add modules, then lessons. Each lesson can have text sections, a video, a file and quiz questions.
  "Counts as" = Lesson, Knowledge check, or Final exam.
- Publish to sell. Draft or Trash removes it from the site. Students who already bought keep their records;
  to stop access use Students > student > Revoke access.

STUDENTS & PAYMENTS (admin)
- CareFirst Academy > Students: name, email, phone, courses, amount paid, progress %, last activity. Search,
  filter by course, export to CSV. "Add student" creates an account and enrolls them (they get a setup email).
- Click a student to enroll them in a course, remove access (restorable), or delete the account (payment records
  are always kept). Sign-in help: send a reset link, get a one-time link to paste into WhatsApp/SMS (24 hours),
  or set a new password yourself.
- CareFirst Academy > Payments: every checkout with its status (active, pending, refunded, disputed, abandoned),
  a link to the payment in Stripe, and CSV export. Refunds and chargebacks remove access automatically.

REVIEWS
- Every course card shows the star average and a "Check reviews" button that opens a popup (no login needed to read).
- Only students who PAID for a course can review it, once per course: stars, text, up to 4 photos and a video.
  Public names appear as "First L." with a "Verified student" badge; emails are never shown.
- CareFirst Academy > Reviews: approve, feature or delete. Settings > Reviews: on/off, who can review,
  approve-first, largest video upload.
- If you use a cache plugin, exclude /wp-json/carefirst/ from caching.

NOTES
- Quiz answers are checked in the student's browser, so a technical student could find them. Fine for progress
  tracking; do not rely on it for certification.
- Course content is only sent to students who own the course (checked on the server).
- Paid courses must meet Stripe's minimum amount. Only courses explicitly marked complimentary can enroll at zero price.
- Taxes/VAT are not calculated. Enable Stripe Tax on your Stripe account if you need it.
- This plugin uses its own names (carefirst_*), so it can be installed next to Approach Courses without clashing.
