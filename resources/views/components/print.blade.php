<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            margin: 20px;
            margin-top: 10px;
        }

        .letter-content {
            padding: 20px;
            padding-top: 0px;
        }

        .divider-text {
            font-weight: bold;
            font-size: 14pt;
        }

        hr {
            border: 1px solid #000;
        }

        .grid {
            display: grid;
            width: 100%;
            grid-template-columns: 15% 70% 15%
        }

        .kopSurat {
            text-align: center;
            font-size: 16px;
        }

        .kopSurat .small {
            font-size: 12px;
        }

        .kopSurat .bold {
            font-weight: 900;
            font-family: Arial, Helvetica, sans-serif !important;
        }

        .gambar-kopsurat img {
            width: 100%;
        }

        .kodepos {
            font-size: 12px;
            text-align: right;
            position: relative;
        }

        .kodepos p {
            position: absolute;
            transform: translate(-50%, -50%);
            top: 90%;
            left: 50%;
            width: 100%;
        }

        ol {
            margin-left: 40px
        }

        .keterangan-surat ul {
            list-style: none;
            padding: 0;
        }

        .keterangan-surat li {
            display: flex;
        }

        .tujuan {
            margin-top: 20px
        }

        .tujuan ul {
            list-style: none;
            padding: 0;
        }

        .tujuan li {
            display: flex;
        }

        .label {
            width: 100px;
        }

        .content {
            flex: 1;
            margin-left: 5px;
        }

        .tempat-tanggal {
            margin-top: 10px;
            text-align: right
        }

        .grid-nomor {
            margin-top: 10px;
            display: grid;
            grid-template-columns: 61% 39%;
        }

        .isi {
            margin-top: 30px;
        }
        .isi p{
            margin: 10px 0px;
        }

        .ttd {
            margin-top: 20px;
            font-family: Arial, Helvetica, sans-serif;
            float: right;
            text-align: left;
        }
        .tembusan {
            margin-top: 250px;
            font-family: Arial, Helvetica, sans-serif;
            float: left;
            text-align: left;
        }

        .ttd .title {
            font-weight: bolder;
        }

        @media print {
            /* Sembunyikan URL dan parameter yang muncul di bagian bawah halaman */
            @page {
                margin: 0;
            }

            body {
                margin: 1.54cm;
            }

            /* Sembunyikan elemen yang tidak ingin dicetak */
            .no-print {
                display: none;
            }

            /* Sembunyikan URL yang muncul di browser */
            .print-hide-url {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="letter-content">
        <div class="grid">
            <div class="gambar-kopsurat">
                <img src="{{ url('storage/school_logos/Als8GN5XG7An9Sx2byRPu61Fb3KxzsQVOqgEMOiV.png') }}" alt="">
            </div>
            <div class="kopSurat">
                <b>
                    <p>PEMERINTAH PROVENSI JAWA TIMUR <br> DINAS PENDIDIKAN <br> <span class="bold">SMK NEGERI 1
                            SUMENEP</span></p>
                </b>
                <p class="small">Jln. Trunojoyo No 298 Patean Sumenep 69451</p>
                <p class="small">WebSite : https://smk1sumenep.sch.id Email : info@smk1smn.sch.id</p>
                <p class="small">Telp. (0328) 664107, Fax. (0328) 673517</p>
            </div>
        </div>
        <br>
        <hr>
        <br>

        
    </div>

    <!-- Sembunyikan URL yang muncul di browser -->
    <div class="print-hide-url"></div>
</body>

</html>