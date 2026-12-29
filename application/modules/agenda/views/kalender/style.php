<style>
    .badge-event {
        padding: 8px;
        border-radius: 5px;
        color: white;
        font-size: 10px;
        width: 100% !important;
        text-align: left;
        cursor: pointer;
    }

    .gc-calendar table.calendar td .day-number {
        cursor: pointer !important;
    }


    .truncate-text {
        width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media only screen and (max-width: 768px) {
        .badge-event {
            padding: 4px;
            border-radius: 5px;
            font-size: 5px;
            color: white;
        }

        .truncate-text {
            width: 50px;
        }

        .gc-calendar-header span {
            flex: 50%;
            font-size: 14px !important;
        }

        .gc-calendar-header button {
            flex: 50%;
            font-size: 14px !important;
        }

        .gc-calendar table .dayname {
            font-size: 8px !important;
        }

        .gc-calendar table tbody .btn-gc-cell .daynumber {
            font-size: 8px !important;
        }

        .gc-calendar table tbody .daynumber {
            font-size: 8px !important;
        }

        .gc-calendar table.calendar td {
            font-size: 8px !important;
            height: 80px !important;
        }

        .gc-calendar table.calendar td .day-number {
            font-size: 10px !important;
        }

    }
</style>