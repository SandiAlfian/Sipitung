<style>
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
        flex: 15%;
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

        .dt-buttons{
            margin-left: 10px;
            width: 58%;
        }
        .dt-button .button-export {
            display: block;
            margin: 10px;
        }

        .dt-button .button-pdf {
            display: block;
            margin: 10px;
        }

        #tableIDX_filter {
            display: block;
            margin: 10px;
        }

        #tableIDX_filter label{
            display: block;
        }
    }
</style>