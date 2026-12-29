<style>
    /* INFO GRAFIK */
    .info-grafik-layout {
        display: flex;
    }

    .info-grafik {
        flex: 20%;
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

        /* INFO GRAFIK */
        .info-grafik {
            font-size: 8px;
        }
    }
</style>