<style>
    /* UPLOAD DOKUMEN */
    .ajax-upload-dragdrop {
        border: 1px solid #ddd;
        padding: 2px;
        background-color: #f9f9f9;
        display: flex;
        align-items: center;
        width: 100% !important;
        /* Override gaya inline */
    }

    .ajax-file-upload {
        display: inline-block;
        color: #fff;
        background-color: #337ab7;
        border-color: #2e6da4;
        padding: 4px 8px;
        margin: 5px;
        font-size: 12px;
        text-align: center;
        vertical-align: middle;
        cursor: pointer;
    }

    .ajax-file-upload:hover {
        background-color: #286090;
        border-color: #204d74;
    }

    .ajax-file-upload-statusbar {
        margin-top: 10px;
        width: 100% !important;
        /* Override gaya inline */
        display: flex;
        align-items: center;
    }

    .ajax-file-upload-filename {
        flex-grow: 1;
        flex: 80%;
        margin: 0 10px;
        font-size: 12px;
    }

    .ajax-file-upload-red {
        display: inline-block;
        color: #fff;
        background-color: #d9534f;
        border-color: #d43f3a;
        padding: 4px 8px;
        font-size: 12px;
        text-align: center;
        vertical-align: middle;
        cursor: pointer;
        margin-left: 5px;
    }

    .ajax-file-upload-red:hover {
        background-color: #c9302c;
        border-color: #ac2925;
    }

    .ajax-file-upload-progress {
        width: 100%;
        height: 20px;
        background-color: #f5f5f5;
        overflow: hidden;
    }

    .ajax-file-upload-bar {
        width: 0;
        height: 100%;
        background-color: #5cb85c;
        color: #fff;
        text-align: center;
    }

    .action-head {
        display: flex;
        align-items: center;
    }

    .filter-action {
        flex: 35%;
        width: 100%;
    }

    /* INFO GRAFIK */
    .info-grafik-layout {
        display: flex;
    }

    .info-grafik {
        flex: 20%;
    }

    @media only screen and (max-width: 768px) {
        .action-head {
            display: block;
        }

        .filter-action {
            display: block;
            margin: 10px 0px;
        }

        #tableIDX_filter {
            display: block;
            margin: 10px;
        }

        #tableIDX_filter label {
            display: block;
        }

          /* INFO GRAFIK */
          .info-grafik {
            font-size: 8px;
        }
    }
</style>