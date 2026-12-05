{{-- Cookie policy (English text). Included by legal/cookies.blade.php --}}
<h1 class="titulo-grande mb-4">Cookie policy</h1>

<p>This website only uses <strong>technical cookies</strong>, which it needs in order to work. We do not use analytics,
    advertising or social media cookies. Technical cookies do not require your consent
    (article 22.2 of Spanish Law 34/2002, LSSI), which is why we do not show a banner asking you to accept them.</p>

<div class="table-responsive">
    <table class="table table-sm">
        <thead><tr><th>Cookie</th><th>What it is for</th><th>Duration</th></tr></thead>
        <tbody>
            <tr><td>Application session</td><td>Keeping you signed in while you browse, and remembering the language you chose</td>
                <td>{{ config('session.lifetime') }} minutes of inactivity</td></tr>
            <tr><td>XSRF-TOKEN</td><td>Protecting forms against fraudulent submissions</td>
                <td>Same as the session</td></tr>
            <tr><td>remember_web_…</td><td>Remembering your session if you tick «Remember me» when signing in</td>
                <td>Until you sign out</td></tr>
        </tbody>
    </table>
</div>

<p>You can delete or block cookies in your browser settings. If you block them,
    you will not be able to sign in or book.</p>
