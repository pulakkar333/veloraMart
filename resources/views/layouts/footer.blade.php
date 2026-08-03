<style>
    /* ===== PREMIUM BLACK FOOTER ===== */
    .c-footer {
        background-color: #0b0b0b !important;
        color: #b0b0b0 !important;
        border-top: 1px solid #1a1a1a !important;
        padding: 1rem 1.5rem !important;
        font-family: 'Poppins', sans-serif;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.8);
    }

    .c-footer a {
        color: #28a745 !important;
        text-decoration: none !important;
        transition: color 0.25s ease;
    }

    .c-footer a:hover {
        color: #ffffff !important;
        text-decoration: underline !important;
    }

    .c-footer .version-badge {
        background-color: #1a1a1a;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #28a745;
        border: 1px solid #28a745;
        letter-spacing: 0.5px;
    }

    .c-footer .version-badge strong {
        color: #ffffff;
        font-weight: 700;
    }

    /* Left & right sections */
    .c-footer .footer-left,
    .c-footer .footer-right {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Responsive tweak */
    @media (max-width: 576px) {
        .c-footer {
            flex-direction: column;
            text-align: center;
            gap: 0.5rem;
        }
        .c-footer .footer-left,
        .c-footer .footer-right {
            justify-content: center;
            width: 100%;
        }
    }
</style>

<footer class="c-footer">
    {{-- Uncomment and style this if you want to show copyright --}}
    <div class="footer-left">
        VELORA POS © {{ date('Y') }} || Developed by
        <strong>
            <a target="_blank" href="https://velora-technologies.infinityfree.me/">Velora Technologies</a>
        </strong>
    </div>

    <div class="footer-right mfs-auto d-md-down-none">
        Version <span class="version-badge"><strong>1.1</strong></span>
    </div>
</footer>
