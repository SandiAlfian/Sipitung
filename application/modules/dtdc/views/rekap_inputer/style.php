<style>
    /* Badge Medal Style */
    .badge-medal {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 50px;
        background-color: #3498db;
        color: white;
        font-size: 24px;
        font-weight: bold;
        line-height: 50px;
        text-align: center;
        border-radius: 50%;
    }

    /* Dots around the badge */
    .badge-medal::before,
    .badge-medal::after {
        content: '';
        position: absolute;
        width: 8px;
        height: 8px;
        background-color: black;
        border-radius: 50%;
    }

    .badge-medal::before {
        top: 5px;
        left: 22px;
    }

    .badge-medal::after {
        bottom: 5px;
        right: 22px;
    }

    /* Ribbon Styles */
    .badge-medal-ribbon-left,
    .badge-medal-ribbon-right {
        position: absolute;
        width: 15px;
        height: 40px;
        background-color: black;
    }

    .badge-medal-ribbon-left {
        top: -45px;
        left: 0;
        transform: rotate(-20deg);
    }

    .badge-medal-ribbon-right {
        top: -45px;
        right: 0;
        transform: rotate(20deg);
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
        width: 35% !important;
    }

    .filter-action {
        flex: 100%;
    }

    @media only screen and (max-width: 768px) {
        .action-head {
            width: 100% !important;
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