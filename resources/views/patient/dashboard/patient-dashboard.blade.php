@extends('patient.layouts.master-patient', ['title' => 'Tableau de bord'])

@section('content')
    <style>
        body {
            background-color: #f9fafb;
            font-family: 'Inter', sans-serif;
        }

        .service-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            padding: 25px;
            transition: all 0.3s ease;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .service-title {
            font-weight: 700;
            color: #111827;
            font-size: 1.1rem;
        }

        .service-subtitle {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .service-price {
            color: #3b82f6;
            font-weight: 700;
            font-size: 1.8rem;
            margin: 10px 0;
        }

        .service-duration {
            color: #6b7280;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .service-features {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
        }

        .service-features li {
            color: #10b981;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .service-btn {
            background-color: #f3f4f6;
            color: #111827;
            border-radius: 8px;
            padding: 10px 15px;
            width: 100%;
            border: none;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .service-btn:hover {
            background-color: #3b82f6;
            color: #fff;
        }

        .icon-box {
            font-size: 2rem;
            color: #6b7280;
            margin-bottom: 10px;
        }
    </style>
    <!-- Start Content -->
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="d-flex align-items-sm-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-0">Tableau de bord</h4>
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
                            <span class="avatar bg-primary rounded-circle fs-20 d-inline-flex flex-shrink-0"><i
                                    class="ti ti-calendar-heart"></i></span>
                            <div class="ms-2">
                                <p class="mb-1 text-truncate">Total des rendez-vous</p>
                                <h3 class="fw-bold mb-0">24</h3>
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
                            <span class="avatar bg-danger rounded-circle fs-20 d-inline-flex flex-shrink-0"><i
                                    class="ti ti-users"></i></span>
                            <div class="ms-2">
                                <p class="mb-1 text-truncate">Consultations en ligne</p>
                                <h3 class="fw-bold mb-0">36</h3>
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

        <div class="row g-4">
            <!-- Première Consultation -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card text-center">
                    <div class="icon-box">
                        <span class="avatar bg-soft-dark rounded-circle fs-20 d-inline-flex flex-shrink-0">
                            <i class="ti ti-stethoscope" style="color: black"></i>
                        </span>
                    </div>
                    <h5 class="service-title">Première Consultation</h5>
                    <p class="service-subtitle">Consultation avec un spécialiste</p>
                    <p class="service-price">80€</p>
                    <p class="service-duration">Consultation 30min</p>
                    <ul class="service-features text-start">
                        <li>✔ Diagnostic expert</li>
                        <li>✔ Plan de traitement</li>
                        <li>✔ Ordonnance si nécessaire</li>
                        <li>✔ Suivi inclusé</li>
                    </ul>
                    <a href="{{ url('patient-doctors') }}" type="button" class="service-btn">Choisir ce service</a>
                </div>
            </div>

            <!-- Bilan de santé -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card text-center">
                    <div class="icon-box">
                        <span class="avatar bg-soft-dark rounded-circle fs-20 d-inline-flex flex-shrink-0">
                            <i class="ti ti-heartbeat" style="color: black"></i>
                        </span>
                    </div>
                    <h5 class="service-title">Bilan de Santé</h5>
                    <p class="service-subtitle">Bilan médical complet avec analyses</p>
                    <p class="service-price">120€</p>
                    <p class="service-duration">Consultation 45min</p>
                    <ul class="service-features text-start">
                        <li>✔ Bilan sanguin complet</li>
                        <li>✔ Examen clinique</li>
                        <li>✔ Rapport détaillé</li>
                        <li>✔ Suivi personnalisé</li>
                    </ul>
                    <a href="{{ url('patient-bilan') }}" type="button" class="service-btn">Choisir ce service</a>
                </div>
            </div>

            <!-- Achat Médicaments -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card text-center">
                    <div class="icon-box">
                        <span class="avatar bg-soft-dark rounded-circle fs-20 d-inline-flex flex-shrink-0">
                            <i class="ti ti-pill" style="color: black"></i>
                        </span>
                    </div>
                    <h5 class="service-title">Achat Médicaments</h5>
                    <p class="service-subtitle">Commande et livraison de médicaments</p>
                    <p class="service-price">Sur devis</p>
                    <p class="service-duration">Livraison 3–5j</p>
                    <ul class="service-features text-start">
                        <li>✔ Vérification ordonnance</li>
                        <li>✔ Médicaments certifiés</li>
                        <li>✔ Livraison sécurisée</li>
                        <li>✔ Suivi de commande</li>
                    </ul>
                    <a href="{{ url('patient-medicaments') }}" type="button" class="service-btn">Choisir ce service</a>
                </div>
            </div>

            <!-- Examens Techniques -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card text-center">
                    <div class="icon-box">
                        <span class="avatar bg-soft-dark rounded-circle fs-20 d-inline-flex flex-shrink-0">
                            <i class="ti ti-eye" style="color: black"></i>
                        </span>
                    </div>
                    <h5 class="service-title">Examens Techniques</h5>
                    <p class="service-subtitle">Examens médicaux spécialisés</p>
                    <p class="service-price">90€</p>
                    <p class="service-duration">Selon examen</p>
                    <ul class="service-features text-start">
                        <li>✔ Imagerie médicale</li>
                        <li>✔ Analyses spécialisées</li>
                        <li>✔ Interprétation expert</li>
                        <li>✔ Rapport complet</li>
                    </ul>
                    <a href="{{ url('patient-techniques') }}" type="button" class="service-btn">Choisir ce service</a>
                </div>
            </div>

            <!-- Suivi Maladie -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card text-center">
                    <div class="icon-box">
                        <span class="avatar bg-soft-dark rounded-circle fs-20 d-inline-flex flex-shrink-0">
                            <i class="ti ti-virus-search" style="color: black"></i>
                        </span>
                    </div>
                    <h5 class="service-title">Maladie Identifiée</h5>
                    <p class="service-subtitle">Suivi de pathologies chroniques</p>
                    <p class="service-price">60€</p>
                    <p class="service-duration">Consultation 20min</p>
                    <ul class="service-features text-start">
                        <li>✔ Suivi personnalisé</li>
                        <li>✔ Ajustement traitement</li>
                        <li>✔ Conseils adaptés</li>
                        <li>✔ Télé-surveillance</li>
                    </ul>
                    <a href="{{ url('patient-maladies') }}" type="button" class="service-btn">Choisir ce service</a>
                </div>
            </div>

            <!-- Consultation Personnalisée -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card text-center">
                    <div class="icon-box">
                        <span class="avatar bg-soft-dark rounded-circle fs-20 d-inline-flex flex-shrink-0">
                            <i class="ti ti-stethoscope" style="color: black"></i>
                        </span>
                    </div>
                    <h5 class="service-title">Consultation Personnalisée</h5>
                    <p class="service-subtitle">Consultation sur mesure</p>
                    <p class="service-price">100€</p>
                    <p class="service-duration">Consultation 40min</p>
                    <ul class="service-features text-start">
                        <li>✔ Approche personnalisée</li>
                        <li>✔ Écoute attentive</li>
                        <li>✔ Solutions adaptées</li>
                        <li>✔ Accompagnement global</li>
                    </ul>
                    <a href="{{ url('patient-consultations') }}" type="button" class="service-btn">Choisir ce
                        service</a>
                </div>
            </div>
        </div>

        <br>

        <!-- row start -->
        <div class="row">

            <!-- col start -->
            <div class="col-lg-6 d-flex">
                <div class="card shadow-sm flex-fill w-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0">Consultation par service</h5>
                        <div class="dropdown">
                            <a href="javascript:void(0);"
                                class="btn btn-sm px-2 border shadow-sm btn-outline-white d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                Monthly <i class="ti ti-chevron-down ms-1"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="patient-dashboard.html#">Monthly</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="patient-dashboard.html#">Weekly</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="patient-dashboard.html#">Yearly</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body pb-0">
                        <div id="s-col-10" class="chart-set"></div>
                    </div>
                </div>
            </div>
            <!-- col end -->

            <!-- col start -->
            <div class="col-lg-6 d-flex">
                <div class="card shadow-sm flex-fill w-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0">Transactions récentes</h5>
                        <div class="dropdown">
                            <a href="javascript:void(0);"
                                class="btn btn-sm px-2 border shadow-sm btn-outline-white d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                Weekly <i class="ti ti-chevron-down ms-1"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="patient-dashboard.html#">Monthly</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="patient-dashboard.html#">Weekly</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="patient-dashboard.html#">Yearly</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Table start -->
                        <div class="table-responsive table-nowrap">
                            <table class="table">
                                <tbody>
                                    <tr class="border">
                                        <td class="ps-0">
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar me-2">
                                                    <img src="{{ URL::asset('') }}assets/img/doctors/doctor-06.jpg"
                                                        alt="img" class="rounded-circle">
                                                </a>
                                                <div>
                                                    <h6 class="fs-14 mb-1"><a href="javascript:void(0);"
                                                            class="fw-semibold">Dr. John Smith</a></h6>
                                                    <p class="mb-0 fs-13">Neurosurgeon</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="fs-14 fw-semibold">Consultation Fees</h6>
                                            <p class="fs-13">$450</p>
                                        </td>
                                        <td class="pe-0 text-end"><span
                                                class="badge fs-13 py-1 badge-soft-success border border-success rounded text-success fw-medium">Success</span>
                                        </td>
                                    </tr>
                                    <tr class="border">
                                        <td class="ps-0">
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar me-2">
                                                    <img src="{{ URL::asset('') }}assets/img/doctors/doctor-07.jpg"
                                                        alt="img" class="rounded-circle">
                                                </a>
                                                <div>
                                                    <h6 class="fs-14 mb-1"><a href="javascript:void(0);"
                                                            class="fw-semibold">Dr. Lisa White</a></h6>
                                                    <p class="mb-0 fs-13">Oncologist</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="fs-14 fw-semibold">Consultation Fees</h6>
                                            <p class="fs-13">$350</p>
                                        </td>
                                        <td class="pe-0 text-end"><span
                                                class="badge fs-13 py-1 badge-soft-success border border-success rounded text-success fw-medium">Success</span>
                                        </td>
                                    </tr>
                                    <tr class="border">
                                        <td class="ps-0">
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar me-2">
                                                    <img src="{{ URL::asset('') }}assets/img/doctors/doctor-08.jpg"
                                                        alt="img" class="rounded-circle">
                                                </a>
                                                <div>
                                                    <h6 class="fs-14 mb-1"><a href="javascript:void(0);"
                                                            class="fw-semibold">Dr. Patricia Brown</a></h6>
                                                    <p class="mb-0 fs-13">Pulmonologist</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="fs-14 fw-semibold">Consultation Fees</h6>
                                            <p class="fs-13">$400</p>
                                        </td>
                                        <td class="pe-0 text-end"><span
                                                class="badge fs-13 py-1 badge-soft-danger border border-danger rounded text-danger fw-medium">Failed</span>
                                        </td>
                                    </tr>
                                    <tr class="border">
                                        <td class="ps-0">
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar me-2">
                                                    <img src="{{ URL::asset('') }}assets/img/doctors/doctor-09.jpg"
                                                        alt="img" class="rounded-circle">
                                                </a>
                                                <div>
                                                    <h6 class="fs-14 mb-1"><a href="javascript:void(0);"
                                                            class="fw-semibold">Dr. Rachel Green</a></h6>
                                                    <p class="mb-0 fs-13">Urologist</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="fs-14 fw-semibold">Consultation Fees</h6>
                                            <p class="fs-13">$550</p>
                                        </td>
                                        <td class="pe-0 text-end"><span
                                                class="badge fs-13 py-1 badge-soft-success border border-success rounded text-success fw-medium">Success</span>
                                        </td>
                                    </tr>
                                    <tr class="border">
                                        <td class="ps-0">
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar me-2">
                                                    <img src="{{ URL::asset('') }}assets/img/doctors/doctor-10.jpg"
                                                        alt="img" class="rounded-circle">
                                                </a>
                                                <div>
                                                    <h6 class="fs-14 mb-1"><a href="javascript:void(0);"
                                                            class="fw-semibold">Dr. Michael Smith</a></h6>
                                                    <p class="mb-0 fs-13">Cardiologist</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="fs-14 fw-semibold">Consultation Fees</h6>
                                            <p class="fs-13">$600</p>
                                        </td>
                                        <td class="pe-0 text-end"><span
                                                class="badge fs-13 py-1 badge-soft-success border border-success rounded text-success fw-medium">Success</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Table end -->

                    </div>
                </div>
            </div>
            <!-- col end -->

        </div>
        <!-- row end -->

        <!-- card start -->
        <div class="card shadow-sm flex-fill w-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0">Récents rendez-vous</h5>
                <div class="dropdown">
                    <a href="javascript:void(0);"
                        class="btn btn-sm px-2 border shadow-sm btn-outline-white d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        Weekly <i class="ti ti-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="patient-dashboard.html#">Monthly</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="patient-dashboard.html#">Weekly</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="patient-dashboard.html#">Yearly</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <!-- Table start -->
                <div class="table-responsive table-nowrap">
                    <table class="table border">
                        <thead class="thead-light">
                            <tr>
                                <th>Name & désignation</th>
                                <th>Date & Heure</th>
                                <th>Frais de consultation</th>
                                <th>Mode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar me-2">
                                            <img src="{{ URL::asset('') }}assets/img/doctors/doctor-01.jpg"
                                                alt="img" class="rounded-circle">
                                        </a>
                                        <div>
                                            <h6 class="fs-14 mb-1"><a href="javascript:void(0);" class="fw-semibold">Dr.
                                                    Mick Thompson</a></h6>
                                            <p class="mb-0 fs-13">Cardiologist</p>
                                        </div>
                                    </div>
                                </td>
                                <td>27 May 2025 - 09:30 AM</td>
                                <td class="fw-semibold text-dark">$400</td>
                                <td>Online</td>
                                <td><span class="badge bg-success fw-medium">Checked Out</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar me-2">
                                            <img src="{{ URL::asset('') }}assets/img/doctors/doctor-09.jpg"
                                                alt="img" class="rounded-circle">
                                        </a>
                                        <div>
                                            <h6 class="fs-14 mb-1"><a href="javascript:void(0);" class="fw-semibold">Dr.
                                                    Sarah Johnson</a></h6>
                                            <p class="mb-0 fs-13">Orthopedic Surgeon</p>
                                        </div>
                                    </div>
                                </td>
                                <td>26 May 2025 - 10:15 AM</td>
                                <td class="fw-semibold text-dark">$370</td>
                                <td>Online</td>
                                <td><span class="badge bg-warning fw-medium">Checked in</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar me-2">
                                            <img src="{{ URL::asset('') }}assets/img/doctors/doctor-03.jpg"
                                                alt="img" class="rounded-circle">
                                        </a>
                                        <div>
                                            <h6 class="fs-14 mb-1"><a href="javascript:void(0);" class="fw-semibold">Dr.
                                                    Emily Carter</a></h6>
                                            <p class="mb-0 fs-13">Pediatrician</p>
                                        </div>
                                    </div>
                                </td>
                                <td>25 May 2025 - 02:40 PM</td>
                                <td class="fw-semibold text-dark">$450</td>
                                <td>In-Person</td>
                                <td><span class="badge bg-danger fw-medium">Cancelled</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar me-2">
                                            <img src="{{ URL::asset('') }}assets/img/doctors/doctor-04.jpg"
                                                alt="img" class="rounded-circle">
                                        </a>
                                        <div>
                                            <h6 class="fs-14 mb-1"><a href="javascript:void(0);" class="fw-semibold">Dr.
                                                    David Lee</a></h6>
                                            <p class="mb-0 fs-13">Gynecologist</p>
                                        </div>
                                    </div>
                                </td>
                                <td>24 May 2025 - 11:30 AM</td>
                                <td class="fw-semibold text-dark">$310</td>
                                <td>In-Person</td>
                                <td><span class="badge bg-info fw-medium">Schedule</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Table end -->
            </div>
        </div>
        <!-- card end -->

    </div>
    <!-- End Content -->
@endsection
