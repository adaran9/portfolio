<x-layout title="Privacy" description="How this site handles personal data.">
    <article class="mx-auto max-w-2xl px-5 pt-32 pb-12 sm:px-8 sm:pt-44">
        <h1 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">Privacy</h1>
        <p class="mt-3 text-sm text-[var(--ink-3)]">Last updated {{ $profile['privacy_updated'] }}</p>

        <div class="prose-body mt-10">
            <p>This is the personal website of {{ $profile['name'] }}, who is responsible for it under the EU General Data Protection Regulation (GDPR). You can reach me at <a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a>.</p>

            <h2>What this site collects</h2>
            <p>Very little. There are no analytics, no advertising, no tracking pixels, no embedded third-party content, no contact forms and no external fonts.</p>
            <ul>
                <li><strong>No cookies</strong> are set when you browse the public pages.</li>
                <li><strong>Server logs.</strong> Like any web server, the hosting provider records technical data for each request (IP address, date and time, page requested, browser user agent). This is used only to keep the site running and secure, on the basis of legitimate interest (GDPR Art. 6(1)(f)), and logs are deleted automatically after a limited period.</li>
                <li><strong>Email.</strong> If you write to me, I use your message and address only to reply, and I delete them when they are no longer needed.</li>
            </ul>
            <p>The private admin area, used only by me, sets a session cookie that is strictly necessary for logging in.</p>

            <h2>Your rights</h2>
            <p>You can ask for access to, correction of or deletion of any personal data I hold about you, object to its processing, or ask me to restrict it. Write to the email above. You also have the right to complain to the Romanian data protection authority, ANSPDCP (<a href="https://www.dataprotection.ro">dataprotection.ro</a>).</p>

            <h2>Content</h2>
            <p>Project screenshots show work I built. Some include third-party photos used under their own licenses, credited on the relevant project page.</p>
        </div>
    </article>
</x-layout>
