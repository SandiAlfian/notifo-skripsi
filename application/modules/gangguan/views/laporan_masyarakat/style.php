<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    .detail-label {
        font-weight: 600;
        color: #555;
    }

    .detail-value {
        margin-bottom: 15px;
        padding-left: 10px;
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

    /* Gaya untuk akurasi circle */
    .accuracy-circle {
        stroke: #0056b3;
        stroke-width: 1;
        fill: #0056b3;
        fill-opacity: 0.15;
        pointer-events: none;
    }

    /* .numInputWrapper span{
        display: none;
    } */

    .button-export {
        background-color: #15DB81 !important;
        background-image: none !important;
        color: #FFF !important;
        border: none !important;
        font-size: 12px !important;
    }

    .button-pdf {
        background-color: #dA3E16 !important;
        background-image: none !important;
        color: #FFF !important;
        border: none !important;
        font-size: 12px !important;
    }

    .action-head {
        display: flex;
        align-items: center;
    }

    .filter-action {
        flex: 35%;
        width: 100%;
    }

    @media only screen and (max-width: 768px) {
        .action-head {
            display: block;
        }

        .filter-action {
            display: block;
            margin: 10px 0px;
        }

        #tableID_filter {
            display: block;
            margin: 10px;
        }

        #tableID_filter label {
            display: block;
        }
    }
</style>