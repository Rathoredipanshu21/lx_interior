<!-- Make sure FontAwesome is included in your main header -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- FLOATING CTA CONTAINER --- */
    .floating-cta-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        z-index: 9999;
    }

    /* --- COMMON CIRCULAR BUTTON STYLES --- */
    .cta-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        border-radius: 50%;
        text-decoration: none;
        color: #FFFFFF;
        font-size: 1.8rem;
        font-style: normal;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .cta-btn:hover {
        transform: translateY(-5px) scale(1.05);
    }

    .cta-btn .icon-wrap {
        font-style: normal;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* --- WHATSAPP SPECIFIC & GLOW --- */
    .cta-wa {
        background-color: #25D366;
        animation: glowing-wa 2s infinite;
    }
    
    .cta-wa:hover {
        box-shadow: 0 8px 25px rgba(37, 211, 102, 0.5);
        animation: none; /* Pause glow on hover */
    }

    @keyframes glowing-wa {
        0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.6); }
        70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }

    /* --- CALL SPECIFIC & GLOW --- */
    .cta-call {
        background-color: #96703C; /* LX Interior Gold */
        animation: glowing-call 2s infinite;
        animation-delay: 1s; /* Offset the animation timing from WhatsApp */
    }

    .cta-call:hover {
        box-shadow: 0 8px 25px rgba(150, 112, 60, 0.5);
        animation: none; /* Pause glow on hover */
    }

    @keyframes glowing-call {
        0% { box-shadow: 0 0 0 0 rgba(150, 112, 60, 0.6); }
        70% { box-shadow: 0 0 0 15px rgba(150, 112, 60, 0); }
        100% { box-shadow: 0 0 0 0 rgba(150, 112, 60, 0); }
    }

    /* --- RESPONSIVE ADJUSTMENTS --- */
    @media (max-width: 576px) {
        .floating-cta-container {
            bottom: 20px;
            right: 20px;
            gap: 15px;
        }
        .cta-btn {
            width: 55px;
            height: 55px;
            font-size: 1.5rem;
        }
    }
</style>

<div class="floating-cta-container">
    
    <!-- WhatsApp Button (Icon Only) -->
    <a href="https://wa.me/917666687070?text=Hello%20LX%20Interior,%20I%20would%20like%20to%20know%20more%20about%20your%20services." target="_blank" class="cta-btn cta-wa" aria-label="Chat on WhatsApp">
        <span class="icon-wrap"><span class="fa-brands fa-whatsapp"></span></span>
    </a>
    
    <!-- Direct Calling Button (Icon Only) -->
    <a href="tel:+917666687070" class="cta-btn cta-call" aria-label="Call Us">
        <span class="icon-wrap"><span class="fa-solid fa-phone"></span></span>
    </a>

</div>