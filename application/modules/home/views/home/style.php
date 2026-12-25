<!-- Bootstrap 5 & SweetAlert2 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- CSS Select2 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<!-- Select2 Theme for Bootstrap 5 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-5-theme/1.3.0/select2-bootstrap-5-theme.min.css" rel="stylesheet" />


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.3.0/css/font-awesome.min.css">


<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

<!-- jQuery CDN Resmi via Google -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    body,
    p,
    b,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    a {
        font-family: 'Poppins', sans-serif !important;
    }

    :root {
        --pln-blue: #0056b3;
        --pln-yellow: #FFD700;
        --pln-dark: #1a2a3a;
        --pln-light: #f8f9fa;
    }

    body {
        background-color: #000033;
        background-image:
            radial-gradient(circle at 10% 20%, rgba(0, 86, 179, 0.2) 0%, transparent 20%),
            radial-gradient(circle at 90% 30%, rgba(0, 86, 179, 0.2) 0%, transparent 20%),
            radial-gradient(circle at 50% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 20%);
        animation: electricPulse 15s infinite alternate;
    }

    @keyframes electricPulse {
        0% {
            background-color: var(--pln-blue);
        }

        50% {
            background-color: #001146;
        }

        100% {
            background-color: var(--pln-blue);
        }
    }

    .gradient-bg {
        background: linear-gradient(135deg, var(--pln-blue) 0%, #003366 100%);
        color: white;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card-header {
        background-color: var(--pln-blue);
        color: white;
        font-weight: 600;
        border-bottom: none;
    }

    .btn-pln {
        background-color: var(--pln-blue);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-pln:hover {
        background-color: #004494;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-pln-secondary {
        background-color: var(--pln-light);
        color: var(--pln-dark);
        border: 1px solid #dee2e6;
    }

    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        position: relative;
    }

    .step-indicator::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        right: 0;
        height: 2px;
        background-color: #dee2e6;
        z-index: 1;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .step-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #dee2e6;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 8px;
        border: 2px solid white;
    }

    .step.active .step-number {
        background-color: var(--pln-blue);
        color: white;
    }

    .step.completed .step-number {
        background-color: #28a745;
        color: white;
    }

    .step-label {
        font-size: 14px;
        color: #6c757d;
        font-weight: 500;
    }

    .step.active .step-label {
        color: var(--pln-blue);
        font-weight: 600;
    }

    .step.completed .step-label {
        color: #28a745;
    }

    #video,
    #photo-preview {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        background-color: #f8f9fa;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--pln-blue);
        box-shadow: 0 0 0 0.25rem rgba(0, 86, 179, 0.25);
    }

    .floating-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: none;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(0, 86, 179, 0.4);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(0, 86, 179, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(0, 86, 179, 0);
        }
    }

    /* Tambahkan CSS untuk map container */
    #map-container {
        height: 350px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 15px;
    }

    /* Gaya untuk marker PLN */
    .pln-marker {
        background-color: #0056b3;
        border: 3px solid white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: block;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        transition: all 0.3s;
    }

    .pln-marker:hover {
        transform: scale(1.2);
        z-index: 1000;
    }

    .pln-tooltip {
        background-color: #0056b3;
        color: white;
        font-size: 14px;
        font-weight: 600;
        padding: 14px 28px;
        border-radius: 6px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
    }

    /* Gaya untuk tooltip */
    .leaflet-tooltip.pln-tooltip {
        background-color: rgba(0, 86, 179, 0.9);
        border: none;
        border-radius: 4px;
        color: white;
        font-size: 14px;
        padding: 16px 30px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .leaflet-tooltip.pln-tooltip:before {
        border-top-color: rgba(0, 86, 179, 0.9);
    }

    .accuracy-circle {
        stroke: #0056b3;
        stroke-width: 1;
        fill: #0056b3;
        fill-opacity: 0.15;
        pointer-events: none;
    }
</style>