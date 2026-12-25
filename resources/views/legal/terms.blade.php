@extends('layouts.legal')

@section('title', 'Terms of Use')
@section('meta_description', 'The terms that govern your use of Recall, including accounts, your notes, AI output, and service availability.')

@section('content')
    <section class="border-b border-[#E2E8F0] bg-[#F8FAFC] dark:border-white/10 dark:bg-[#111827]">
        <div class="mx-auto max-w-[1200px] px-5 py-14 sm:px-8 sm:py-20">
            <p class="text-sm font-bold text-[#2563EB] dark:text-blue-400">Legal</p>
            <h1 class="mt-3 text-4xl font-bold leading-tight tracking-tight text-[#111827] dark:text-slate-100 sm:text-5xl">Terms of Use</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-[#4B5563] dark:text-slate-300 sm:text-lg sm:leading-8">
                The rules for using Recall, including accounts, your notes, AI output, and service availability.
            </p>
            <p class="mt-4 text-sm text-[#64748B] dark:text-slate-400">Last updated: December 23, 2026</p>
        </div>
    </section>

    <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-8 sm:py-16">
        <article class="max-w-3xl">
            <div class="rounded-2xl border border-[#BFDBFE] bg-[#EFF6FF] p-6 dark:border-blue-500/30 dark:bg-blue-500/10 sm:p-7">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#1D4ED8] dark:text-blue-300">The short version</h2>
                <ul class="mt-4 list-disc space-y-2 pl-5 text-sm leading-6 text-[#1E3A8A] marker:text-[#2563EB] dark:text-blue-100 dark:marker:text-blue-400">
                    <li>Recall is an early-stage study tool provided as is and as available.</li>
                    <li>AI summaries, explanations, and quizzes can be wrong. Check them against your source material.</li>
                    <li>Your notes belong to you. Keep your own copies of anything important.</li>
                </ul>
            </div>

            <div class="mt-10 space-y-10 text-base leading-7 text-[#374151] dark:text-slate-300">
                <section aria-labelledby="agreement">
                    <h2 id="agreement" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Agreement to these terms</h2>
                    <p class="mt-3">
                        These Terms of Use (“Terms”) govern your use of Recall (the “Service”), operated by the developer of Recall (“Recall,” “we,” “us,” or “our”). By creating an account or using the Service, you agree to these Terms and acknowledge our
                        <a href="{{ route('privacy') }}" class="font-semibold text-[#2563EB] underline decoration-[#93C5FD] underline-offset-4 transition hover:text-[#1D4ED8] hover:decoration-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-blue-400 dark:decoration-blue-500/50 dark:hover:text-blue-300 dark:hover:decoration-blue-400 motion-reduce:transition-none">Privacy Policy</a>.
                        If you do not agree, do not use Recall.
                    </p>
                </section>

                <section aria-labelledby="eligibility-and-accounts">
                    <h2 id="eligibility-and-accounts" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Eligibility and accounts</h2>
                    <p class="mt-3">
                        Recall is not intended for children under 13, and you must not create an account if you are under 13. If you are under the age of majority where you live, use Recall only with permission from a parent or guardian.
                    </p>
                    <p class="mt-3">
                        You agree to provide accurate account information, keep your password confidential, and take responsibility for activity under your account. If you believe your account has been compromised, contact us through the GitHub repository below. We may suspend or terminate accounts that violate these Terms.
                    </p>
                </section>

                <section aria-labelledby="your-content">
                    <h2 id="your-content" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Your content and permission</h2>
                    <p class="mt-3">
                        You keep ownership of the notes, files, and other content you create or upload to Recall. To operate the Service, you give us a limited, non-exclusive, royalty-free permission to host, store, copy, extract text from, display, and process your content, and to send relevant excerpts and prompts to service providers such as Groq, only as needed to provide features you request.
                    </p>
                    <p class="mt-3">
                        You confirm that you have the rights needed to upload and use your content with Recall. Do not upload content you do not have permission to use, or highly sensitive information you would not want processed by us or an AI provider. This permission ends when you delete your content or account, except for limited copies in backups or logs or where retention is required by law.
                    </p>
                </section>

                <section aria-labelledby="ai-features-and-accuracy">
                    <h2 id="ai-features-and-accuracy" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">AI features and accuracy</h2>
                    <p class="mt-3">
                        Some features use Groq through its API. AI-generated summaries, explanations, quiz questions, and answer feedback can be inaccurate, incomplete, or inconsistent, even when your notes are correct. They are study aids, not guaranteed facts or professional advice. Verify output against your source material and take responsibility for how you use it.
                    </p>
                    <p class="mt-3">
                        Do not submit highly sensitive information to AI features. We may change AI providers or models, apply limits, or disable AI features if they are unavailable. AI requests are processed as described in our Privacy Policy.
                    </p>
                </section>

                <section aria-labelledby="acceptable-use">
                    <h2 id="acceptable-use" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Acceptable use</h2>
                    <p class="mt-3">You agree to use Recall lawfully and not to:</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-[#2563EB] dark:marker:text-blue-400">
                        <li>violate any law or infringe the rights of others;</li>
                        <li>upload unlawful, malicious, deceptive, or privacy-violating content;</li>
                        <li>access another user’s account or data, or probe or breach the Service’s security;</li>
                        <li>interfere with the Service, bypass quotas or rate limits, overload it, scrape it, or send automated harmful requests;</li>
                        <li>distribute malware or use the Service to attack or harm others; or</li>
                        <li>misuse AI features or violate terms that apply to the AI provider.</li>
                    </ul>
                    <p class="mt-4">We may remove content or suspend or terminate accounts that violate these Terms or create a risk of harm or legal exposure.</p>
                </section>

                <section aria-labelledby="availability-and-changes">
                    <h2 id="availability-and-changes" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Availability and changes to the service</h2>
                    <p class="mt-3">
                        Recall is under active development and is provided on an “as is” and “as available” basis. We may change, add, limit, or discontinue features at any time. We do not guarantee availability, uptime, or data preservation. Features may be limited by AI provider quotas or outages.
                    </p>
                    <p class="mt-3">Keep your own copies of important notes and study materials. We may not be able to recover data that is lost.</p>
                </section>

                <section aria-labelledby="fees">
                    <h2 id="fees" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Fees</h2>
                    <p class="mt-3">
                        Recall is currently free to use, and we do not collect payment information. If paid plans or features are introduced, we will show the pricing and terms before you are charged, and you can choose whether to use them.
                    </p>
                </section>

                <section aria-labelledby="termination">
                    <h2 id="termination" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Termination</h2>
                    <p class="mt-3">
                        You may stop using Recall at any time. We may suspend or terminate your access if you violate these Terms, create a risk of harm, or if required by law. Recall does not yet offer self-service account deletion; to request deletion, contact the developer through the GitHub repository below. After termination, data is handled as described in our Privacy Policy.
                    </p>
                </section>

                <section aria-labelledby="disclaimers">
                    <h2 id="disclaimers" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Disclaimers</h2>
                    <p class="mt-3">
                        To the fullest extent permitted by law, Recall is provided without warranties of any kind, whether express or implied, including warranties of merchantability, fitness for a particular purpose, non-infringement, accuracy, uninterrupted or error-free operation, and data preservation. We do not guarantee grades, exam results, academic outcomes, or that AI output is accurate or complete.
                    </p>
                </section>

                <section aria-labelledby="limitation-of-liability">
                    <h2 id="limitation-of-liability" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Limitation of liability</h2>
                    <p class="mt-3">
                        To the fullest extent permitted by law, Recall and its developer will not be liable for any indirect, incidental, special, consequential, exemplary, or punitive damages, or for any loss of data, notes, profits, goodwill, opportunities, grades, or academic standing, arising out of or related to your use of or inability to use Recall, even if advised of the possibility.
                    </p>
                    <p class="mt-3">
                        Nothing in these Terms limits or excludes liability that cannot be limited or excluded under applicable law. Some jurisdictions do not allow certain exclusions or limitations, so some of the above may not apply to you.
                    </p>
                </section>

                <section aria-labelledby="changes-to-these-terms">
                    <h2 id="changes-to-these-terms" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Changes to these terms</h2>
                    <p class="mt-3">
                        We may update these Terms from time to time. We will post the new version here and update the “Last updated” date. If changes are material, we will make reasonable efforts to notify registered users, such as posting a notice in the app before they take effect. By continuing to use Recall after updated Terms take effect, you agree to them. If you do not agree, stop using Recall.
                    </p>
                </section>

                <section aria-labelledby="contact" class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-6 dark:border-white/10 dark:bg-[#111827] sm:p-7">
                    <h2 id="contact" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100">Contact</h2>
                    <p class="mt-3 text-[#4B5563] dark:text-slate-300">
                        Questions about these Terms? Contact the developer through the
                        <a href="https://github.com/tonyyyzxc/Recall" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#2563EB] underline decoration-[#93C5FD] underline-offset-4 transition hover:text-[#1D4ED8] hover:decoration-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-blue-400 dark:decoration-blue-500/50 dark:hover:text-blue-300 dark:hover:decoration-blue-400 motion-reduce:transition-none">Recall GitHub repository</a>.
                        Please do not post passwords, note contents, or other sensitive personal information in a public issue. If you have a concern about Recall, please contact us first so we can try to resolve it.
                    </p>
                </section>
            </div>
        </article>
    </div>
@endsection
