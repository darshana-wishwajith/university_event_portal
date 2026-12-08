<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Terms & Conditions – University Event Portal</title>
     <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'?>  
  </head>
  <body class="flex flex-col min-h-screen">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php'; ?>

    <main class="flex-1 w-full max-w-3xl mx-auto px-5 md:px-10 pt-12 pb-16 text-neutral-700 leading-relaxed">
      <h2 class="text-neutral-900">Terms &amp; Conditions</h2>
      <p class="mt-1 mb-8 text-sm text-neutral-500">The rules for using the University Event Portal.</p>

      <p class="mb-4">Welcome to the <strong>University Event Portal</strong>. By using this portal, 
      you agree to the following terms and conditions. These apply to all users, including 
      students, staff, sponsors, and guests.</p>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">1. Use of the Portal</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>The portal is provided for the purpose of promoting, discovering, and registering for university-related events.</li>
        <li>Access is role-based: Students, Admins, and Sponsors have different permissions as defined in the system design.</li>
        <li>Users must provide accurate information during registration and event sign-up.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">2. Event Registration & Participation</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>Event details, including time, venue, and eligibility, are provided by organizers. The portal is not responsible for last-minute changes.</li>
        <li>Registrations are subject to availability and deadlines set by event organizers.</li>
        <li>For paid events, a simulated payment system is provided. Tickets are issued digitally with a QR code.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">3. Payments & Tickets</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>Paid events use a sandbox payment gateway simulation. No real financial transactions occur.</li>
        <li>Tickets are issued electronically and must be presented at the event.</li>
        <li>Refunds, if any, are handled at the discretion of the event organizers.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">4. Feedback & Reactions</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>Users may submit feedback after attending events. Feedback should be respectful and relevant.</li>
        <li>Reactions (e.g., likes) are provided for user engagement but may be moderated by admins.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">5. Sponsorship</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>Sponsors may submit requests via the Sponsorship Management Module. Admins reserve the right to accept or reject applications.</li>
        <li>Sponsor details provided must be accurate and truthful.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">6. Responsibilities & Limitations</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>Admins manage event listings, user accounts, and portal content. Misuse of privileges may result in suspension of access.</li>
        <li>The portal is not liable for cancellations, inaccurate event information, or technical failures beyond reasonable control.</li>
        <li>Users are responsible for maintaining the confidentiality of their login credentials.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">7. Privacy & Data Use</h2>
      <ul class="pl-6 space-y-2 list-disc">
        <li>User data (names, emails, event registrations) is collected solely for event management purposes.</li>
        <li>Data will not be shared with third parties except as required by the university administration.</li>
      </ul>

      <h2 class="mt-8 mb-3 text-lg font-semibold text-neutral-900">8. Amendments</h2>
      <p class="mb-4">These Terms & Conditions may be updated by the University at any time. Continued use of the portal indicates acceptance of the revised terms.</p>

      <p class="mt-8">If you have questions regarding these Terms & Conditions, please contact the University Event Portal administrators.</p>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
  </body>
</html>
