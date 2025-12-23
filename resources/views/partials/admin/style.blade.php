<style>
    body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* Transitions */
    .view-section { display: none; opacity: 0; transition: opacity 0.3s ease-in-out; }
    .view-section.active { display: block; opacity: 1; }
    
    .modal { opacity: 0; pointer-events: none; transition: all 0.2s ease; transform: scale(0.95); }
    .modal.active { opacity: 1; pointer-events: auto; transform: scale(1); }

    /* Input Styling - BRIGHT THEME */
    .input-bright {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        transition: all 0.2s;
    }
    .input-bright:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    .input-bright::placeholder {
        color: #94a3b8;
    }

    /* Toast Animation */
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    .toast { animation: slideIn 0.3s forwards; }

    /* QR Scan Animation */
    .scan-line {
        animation: scan 2s infinite linear;
        background: linear-gradient(to right, transparent, #3b82f6, transparent);
    }
    @keyframes scan {
        0% { top: 0%; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }
</style>