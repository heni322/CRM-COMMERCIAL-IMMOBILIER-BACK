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
            font-size: 13px;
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
{{-- @php
        use Rmunate\Utilities\SpellNumber;
        $amount = number_format($documentHeader['amount_total'], 2, ',', ' ');
        $letterAmount = SpellNumber::create($amount)->locale('fr')->toLetters();
    @endphp --}}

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
        <p style="font-size:13.5px;margin-left:3.5%;margin-top:-1.5%">
            Le prix de vente définitif des biens cités se détaille comme suit :
        </p>
        <div style="page-break-inside:avoid;margin-top:-3.5%;margin-left:3.8%">
            <p style="font-size:13px;">
                - Prix du bien = {{number_format($property['price_unitaire_TTC'] ?? 0, 3, ',', ' ')}}
            </p>
            <p style="font-size:13px;">
                - Droits d’inscription à la C.P.F. 1 % du prix de vente cité plus haut+15 D = {{number_format($property['cpf'] ?? 0, 3, ',', ' ')}}
            </p>
            <p style="font-size:13px;">
                - Frais de lotissement par local et création de titre foncier privatif = {{number_format($property['lotiss_fees'] ?? 0, 3, ',', ' ')}}
            </p>
            <p style="font-size:13px;">
                - Droit d’enregistrement = {{number_format($property['registration_fees'] ?? 0, 3, ',', ' ')}}
            </p>
            <p style="font-size:13px;">
                - Frais d'Avocat = {{number_format($property['lawyer_fees'] ?? 0, 3, ',', ' ')}}
            </p>
            <p style="font-size:13px;">
                - Frais de dossier = {{number_format($property['folder_fees'] ?? 0, 3, ',', ' ')}}
            </p>
        </div>
        <div>
            <p style="font-size:13px;margin-left:3.5%">
                Prix Total : {{$amount_total}} DINARS ({{$amount_total_letter}} D)
            </p>
        </div>
        @elseif ($field['type'] == 'echeances')
        @if(count($field['data']))
        <div style="margin-left:3.8%;margin-top:-2.5%">
            <p style="font-size:13px;">
                - Paiement:
            </p>
            @foreach ($field['data'] as $data )
            <p style="font-size:13px;margin-top:-1%;margin-left:5%">
                - {{$data['amount']}} D à payer avant le {{$data['date_echeance']}}
            </p>
            @endforeach
        </div>
        @endif
        @endif
    </div>
    @endforeach
    @endforeach


</body>

</html>