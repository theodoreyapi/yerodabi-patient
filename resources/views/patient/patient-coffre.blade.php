<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Patient - Coffre-fort Sécurisé | Yerodabi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Dreams Technologies">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('') }}assets/img/favicon.png">

    <!-- Apple Icon -->
    <link rel="apple-touch-icon" href="{{ URL::asset('') }}assets/img/apple-icon.png">

    <!-- Theme Config Js -->
    <script src="{{ URL::asset('') }}assets/js/theme-script.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/bootstrap.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Font Awosome Icon CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/fontawesome/css/all.min.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/select2/css/select2.min.css">

    <!-- Choices CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/choices.js/public/assets/styles/choices.min.css">

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/daterangepicker/daterangepicker.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/bootstrap-datetimepicker.min.css">

    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/simplebar/simplebar.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/dataTables.bootstrap5.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/style.css" id="app-style">

    <style>
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.2rem;
        }

        .service-summary {
            background: #f3f4f6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .service-summary h6 {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .service-summary p {
            font-size: 0.9rem;
            color: #6b7280;
        }

        .price-label {
            color: #2563eb;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .payment-method label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
        }

        .payment-method input[type="radio"] {
            accent-color: #2563eb;
            transform: scale(1.2);
        }

        .payment-method label:hover {
            background-color: #f9fafb;
        }

        .btn-pay {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-pay:hover {
            background-color: #1d4ed8;
        }

        .ssl-note {
            font-size: 0.85rem;
            color: #6b7280;
            text-align: center;
            margin-top: 10px;
        }
    </style>

</head>

<body>

    <!-- Begin Wrapper -->
    <div class="main-wrapper">

        @include('admin.layouts.header')

        @include('patient.layouts.menu-patient')

        <div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                @include('patient.layouts.status')

                <!-- Start Page Header -->
                <div
                    class="d-flex align-items-sm-center flex-sm-row flex-column gap-2 pb-3 mb-3 border-1 border-bottom">
                    <div class="flex-grow-1">
                        <h4 class="fw-bold mb-0"> Coffre-fort Sécurisé </h4>
                        <p>Stockage sécurisé de vos documents médicaux et d'identité</p>
                    </div>
                    <div class="text-end d-flex">


                        <a href="javascript:void(0);" class="btn btn-primary ms-2 fs-13 btn-md" data-bs-toggle="modal"
                            data-bs-target="#new_appointment"><i class="ti ti-plus me-1"></i>
                            Créer un dossier </a>
                    </div>
                </div>
                <!-- End Page Header -->

                <!-- row start -->
                <div class="row">

                    <!-- col start -->
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card flex-fill w-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <span class="avatar bg-info rounded-circle fs-20 d-inline-flex flex-shrink-0"><i
                                            class="ti ti-folder"></i></span>
                                    <div class="ms-2">
                                        <p class="mb-1 text-truncate">Dossiers</p>
                                        <h3 class="fw-bold mb-0">{{ $dossier }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- col end -->

                    <!-- col start -->
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card flex-fill w-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <span class="avatar bg-success rounded-circle fs-20 d-inline-flex flex-shrink-0"><i
                                            class="ti ti-folder"></i></span>
                                    <div class="ms-2">
                                        <p class="mb-1 text-truncate">Documents</p>
                                        <h3 class="fw-bold mb-0">{{ $document }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- col end -->

                </div>
                <!-- row start -->

                <!--  Start Filter -->
                <div class=" d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="search-set mb-3">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <div class="table-search d-flex align-items-center mb-0">
                                    <div class="search-input">
                                        <a href="javascript:void(0);" class="btn-searchset"></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex right-content align-items-center flex-wrap mb-3">
                            <div class="input-icon-start position-relative">
                                <span class="input-icon-addon text-dark">
                                    <i class="ti ti-calendar-event"></i>
                                </span>
                                <input type="text" class="form-control form-control-sm bookingrange">
                            </div>
                        </div>
                    </div>
                </div>
                <!--  End Filter -->

                <!--  Start Table -->
                <div class="table-responsive" style="overflow-x:auto;">
                    <table class="table table-striped table-bordered nowrap w-100 datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>Libelle</th>
                                <th>Nbre Document</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($documents as $doc)
                                <tr>
                                    <td> <strong>{{ $doc->libelle }}</strong></td>
                                    <td>
                                        @php
                                            $cumul = \App\Models\Documents::where(
                                                'dossier_id',
                                                $doc->id_dossier,
                                            )->count();
                                        @endphp
                                        {{ $cumul }}
                                    </td>
                                    <td class="action-item">
                                        <div class="row">
                                            <div class="col-2">
                                                <button data-bs-toggle="modal"
                                                    data-bs-target="#code_coffre{{ $doc->id_dossier }}"
                                                    class="btn btn-icon btn-info" style="height: 38px; width: 38px;">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                            </div>
                                            <div class="col-2">
                                                <button class="btn btn-icon btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#delete_modal">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div id="code_coffre{{ $doc->id_dossier }}" class="modal fade" tabindex="-1"
                                            role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
                                            <div class="modal-dialog" style="text-align: left;">
                                                <form action="{{ url('patient-coffre-details') }}" method="post"
                                                    role="form">
                                                    @csrf
                                                    <input type="hidden" name="dossier_id"
                                                        value="{{ $doc->id_dossier }}">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="standard-modalLabel">
                                                                {{ $doc->libelle }}</h4>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="col-lg-12">
                                                                <div class="mb-3">
                                                                    <label for="phone" class="form-label">Code du
                                                                        dossier</label>
                                                                    <input name="code" required type="text"
                                                                        inputmode="numeric" pattern="[0-9]{4}"
                                                                        maxlength="4" class="form-control"
                                                                        placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="">
                                                            <div class=" d-flex justify-content-between align-items-center gap-2"
                                                                style="padding-left: 20px; padding-right: 20px;">
                                                                <a data-bs-dismiss="modal" href="javascript:void(0);"
                                                                    class="btn btn-light btm-md">Annuler</a>
                                                                <button type="submit"
                                                                    class="btn btn-info btm-md">Voir</button>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="delete_modal">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-body text-center position-relative">
                                                        <img src="{{ URL::asset('') }}assets/img/bg/delete-modal-bg-01.png"
                                                            alt=""
                                                            class="img-fluid position-absolute top-0 start-0 z-0">
                                                        <img src="{{ URL::asset('') }}assets/img/bg/delete-modal-bg-02.png"
                                                            alt=""
                                                            class="img-fluid position-absolute bottom-0 end-0 z-0">
                                                        <div class="mb-3 position-relative z-1">
                                                            <span class="avatar avatar-lg bg-danger text-white"><i
                                                                    class="ti ti-trash fs-24"></i></span>
                                                        </div>
                                                        <h5 class="fw-bold mb-1 position-relative z-1">Delete
                                                            Confirmation</h5>
                                                        <p class="mb-3 position-relative z-1">Are you sure want to
                                                            delete?</p>
                                                        <div class="d-flex justify-content-center">
                                                            <a href="javascript:void(0);"
                                                                class="btn btn-light position-relative z-1 me-3"
                                                                data-bs-dismiss="modal">Annuler</a>
                                                            <a href="patient-appointments.html"
                                                                class="btn btn-danger position-relative z-1"
                                                                data-bs-dismiss="modal">Oui, Supprimer</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!--  End Table -->

            </div>
            <!-- End Content -->

            @include('admin.layouts.footer')

        </div>

    </div>
    <!-- End Wrapper -->

    <div id="new_appointment" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="standard-modalLabel" aria-hidden="true">
        <div class="modal-dialog" style="text-align: left;">
            <form action="{{ route('patient-coffre.store') }}" method="post" role="form">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="standard-modalLabel">Coffre-fort Sécurisé</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Nom du dossier</label>
                                <input name="dossier" required type="text" class="form-control" placeholder="">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Code du dossier</label>
                                <input name="code" required type="text" inputmode="numeric" pattern="[0-9]{4}"
                                    maxlength="4" class="form-control" placeholder="">
                            </div>
                        </div>

                    </div>
                    <div class="">
                        <div class=" d-flex justify-content-between align-items-center gap-2"
                            style="padding-left: 20px; padding-right: 20px;">
                            <a data-bs-dismiss="modal" href="javascript:void(0);"
                                class="btn btn-light btm-md">Annuler</a>
                            <button type="submit" class="btn btn-primary btm-md">Créer</button>
                        </div>
                    </div>
                    <br>
                </div>
            </form>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ URL::asset('') }}assets/js/jquery-3.7.1.min.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ URL::asset('') }}assets/js/bootstrap.bundle.min.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Simplebar JS -->
    <script src="{{ URL::asset('') }}assets/plugins/simplebar/simplebar.min.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="{{ URL::asset('') }}assets/plugins/select2/js/select2.min.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Daterangepikcer JS -->
    <script src="{{ URL::asset('') }}assets/js/moment.min.js" type="ec934230511233802d44f596-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/plugins/choices.js/public/assets/scripts/choices.min.js" type="8ed3d0c0b27c0f5ce2005688-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/plugins/daterangepicker/daterangepicker.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="{{ URL::asset('') }}assets/js/moment.min.js" type="ec934230511233802d44f596-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/js/bootstrap-datetimepicker.min.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Datatable JS -->
    <script src="{{ URL::asset('') }}assets/js/jquery.dataTables.min.js" type="ec934230511233802d44f596-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/js/dataTables.bootstrap5.min.js" type="ec934230511233802d44f596-text/javascript"></script>

    <!-- Custom JS -->
    <script src="{{ URL::asset('') }}assets/js/script.js" type="ec934230511233802d44f596-text/javascript"></script>

    <script src="{{ URL::asset('') }}assets/rocket-loader.min.js" data-cf-settings="ec934230511233802d44f596-|49" defer>
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const paypal = document.getElementById('paypal');
            const mobileMoney = document.getElementById('mobileMoney');
            const card = document.getElementById('card');
            const mobileMoneyFields = document.getElementById('mobileMoneyFields');
            const cardFields = document.getElementById('cardFields');

            if (!paypal || !mobileMoney || !card) return; // évite l'erreur si le modal n'est pas encore dans le DOM

            document.querySelectorAll('input[name="payment"]').forEach(radio => {
                radio.addEventListener('change', () => {
                    if (mobileMoney.checked) {
                        mobileMoneyFields.style.display = 'block';
                        cardFields.style.display = 'none';
                    } else if (card.checked) {
                        mobileMoneyFields.style.display = 'none';
                        cardFields.style.display = 'block';
                    } else {
                        mobileMoneyFields.style.display = 'none';
                        cardFields.style.display = 'none';
                    }
                });
            });
        });
    </script>

</body>

</html>
