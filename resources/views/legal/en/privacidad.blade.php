{{-- Privacy policy (English text). Included by legal/privacidad.blade.php --}}
<h1 class="titulo-grande mb-4">Privacy policy</h1>

<p>This policy explains how we process your personal data, in accordance with Regulation (EU) 2016/679 (GDPR)
    and Spanish Organic Law 3/2018 on Personal Data Protection and the guarantee of digital rights.</p>

<h2 class="h5 mt-4">Data controller</h2>
<p>{{ config('restaurante.nombre_completo') }} ({{ config('restaurante.titular') }}, Tax ID {{ config('restaurante.nif') }}), {{ config('restaurante.direccion') }}.
    Email: <a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a>.</p>

<h2 class="h5 mt-4">What data we process</h2>
<ul>
    <li><strong>Your account details:</strong> name, email, phone number (optional) and password, which is stored encrypted.</li>
    <li><strong>Your booking details:</strong> date, service, time, number of guests, area, status and notes.</li>
    <li><strong>Allergies or intolerances:</strong> only if you write them in the notes. This is health data and we
        only use it to prepare your meal.</li>
</ul>

<h2 class="h5 mt-4">Why we process it and on what legal basis</h2>
<div class="table-responsive">
    <table class="table table-sm">
        <thead><tr><th>Purpose</th><th>Legal basis</th></tr></thead>
        <tbody>
            <tr><td>Creating and managing your account</td><td>Performance of the service you request (art. 6.1.b GDPR)</td></tr>
            <tr><td>Managing your bookings and telling you about changes</td><td>Performance of the service you request (art. 6.1.b GDPR)</td></tr>
            <tr><td>Taking allergies and intolerances into account</td><td>Your explicit consent when you write them (art. 9.2.a GDPR)</td></tr>
        </tbody>
    </table>
</div>
<p>We do not use your data for advertising and we do not make automated decisions about you.</p>

<h2 class="h5 mt-4">How long we keep it</h2>
<p>For as long as your account is active. When you delete your account from My profile, your account and your bookings
    are erased, except for any data we must keep blocked for the periods required by law.</p>

<h2 class="h5 mt-4">Who can see it</h2>
<p>Only the restaurant staff who manage bookings. We do not share your data with third parties unless the law requires it.
    The provider of the server that hosts the website acts as data processor, under a contract that obliges it to protect your data.</p>

<h2 class="h5 mt-4">Your rights</h2>
<p>You can request access to, rectification or erasure of your data, object to or restrict its processing,
    and ask for data portability. From <strong>My profile</strong> you can correct your details, download them and delete
    your account. For anything else, or if you prefer, write to us at
    <a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a>
    with your name and the email address of your account. If you think we have not handled your request properly, you can
    complain to the <a href="https://www.aepd.es" target="_blank" rel="noopener">Spanish Data Protection Agency (AEPD)</a>.</p>

<h2 class="h5 mt-4">Security</h2>
<p>Passwords are stored encrypted, the connection is encrypted (HTTPS) and only authorised staff can access
    the management panel.</p>

<p class="small text-muted mt-4 mb-0">Text written for a final-year student project. Before the website goes live,
    the owner must complete their details and review it. If there is any difference between this translation and the
    Spanish version, the Spanish version prevails.</p>
