<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Patient - Premiere consultation | Yerodabi</title>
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

                <!-- Start Page Header -->
                <div
                    class="d-flex align-items-sm-center flex-sm-row flex-column gap-2 pb-3 mb-3 border-1 border-bottom">
                    <div class="flex-grow-1">
                        <h4 class="fw-bold mb-0"> Première consultation </h4>
                    </div>
                    <div class="text-end d-flex">
                        <!-- dropdown-->
                        <div class="dropdown me-1">
                            <a href="javascript:void(0);"
                                class="btn btn-md fs-14 fw-normal border bg-white rounded text-dark d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                Exporter<i class="ti ti-chevron-down ms-2"></i>
                            </a>
                            <ul class="dropdown-menu p-2">
                                <li>
                                    <a class="dropdown-item" href="patient-appointments.html#">Telecharger en PDF</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="patient-appointments.html#">Telecharger en Excel</a>
                                </li>
                            </ul>
                        </div>

                        <a href="javascript:void(0);" class="btn btn-primary ms-2 fs-13 btn-md" data-bs-toggle="modal"
                            data-bs-target="#new_appointment"><i class="ti ti-plus me-1"></i>
                            Prendre rendez-vous </a>
                    </div>
                </div>
                <!-- End Page Header -->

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

                @include('patient.layouts.status')

                <!--  Start Table -->
                <div class="table-responsive" style="overflow-x:auto;">
                    <table class="table table-striped table-bordered nowrap w-100 datatable">
                        <thead class="thead-light">
                            <tr>
                                <th class="no-sort">
                                    Date & Heure
                                </th>
                                <th>Nom du médecin</th>
                                {{-- <th>Mode de paiement</th> --}}
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($premieres as $premiere)
                                <tr>
                                    <td>{{ $premiere->date_consultation }} - {{ $premiere->time_consultation }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ url('patients-doctor-details') }}"
                                                class="avatar avatar-md me-2">
                                                <img src="{{ $premiere->photo == '' ? URL::asset('assets/img/doctors/doctor-01.jpg') : url($premiere->photo) }}"
                                                    alt="product" class="rounded-circle">
                                            </a>
                                            <a href="{{ url('patients-doctor-details') }}"
                                                class="text-dark fw-semibold">Dr. {{ $premiere->name }}
                                                {{ $premiere->last_name }} <span
                                                    class="text-body fs-13 fw-normal d-block">{{ $premiere->specialite }}</span>
                                            </a>
                                        </div>
                                    </td>
                                    {{-- <td>
                                    In-person
                                </td> --}}
                                    <td>
                                        @if ($premiere->statut_consultation == 'attente')
                                            <span
                                                class="badge badge-soft-warning rounded text-warning fw-medium fs-13">En
                                                attente</span>
                                        @elseif ($premiere->statut_consultation == 'modifie')
                                            <span
                                                class="badge badge-soft-primary rounded text-primary fw-medium fs-13">Modifier</span>
                                        @elseif ($premiere->statut_consultation == 'annuler')
                                            <span
                                                class="badge badge-soft-danger rounded text-danger fw-medium fs-13">Annuler</span>
                                        @else
                                            <span
                                                class="badge badge-soft-success rounded text-success fw-medium fs-13">Confirmer</span>
                                        @endif
                                    </td>
                                    <td class="action-item">
                                        <button class="btn btn-icon btn-secondary" data-bs-toggle="modal"
                                            data-bs-target="#view_details">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                        <button class="btn btn-icon btn-info" data-bs-toggle="modal"
                                            data-bs-target="#edit_appointment">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        <button class="btn btn-icon btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#delete_modal">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                        <div id="view_details" class="modal fade" tabindex="-1" role="dialog"
                                            aria-labelledby="standard-modalLabel" aria-hidden="true">
                                            <div class="modal-dialog" style="text-align: left;">
                                                <form action="#" method="post">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="standard-modalLabel">Première
                                                                consultation</h4>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Paiement
                                                            </h6>
                                                            <div
                                                                class="service-summary d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <h6>Première consultation</h6>
                                                                    <p>Mobile Money - Wave</p>
                                                                </div>
                                                                <div class="text-end">
                                                                    <span class="price-label">120€</span>
                                                                    <p class="text-muted small mb-0">TTC</p>
                                                                </div>
                                                            </div>
                                                            <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Quand &
                                                                où </h6>

                                                            <div
                                                                class="d-flex align-items-center justify-content-between flex-wrap gap-2 bg-light mx-3 p-3 rounded my-3">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="avatar avatar-lg">
                                                                        <img src="{{ URL::asset('') }}assets/img/doctors/doctor-01.jpg"
                                                                            alt="doctor-01"
                                                                            class="img-fluid img1 rounded-circle">
                                                                    </div>
                                                                    <h6 class="fs-14 fw-semibold m-0"> Dr. Emily Carter
                                                                        <span
                                                                            class="d-block fs-13 fw-normal text-body pt-1">
                                                                            Pédiatre </span></h6>
                                                                </div>
                                                            </div>

                                                            <div class="px-3 my-4">
                                                                <p
                                                                    class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                                                    Rendez-vous le
                                                                    <span class="text-body fw-normal"> Samedi 25 avril
                                                                        2025 </span>
                                                                </p>
                                                                <p
                                                                    class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                                                    Heure <span class="text-body fw-normal"> 09:00 AM -
                                                                        11:00 AM </span> </p>
                                                                <p
                                                                    class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                                                    Type de
                                                                    rendez-vous
                                                                    <span class="text-body fw-normal"> Consultation en
                                                                        ligne </span>
                                                                </p>
                                                            </div>
                                                            <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Détails
                                                                du rendez-vous </h6>
                                                            <div class="px-3 my-3">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-3">
                                                                    <div class="d-flex align-items-center">
                                                                        Conférence
                                                                    </div>
                                                                    <div> <a href="#"
                                                                            class="btn-primary btn btn-sm rounded d-flex align-items-center">
                                                                            <i class="ti ti-video me-1 fs-13"></i>
                                                                            Commencer </a></div>
                                                                </div>
                                                                <div class="row align-items-center">
                                                                    <div class="col-lg-6 col-md-6">
                                                                        <p class="text-dark"> Statut </p>
                                                                    </div>

                                                                    <div class="col-lg-6 col-md-6">
                                                                        <div class="mb-0">
                                                                            <span
                                                                                class="badge badge-soft-success rounded text-success fw-medium fs-13">Confirmer</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="">
                                                            <div class=" d-flex justify-content-between align-items-center gap-2"
                                                                style="padding-left: 20px; padding-right: 20px;">
                                                                <a data-bs-dismiss="modal" href="javascript:void(0);"
                                                                    class="btn btn-light btm-md">Compris</a>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div id="edit_appointment" class="modal fade" tabindex="-1" role="dialog"
                                            aria-labelledby="standard-modalLabel" aria-hidden="true">
                                            <div class="modal-dialog" style="text-align: left;">
                                                <form action="#" method="post">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="standard-modalLabel">Prendre
                                                                rendez-vous</h4>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <div class="mb-3">
                                                                        <label
                                                                            class="form-label mb-1 text-dark fs-14 fw-medium">
                                                                            Date du rendez-vous <span
                                                                                class="text-danger">*</span></label>
                                                                        <div class="input-icon-end position-relative">
                                                                            <input type="text"
                                                                                class="form-control datetimepicker"
                                                                                placeholder="20/08/2025">
                                                                            <span class="input-icon-addon">
                                                                                <i class="ti ti-calendar"></i>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div> <!-- end col-->

                                                                <div class="col-lg-6">
                                                                    <div class="mb-3">
                                                                        <label
                                                                            class="form-label mb-1 text-dark fs-14 fw-medium">
                                                                            Heure <span
                                                                                class="text-danger">*</span></label>
                                                                        <div class="input-icon-end position-relative">
                                                                            <input type="text"
                                                                                class="form-control timepicker"
                                                                                placeholder="01 : 20 : PM">
                                                                            <span class="input-icon-addon">
                                                                                <i class="ti ti-clock"></i>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div> <!-- end col-->
                                                            </div>

                                                            <div class="col-lg-12">
                                                                <div class="mb-3">
                                                                    <div>
                                                                        <label
                                                                            class="form-label mb-1 text-dark fs-14 fw-medium">Motif
                                                                            du
                                                                            rendez-vous</label>
                                                                        <textarea rows="4" class="form-control rounded"> </textarea>
                                                                    </div>
                                                                </div>
                                                            </div> <!-- end col-->

                                                            <div class="col-lg-12">
                                                                <div class="mb-3">
                                                                    <div>
                                                                        <label
                                                                            class="form-label mb-1 text-dark fs-14 fw-medium">Statut</label>
                                                                        <select class="form-control" data-choices
                                                                            name="choices-single-default"
                                                                            id="choices-single-default">
                                                                            <option value="Choice 1">Checked Out
                                                                            </option>
                                                                            <option value="Choice 2">Checked In
                                                                            </option>
                                                                            <option value="Choice 3">Cancelled</option>
                                                                            <option value="Choice 3">Scheduled</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="">
                                                            <div class=" d-flex justify-content-between align-items-center gap-2"
                                                                style="padding-left: 20px; padding-right: 20px;">
                                                                <a data-bs-dismiss="modal" href="javascript:void(0);"
                                                                    class="btn btn-light btm-md">Annuler</a>
                                                                <button type="submit"
                                                                    class="btn btn-primary btm-md">Modifier</button>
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
                                                                data-bs-dismiss="modal">Cancel</a>
                                                            <a href="patient-appointments.html"
                                                                class="btn btn-danger position-relative z-1"
                                                                data-bs-dismiss="modal">Yes, Delete</a>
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
            <form action="{{ route('patient-doctors.store') }}" method="post" role="form">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="standard-modalLabel">Première consultation</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3">Finalisez votre réservation pour <strong>Première
                                consultation</strong></p>

                        <div class="service-summary d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Première Consultation</h6>
                                <p>Consultation avec un spécialiste</p>
                            </div>
                            <div class="text-end">
                                <span class="price-label">50 000 FCFA</span>
                                <p class="text-muted small mb-0">TTC</p>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <input hidden type="text" required name="solde" value="50000">
                            <div class="mb-3">
                                <div>
                                    <label class="form-label mb-1 text-dark fs-14 fw-medium">Médecin</label>
                                    <select name="medecin" required class="form-control" data-choices
                                        name="choices-single-default" id="choices-single-default">
                                        <option value="">Sélectionne</option>
                                        @foreach ($doctors as $doctor)
                                            <option value="{{ $doctor->id_doctor }}">{{ $doctor->name }}
                                                {{ $doctor->last_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <div>
                                    <label class="form-label mb-1 text-dark fs-14 fw-medium">Motif
                                        du
                                        rendez-vous</label>
                                    <textarea name="motif" rows="4" class="form-control rounded"> </textarea>
                                </div>
                            </div>
                        </div>

                        <h6 class="mb-2">Méthode de paiement</h6>
                        <div class="payment-method">
                            <label>
                                <input type="radio" name="payment" id="paypal" value="paypal">
                                <span><span class="badge bg-primary">PayPal</span> Paiement
                                    sécurisé
                                    PayPal</span>
                            </label>
                            <label>
                                <input type="radio" name="payment" id="mobileMoney" value="mobileMoney" checked>
                                <span class="badge bg-success">Mobile Money</span>
                            </label>
                            <label>
                                <input type="radio" name="payment" id="card" value="card">
                                <span class="badge bg-secondary">Carte bancaire</span>
                            </label>
                        </div>

                        <div class="mb-3" id="mobileMoneyFields">
                            <label for="operateur" class="form-label">Opérateur</label>
                            <select name="operateur" class="form-select" id="operateur">
                                <option value="Orange">Orange Money</option>
                                <option value="Mtn">MTN Money</option>
                                <option value="Moov">Moov Money</option>
                                <option value="Wave">Wave</option>
                            </select>
                            <div class="mb-4">
                                <label for="phone" class="form-label">Numéro de
                                    téléphone</label>
                                <input type="tel" class="form-control" placeholder="+225 XX XX XX XX XX">
                            </div>
                        </div>

                        <!-- Section Carte Bancaire -->
                        <div id="cardFields" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label">Nom sur la carte</label>
                                <input type="text" class="form-control" placeholder="Jean Dupont">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Numéro de la carte</label>
                                <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Date d'expiration</label>
                                    <input type="text" class="form-control" placeholder="MM/AA">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">CVV</label>
                                    <input type="text" class="form-control" placeholder="123">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class=" d-flex justify-content-between align-items-center gap-2"
                            style="padding-left: 20px; padding-right: 20px;">
                            <a data-bs-dismiss="modal" href="javascript:void(0);"
                                class="btn btn-light btm-md">Annuler</a>
                            <button type="submit" class="btn btn-primary btm-md">Payer
                                50 000 FCFA</button>
                        </div>
                    </div>
                    <p class="ssl-note mt-3">🔒 Paiement sécurisé SSL 256 bits</p>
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
