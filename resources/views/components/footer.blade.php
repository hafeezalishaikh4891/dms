{{--
    Footer Component — UITU DMS
    Inherits design tokens from layouts/app.blade.php
    Used on all pages (authenticated & public)
--}}

<style>
    /* ── Footer ── */
    .site-footer {
        background: var(--navy);
        border-top: 2px solid var(--accent);
        padding: 1rem 1.5rem;
        margin-top: auto;
    }

    .site-footer .footer-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.625rem;
    }

    /* Left — copyright */
    .footer-copy {
        font-size: 0.775rem;
        color: rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        gap: 0.375rem;
        flex-wrap: wrap;
    }
    .footer-copy strong {
        color: rgba(255, 255, 255, 0.75);
        font-weight: 600;
    }
    .footer-copy .heart {
        color: #e05c6b;
        font-size: 0.75rem;
    }
    .footer-copy .author {
        color: var(--accent);
        font-weight: 600;
    }

    /* Right — links */
    .footer-links {
        display: flex;
        align-items: center;
        gap: 0.125rem;
        flex-wrap: wrap;
    }
    .footer-links a {
        font-size: 0.775rem;
        color: rgba(255, 255, 255, 0.4);
        text-decoration: none;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        transition: color 0.15s, background 0.15s;
        font-weight: 500;
    }
    .footer-links a:hover {
        color: var(--accent);
        background: rgba(200, 169, 74, 0.1);
    }
    .footer-links .sep {
        color: rgba(255, 255, 255, 0.15);
        font-size: 0.7rem;
        user-select: none;
    }
    .footer-badge {
        font-size: 0.675rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: rgba(255, 255, 255, 0.25);
        padding: 0.2rem 0.5rem;
    }

    @media (max-width: 575px) {
        .site-footer .footer-inner {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.5rem;
        }
    }
</style>

<footer class="site-footer">
    <div class="footer-inner">

        {{-- Left: Copyright & credit --}}
        <div class="footer-copy">
            <span>&copy; {{ date('Y') }}&nbsp;&nbsp;<strong>UIT UNIVERSITY</strong>. All rights reserved.</span>
            <span class="sep">·</span>
            <span>
                Made with <i class="bi bi-suit-heart-fill heart"></i> by
                <span class="author">&nbsp;&nbsp;IT Department</span>
            </span>
        </div>

        {{-- Right: Links --}}
        <nav class="footer-links" aria-label="Footer navigation">
            <a href="{{ route('about-developer') }}">About Developer</a>
            <span class="sep">|</span>
            <a href="{{ url('/privacy') }}">Privacy Policy</a>
            <span class="sep">|</span>
            <span class="footer-badge">Professional Grade</span>
        </nav>

    </div>
</footer>