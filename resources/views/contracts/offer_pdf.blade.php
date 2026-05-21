<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contrat</title>
    <style>
        @font-face {
            font-family: DejaVu Sans, 'Cambria', sans-serif !important;
            src: url('/fonts/Cambria.ttf') format('truetype');
        }

        body {
            font-family: DejaVu Sans, 'Cambria', sans-serif !important;
            src: url('/fonts/Cambria.ttf') format('truetype');
            font-size: 13px
        }

        footer {
            position: fixed;
            bottom: -43px;
            left: -31;
            right: -50px;
            height: 50px;
            text-align: center;
            font-size: 9px;
            color: rgb(68, 67, 67);

        }


        header {
            left: -32;
            right: -30;
            top: -90;
            position: fixed;

        }

        .lion {
            left: 40%;
            top: -88;
            position: fixed;
        }

        .page-number:after {
            content: counter(page);
        }


        .td-style {
            text-align: center;
            vertical-align: middle;
        }

        .td-style-left {
            text-align: left;
            vertical-align: middle;
        }

        table {
            page-break-inside: auto
        }

        * {
            widows: 1;
            orphans: 1;
        }




        .triangle-container {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .triangle {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-bottom: 100px solid rgb(134, 133, 133);
            border-left: 100px solid transproperty;
        }

        .text {
            position: absolute;
            top: 50%;
            left: 48%;
            transform: translate(10%, 25%);
            z-index: 1;
        }

        .text span {
            font-size: 9px;
            font-weight: bold;
            color: white;
            text-align: center;
        }

        input[type="checkbox"] {
            width: 16px;
            /* Adjust as needed */
            height: 16px;
            /* Adjust as needed */
            margin-right: 5px;
            /* Adjust as needed */
        }

        .vertical-text-left {
            transform: rotate(-180deg);
            position: absolute;
            right: -35;
            top: 35%;
        }

        .card {
            position: absolute;
            left: 84%;
            top: -40;
        }

        .name_card {
            position: absolute;
            right: 60%;
            top: -40;
            font-size: 12px;
            color: #032d87;
        }

        @page {
            margin-top: 90;
            margin-bottom: 90;
            margin-left: 30;
            margin-right: 30;
        }
    </style>
</head>

<body>
    <header>
        <table width="100%">
            <tr width="100%">
                <div>
                    <img width="100%" src="{{ resource_path('images/doc-header.png') }}" alt="">
                </div>
            </tr>

        </table>
    </header>
    @foreach ($data as $bloc)
    <div style="margin-bottom: 70px;"></div>

    @foreach ($bloc['fields'] as $field)
    <div>
        @if ($field['title'])
        <h4 style="{{ $field['style'] }}">{{ $field['title'] }}</h4>
        @endif
        @if ($field['type'] == 'text')
        <div style="{{ $field['style-pdf'] }}">
            {!! $field['data'] !!}
        </div>
        @elseif ($field['type'] == 'properties')
        @if(count($property))
        <div style="page-break-inside:avoid;margin-top:1.5%">
            <table border="1" cellspacing="0" cellpadding="0" style="width:100%;page-break-inside:avoid">
                <tbody>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                <strong>Prix HT</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                {{number_format($property['price_unitaire_HT'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                <strong>TVA</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                {{number_format($property['amount_TVA'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                <strong>Prix TTC</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                <strong>{{number_format($property['price_unitaire_TTC'] ?? 0, 3, ',', ' ')}}</strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                <strong>C.P.F</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                {{number_format($property['cpf'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                <strong>D. d'enregistrement</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                {{number_format($property['registration_fees'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                <strong>Frais de lotissement</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                {{number_format($property['lotiss_fees'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:13px;">
                                <strong>Frais de syndic</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                {{number_format($property['trustee_fees'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                <strong>Frais d'avocat</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                {{number_format($property['lawyer_fees'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:20%">
                            <p align="center" style="font-size:11px;">
                                <strong>Frais de dossier</strong>
                            </p>
                        </td>
                        <td style="width:20%">
                            <p align="center" style="font-size:12px;">
                                {{number_format($property['folder_fees'] ?? 0, 3, ',', ' ')}}
                            </p>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
        <table style="margin-top:3%">
            <tr>
                <td style="width:80%"></td>
                <td style="width:20%">
                    <table border="1" cellspacing="0" cellpadding="0" style="width:100%;page-break-inside:avoid;margin-left:270px;">
                        <tr>
                            <td style="width:20%">
                                <p align="center" style="font-size:12px;">
                                    <strong>TOTAL FRAIS</strong>
                                </p>
                            </td>
                            <td style="width:20%">
                                <p align="center" style="font-size:12px;color:#032d87">
                                    <strong>{{number_format($documentHeader['total_fees'] ?? 0, 3, ',', ' ')}}</strong>
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:20%">
                                <p align="center" style="font-size:12px;">
                                    <strong>TOTAL</strong>
                                </p>
                            </td>
                            <td style="width:20%">
                                <p align="center" style="font-size:12px;color:#032d87">
                                    <strong>{{number_format($documentHeader['amount_total'] ?? 0, 3, ',', ' ')}}</strong>
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        @endif
        @endif
    </div>
    @endforeach
    @endforeach


</body>

</html>
