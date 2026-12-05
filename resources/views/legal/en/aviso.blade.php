{{-- Legal notice (English text). Included by legal/aviso.blade.php --}}
<h1 class="titulo-grande mb-4">Legal notice</h1>

<p>In accordance with article 10 of Spanish Law 34/2002 on Information Society Services and Electronic
    Commerce (LSSI), we provide the details of the owner of this website.</p>

<h2 class="h5 mt-4">Owner</h2>
<ul>
    <li><strong>Trade name:</strong> {{ config('restaurante.nombre_completo') }}</li>
    <li><strong>Owner:</strong> {{ config('restaurante.titular') }}</li>
    <li><strong>Tax ID (NIF):</strong> {{ config('restaurante.nif') }}</li>
    <li><strong>Address:</strong> {{ config('restaurante.direccion') }}</li>
    <li><strong>Email:</strong> <a href="mailto:{{ config('restaurante.email') }}">{{ config('restaurante.email') }}</a></li>
    <li><strong>Phone:</strong> {{ config('restaurante.telefono') }}</li>
</ul>

<h2 class="h5 mt-4">Purpose</h2>
<p>This website lets you find information about the restaurant and book a table online.
    By using it, you accept these terms.</p>

<h2 class="h5 mt-4">Terms of use</h2>
<p>You agree to use the website lawfully and to provide truthful information when you sign up and book.
    The restaurant may reject or cancel bookings that break its conditions or are made with false details.</p>

<h2 class="h5 mt-4">Intellectual property</h2>
<p>The texts, images, logos and design of this website belong to the owner or are used with permission.
    They may not be reproduced without authorisation.</p>

<h2 class="h5 mt-4">Liability</h2>
<p>The owner tries to keep the information accurate and the service running without interruptions,
    but cannot guarantee that there will be no technical errors. A booking is only firm once the restaurant confirms it.</p>

<h2 class="h5 mt-4">Applicable law</h2>
<p>This legal notice is governed by Spanish law. If there is any difference between this translation and the
    Spanish version, the Spanish version prevails.</p>

<p class="small text-muted mt-4 mb-0">Text written for a final-year student project. Before the website goes live,
    the owner must complete their details and review it.</p>
