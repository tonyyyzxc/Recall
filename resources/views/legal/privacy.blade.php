@extends('layouts.legal')

@section('title', 'Privacy Policy')
@section('meta_description', 'How Recall collects, uses, stores, and protects your account data, notes, and AI requests.')

@section('content')
    <section class="border-b border-[#E2E8F0] bg-[#F8FAFC] dark:border-white/10 dark:bg-[#111827]">
        <div class="mx-auto max-w-[1200px] px-5 py-14 sm:px-8 sm:py-20">
            <p class="text-sm font-bold text-[#2563EB] dark:text-blue-400">Legal</p>
            <h1 class="mt-3 text-4xl font-bold leading-tight tracking-tight text-[#111827] dark:text-slate-100 sm:text-5xl">Privacy Policy</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-[#4B5563] dark:text-slate-300 sm:text-lg sm:leading-8">
                What Recall stores, why it stores it, and how your notes are handled when you use AI features.
            </p>
            <p class="mt-4 text-sm text-[#64748B] dark:text-slate-400">Last updated: December 26, 2026</p>
        </div>
    </section>

    <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-8 sm:py-16">
        <article class="max-w-3xl">
            <div class="rounded-2xl border border-[#BFDBFE] bg-[#EFF6FF] p-6 dark:border-blue-500/30 dark:bg-blue-500/10 sm:p-7">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#1D4ED8] dark:text-blue-300">The short version</h2>
                <ul class="mt-4 list-disc space-y-2 pl-5 text-sm leading-6 text-[#1E3A8A] marker:text-[#2563EB] dark:text-blue-100 dark:marker:text-blue-400">
                    <li>Recall stores the account details, study material, and progress needed to run the app.</li>
                    <li>When you use an AI feature, the relevant prompt and note excerpts are sent to Groq to generate a response.</li>
                    <li>Ask Recall chat history is saved to your account until you clear it.</li>
                    <li>You can delete individual subjects, topics, notes, and quizzes from inside the app.</li>
                    <li>Recall does not currently use advertising or third-party analytics trackers, and it does not sell your personal information.</li>
                </ul>
            </div>

            <div class="mt-10 space-y-10 text-base leading-7 text-[#374151] dark:text-slate-300">
                <section aria-labelledby="what-recall-is">
                    <h2 id="what-recall-is" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">What Recall is</h2>
                    <p class="mt-3">
                        Recall is a study app that turns your notes into short summaries, key ideas, explanations, and active-recall quizzes, and helps you track your review progress. This policy applies to the Recall website and web app. It does not cover third-party sites or services, including GitHub and Groq, which have their own privacy policies. See also our
                        <a href="{{ route('terms') }}" class="font-semibold text-[#2563EB] underline decoration-[#93C5FD] underline-offset-4 transition hover:text-[#1D4ED8] hover:decoration-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-blue-400 dark:decoration-blue-500/50 dark:hover:text-blue-300 dark:hover:decoration-blue-400 motion-reduce:transition-none">Terms of Use</a>.
                    </p>
                </section>

                <section aria-labelledby="information-we-collect">
                    <h2 id="information-we-collect" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Information we collect</h2>
                    <p class="mt-3"><strong class="font-semibold text-[#111827] dark:text-slate-100">Information you give us</strong></p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-[#2563EB] dark:marker:text-blue-400">
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Account details:</strong> your name, email address, and password. Passwords are stored as cryptographic hashes, not plain text.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Study content:</strong> subjects, topics, notes, uploaded files, extracted note text, generated summaries and explanations, quizzes, questions, and answers. Uploaded files and extracted text are tied to your account.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">AI requests:</strong> questions or instructions you submit to AI features, together with the note excerpts, file names, topic names, or quiz details selected to answer them.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Ask Recall chat history:</strong> questions you send to the global Ask Recall chat and the replies returned. They are saved to your account so the chat survives signing out or session expiry, and you can clear them from the chat panel at any time.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Messages:</strong> if you contact the developer, we receive whatever you choose to share. Public GitHub issues are visible to anyone.</li>
                    </ul>

                    <p class="mt-6"><strong class="font-semibold text-[#111827] dark:text-slate-100">Information collected automatically</strong></p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-[#2563EB] dark:marker:text-blue-400">
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Session and security data:</strong> cookies and tokens needed to keep you signed in, remember your session, and protect forms against cross-site request forgery.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Browser storage:</strong> local storage for your theme preference and session storage for whether the Ask Recall panel is open.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Technical logs:</strong> standard server and application logs, such as IP address, browser type, requested pages, timestamps, and error details, used to operate, secure, and debug the service.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Font request data:</strong> pages load fonts from Google Fonts and Fontshare, which may receive standard request information such as your IP address and browser details.</li>
                    </ul>
                    <p class="mt-4">Recall does not currently include third-party analytics, advertising pixels, or tracking scripts.</p>
                </section>

                <section aria-labelledby="how-we-use-information">
                    <h2 id="how-we-use-information" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">How we use information</h2>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-[#2563EB] dark:marker:text-blue-400">
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">To provide Recall:</strong> create and authenticate accounts, store and organize notes, extract text from your notes, generate AI study aids, check answers, and track mastery and progress.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">To run AI features:</strong> send the relevant prompt and note excerpts to Groq when you choose an AI action.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">To keep Recall secure:</strong> detect misuse, prevent abuse, troubleshoot errors, and maintain service integrity.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">To respond to you:</strong> answer questions and handle privacy requests.</li>
                    </ul>
                    <p class="mt-4">We do not sell your personal information. We do not use your notes for advertising, and we do not use your notes to train our own AI models.</p>
                </section>

                <section aria-labelledby="ai-features-and-groq">
                    <h2 id="ai-features-and-groq" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">AI features and Groq</h2>
                    <p class="mt-3">AI features run only when you choose them, such as Ask Recall, note actions, topic explanations, quiz generation, or near-miss answer checks.</p>
                    <p class="mt-3">
                        To generate a response, Recall sends the relevant request to Groq through its API from our server. That request can include your prompt, extracted note excerpts, file and topic names, and quiz question, correct answer, and the answer you submitted. It does not include your email address or password.
                    </p>
                    <p class="mt-3">
                        Groq returns text that Recall may store with your notes, quiz results, or Ask Recall chat history. Groq processes these requests under its own terms and privacy policy, and requests may be processed in a country other than yours.
                    </p>
                    <p class="mt-3">
                        AI output can be wrong, incomplete, or out of date. Review it against your source material before relying on it. Avoid uploading highly sensitive personal information or sending it to AI features.
                    </p>
                </section>

                <section aria-labelledby="when-we-share-information">
                    <h2 id="when-we-share-information" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">When we share information</h2>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-[#2563EB] dark:marker:text-blue-400">
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Service providers:</strong> we use hosting and database infrastructure to run Recall, Groq to process AI requests, and Google Fonts and Fontshare to deliver fonts. These providers receive only what is needed for their role.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Legal and safety reasons:</strong> we may disclose information if required by law or legal process, or when necessary to protect the rights, safety, or security of users, the public, or Recall.</li>
                        <li><strong class="font-semibold text-[#111827] dark:text-slate-100">Other users:</strong> Recall has no public sharing or social features. Your subjects, notes, quizzes, and progress are private to your account inside the app. Anything you post in a public GitHub issue is visible to anyone.</li>
                    </ul>
                    <p class="mt-4">We do not sell personal information or share it for cross-context behavioral advertising.</p>
                </section>

                <section aria-labelledby="storage-and-security">
                    <h2 id="storage-and-security" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Storage, security, and location</h2>
                    <p class="mt-3">Your data is stored in the application storage and database used to run Recall.</p>
                    <p class="mt-3">
                        We hash passwords and enforce account ownership checks on your content. No service is completely secure, however. Note content is stored as plain text in the application database and is not end-to-end encrypted, and excerpts sent to Groq are processed by that provider. Please do not upload data you would not want processed this way.
                    </p>
                    <p class="mt-3">Your data may be processed in countries other than where you live, including where our service providers operate.</p>
                </section>

                <section aria-labelledby="retention-and-deletion">
                    <h2 id="retention-and-deletion" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Retention and deletion</h2>
                    <p class="mt-3">We keep account data and study content while your account is active and as needed to operate the service. You can delete individual subjects, topics, notes, and quizzes from the app after confirming; deleting a subject also removes its notes' stored files, and clearing Ask Recall chat removes its saved history.</p>
                    <p class="mt-3">
                        Recall does not yet offer self-service account deletion. To request deletion of your account or other data, contact the developer through the GitHub repository below. We may ask you to verify that you own the account before acting on a request.
                    </p>
                    <p class="mt-3">
                        After deletion, data is removed from active systems, though residual copies may remain in routine backups or logs for a limited period or where retention is required by law. You can clear cookies and browser storage yourself at any time; doing so will sign you out.
                    </p>
                </section>

                <section aria-labelledby="your-rights-and-choices">
                    <h2 id="your-rights-and-choices" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Your rights and choices</h2>
                    <p class="mt-3">
                        Depending on where you live, you may have rights to access, correct, delete, export, restrict, or object to the processing of your personal information, and to withdraw consent. To make a request, contact the developer through the GitHub repository below; we may need to verify account ownership first.
                    </p>
                    <p class="mt-3">If you believe your data is handled unlawfully, you may also have the right to complain to your local data protection authority.</p>
                </section>

                <section aria-labelledby="children">
                    <h2 id="children" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Children</h2>
                    <p class="mt-3">
                        Recall is not directed to children under 13, and you should not create an account if you are under 13. If you are under the age of majority where you live, use Recall only with permission from a parent or guardian. If you believe a child under 13 has created an account, contact us so we can delete it.
                    </p>
                </section>

                <section aria-labelledby="changes-to-this-policy">
                    <h2 id="changes-to-this-policy" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100 sm:text-2xl">Changes to this policy</h2>
                    <p class="mt-3">
                        We may update this policy as Recall changes. We will post the new version here and update the “Last updated” date. If changes are material, we will make reasonable efforts to notify registered users, such as posting a notice in the app before the changes take effect. Please review this page periodically.
                    </p>
                </section>

                <section aria-labelledby="contact" class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-6 dark:border-white/10 dark:bg-[#111827] sm:p-7">
                    <h2 id="contact" class="text-xl font-bold tracking-tight text-[#111827] dark:text-slate-100">Contact</h2>
                    <p class="mt-3 text-[#4B5563] dark:text-slate-300">
                        Questions or requests about this policy? Contact the developer through the
                        <a href="https://github.com/tonyyyzxc/Recall" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#2563EB] underline decoration-[#93C5FD] underline-offset-4 transition hover:text-[#1D4ED8] hover:decoration-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-blue-400 dark:decoration-blue-500/50 dark:hover:text-blue-300 dark:hover:decoration-blue-400 motion-reduce:transition-none">Recall GitHub repository</a>.
                        Please do not post passwords, note contents, or other sensitive personal information in a public issue; if you need to share details privately, first ask how to do so.
                    </p>
                </section>
            </div>
        </article>
    </div>
@endsection
