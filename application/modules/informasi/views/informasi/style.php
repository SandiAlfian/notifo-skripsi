<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<style>
    .numInputWrapper span{
        display: none;
    }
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
        width: 25%;
    }

    @media only screen and (max-width: 768px) {
        .action-head {
            display: block;
        }

        .filter-action {
            display: block;
            width: 100%;
            margin: 10px 0px;
            padding: 20px;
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