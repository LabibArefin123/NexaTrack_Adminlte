<footer class="main-footer">
    <div class="footer-left">
        © {{ date('Y') }}
        <a href="#" class="footer-link"><strong>NexaTrack.</strong></a>
        All rights reserved.
    </div>
    <div class="footer-right">
        Design and Developed by
        <a href="https://totalofftec.com" target="_blank" class="footer-link">
            <strong>TOTALOFFTEC</strong>
        </a>
    </div>
</footer>

<style>
    .main-footer {
        background-color: #f8f9fa;
        padding: 15px 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);

        display: flex;
        justify-content: space-between;
        /* left and right */
        align-items: center;
        flex-wrap: wrap;
        /* allows stacking on mobile */
    }

    .footer-left,
    .footer-right {
        font-size: 0.95rem;
        color: #333;
        margin: 5px 0;
        /* spacing on mobile */
    }

    .footer-link {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: #ff9900;
    }

    /* Responsive: Mobile stacking */
    @media (max-width: 576px) {
        .main-footer {
            flex-direction: column;
            text-align: center;
            gap: 5px;
        }
    }
</style>
