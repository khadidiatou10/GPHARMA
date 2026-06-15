@extends('layouts.app')

@section('content')

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Tableau de Bord Pharmacie</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Dashboard Pharmacie</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">

            <!-- LEFT SIDE -->
            <div class="col-lg-8">
                <div class="row">

                    <!-- Médicaments vendus -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card sales-card">

                            <div class="card-body">
                                <h5 class="card-title">
                                    Médicaments vendus <span>| Aujourd’hui</span>
                                </h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-capsule"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>145</h6>
                                        <span class="text-success small pt-1 fw-bold">+12%</span>
                                        <span class="text-muted small pt-2 ps-1">augmentation</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chiffre d'affaires -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">

                            <div class="card-body">
                                <h5 class="card-title">
                                    Chiffre d’affaires <span>| Ce mois</span>
                                </h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>3 264 000 FCFA</h6>
                                        <span class="text-success small pt-1 fw-bold">+8%</span>
                                        <span class="text-muted small pt-2 ps-1">augmentation</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fournisseurs -->
                    <div class="col-xxl-4 col-xl-12">
                        <div class="card info-card customers-card">

                            <div class="card-body">
                                <h5 class="card-title">
                                    Fournisseurs <span>| Cette année</span>
                                </h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-truck"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>24</h6>
                                        <span class="text-danger small pt-1 fw-bold">-2%</span>
                                        <span class="text-muted small pt-2 ps-1">diminution</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Rapport -->
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <h5 class="card-title">Rapport des ventes</h5>

                                <div id="reportsChart"></div>

                                <script>
                                    document.addEventListener("DOMContentLoaded", () => {
                                        new ApexCharts(document.querySelector("#reportsChart"), {
                                            series: [{
                                                name: 'Ventes',
                                                data: [31, 40, 28, 51, 42, 82, 56],
                                            }, {
                                                name: 'Revenus',
                                                data: [11, 32, 45, 32, 34, 52, 41]
                                            }, {
                                                name: 'Stocks',
                                                data: [15, 11, 32, 18, 9, 24, 11]
                                            }],
                                            chart: {
                                                height: 350,
                                                type: 'area',
                                                toolbar: {
                                                    show: false
                                                },
                                            },
                                            markers: {
                                                size: 4
                                            },
                                            colors: ['#0d6efd', '#198754', '#dc3545'],
                                            fill: {
                                                type: "gradient",
                                                gradient: {
                                                    shadeIntensity: 1,
                                                    opacityFrom: 0.3,
                                                    opacityTo: 0.4,
                                                    stops: [0, 90, 100]
                                                }
                                            },
                                            dataLabels: {
                                                enabled: false
                                            },
                                            stroke: {
                                                curve: 'smooth',
                                                width: 2
                                            },
                                            xaxis: {
                                                type: 'datetime',
                                                categories: [
                                                    "2026-01-01",
                                                    "2026-01-02",
                                                    "2026-01-03",
                                                    "2026-01-04",
                                                    "2026-01-05",
                                                    "2026-01-06",
                                                    "2026-01-07"
                                                ]
                                            },
                                        }).render();
                                    });
                                </script>

                            </div>
                        </div>
                    </div>

                    <!-- Ventes récentes -->
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">

                            <div class="card-body">
                                <h5 class="card-title">
                                    Ventes récentes <span>| Aujourd’hui</span>
                                </h5>

                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Client</th>
                                            <th>Médicament</th>
                                            <th>Prix</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <th>#1001</th>
                                            <td>Aminata Fall</td>
                                            <td>Paracétamol</td>
                                            <td>2 500 FCFA</td>
                                            <td>
                                                <span class="badge bg-success">Payé</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>#1002</th>
                                            <td>Mamadou Ndiaye</td>
                                            <td>Vitamine C</td>
                                            <td>3 000 FCFA</td>
                                            <td>
                                                <span class="badge bg-warning">En attente</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>#1003</th>
                                            <td>Fatou Diop</td>
                                            <td>Doliprane</td>
                                            <td>4 500 FCFA</td>
                                            <td>
                                                <span class="badge bg-success">Payé</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>#1004</th>
                                            <td>Ibrahima Sow</td>
                                            <td>Amoxicilline</td>
                                            <td>6 000 FCFA</td>
                                            <td>
                                                <span class="badge bg-danger">Annulé</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

                    <!-- Produits populaires -->
                    <div class="col-12">
                        <div class="card top-selling overflow-auto">

                            <div class="card-body pb-0">
                                <h5 class="card-title">
                                    Médicaments populaires
                                </h5>

                                <table class="table table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Produit</th>
                                            <th>Prix</th>
                                            <th>Vendus</th>
                                            <th>Revenus</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <tr>
                                            <th scope="row">
                                                <img src="{{ asset('assets/img/product-1.jpg') }}" width="50">
                                            </th>
                                            <td>Paracétamol</td>
                                            <td>2 000 FCFA</td>
                                            <td class="fw-bold">120</td>
                                            <td>240 000 FCFA</td>
                                        </tr>

                                        <tr>
                                            <th scope="row">
                                                <img src="{{ asset('assets/img/product-2.jpg') }}" width="50">
                                            </th>
                                            <td>Doliprane</td>
                                            <td>3 500 FCFA</td>
                                            <td class="fw-bold">95</td>
                                            <td>332 500 FCFA</td>
                                        </tr>

                                        <tr>
                                            <th scope="row">
                                                <img src="{{ asset('assets/img/product-3.jpg') }}" width="50">
                                            </th>
                                            <td>Vitamine C</td>
                                            <td>1 500 FCFA</td>
                                            <td class="fw-bold">80</td>
                                            <td>120 000 FCFA</td>
                                        </tr>

                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-4">

                <!-- Activités -->
                <div class="card">

                    <div class="card-body">
                        <h5 class="card-title">
                            Activités récentes
                        </h5>

                        <div class="activity">

                            <div class="activity-item d-flex">
                                <div class="activite-label">10 min</div>
                                <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>

                                <div class="activity-content">
                                    Nouveau stock de médicaments reçu
                                </div>
                            </div>

                            <div class="activity-item d-flex">
                                <div class="activite-label">30 min</div>
                                <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>

                                <div class="activity-content">
                                    Vente validée pour un client
                                </div>
                            </div>

                            <div class="activity-item d-flex">
                                <div class="activite-label">1 heure</div>
                                <i class='bi bi-circle-fill activity-badge text-warning align-self-start'></i>

                                <div class="activity-content">
                                    Stock faible pour Amoxicilline
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Budget -->
                <div class="card">

                    <div class="card-body pb-0">
                        <h5 class="card-title">
                            Budget pharmacie
                        </h5>

                        <div id="budgetChart" style="min-height: 400px;" class="echart"></div>

                        <script>
                            document.addEventListener("DOMContentLoaded", () => {

                                echarts.init(document.querySelector("#budgetChart")).setOption({
                                    legend: {
                                        data: ['Prévision', 'Dépenses']
                                    },

                                    radar: {
                                        indicator: [{
                                                name: 'Stocks',
                                                max: 10000
                                            },
                                            {
                                                name: 'Salaires',
                                                max: 10000
                                            },
                                            {
                                                name: 'Équipements',
                                                max: 10000
                                            },
                                            {
                                                name: 'Marketing',
                                                max: 10000
                                            },
                                            {
                                                name: 'Livraisons',
                                                max: 10000
                                            }
                                        ]
                                    },

                                    series: [{
                                        type: 'radar',

                                        data: [{
                                                value: [8000, 7000, 6000, 5000, 4000],
                                                name: 'Prévision'
                                            },
                                            {
                                                value: [7500, 6500, 5500, 4500, 3000],
                                                name: 'Dépenses'
                                            }
                                        ]
                                    }]
                                });

                            });
                        </script>

                    </div>
                </div>

                <!-- Répartition des ventes -->
                <div class="card">

                    <div class="card-body pb-0">
                        <h5 class="card-title">
                            Répartition des ventes
                        </h5>

                        <div id="trafficChart" style="min-height: 400px;" class="echart"></div>

                        <script>
                            document.addEventListener("DOMContentLoaded", () => {

                                echarts.init(document.querySelector("#trafficChart")).setOption({
                                    tooltip: {
                                        trigger: 'item'
                                    },

                                    legend: {
                                        top: '5%',
                                        left: 'center'
                                    },

                                    series: [{
                                        name: 'Ventes',
                                        type: 'pie',
                                        radius: ['40%', '70%'],

                                        data: [{
                                                value: 500,
                                                name: 'Médicaments'
                                            },
                                            {
                                                value: 250,
                                                name: 'Produits bébé'
                                            },
                                            {
                                                value: 180,
                                                name: 'Cosmétiques'
                                            },
                                            {
                                                value: 120,
                                                name: 'Matériel médical'
                                            }
                                        ]
                                    }]
                                });

                            });
                        </script>

                    </div>
                </div>

                <!-- Actualités -->
                <div class="card">

                    <div class="card-body pb-0">
                        <h5 class="card-title">
                            Actualités Pharmacie
                        </h5>

                        <div class="news">

                            <div class="post-item clearfix">
                                <img src="{{ asset('assets/img/news-1.jpg') }}" alt="">
                                <h4>
                                    Nouvelle livraison disponible
                                </h4>
                                <p>
                                    Plusieurs médicaments ont été ajoutés au stock.
                                </p>
                            </div>

                            <div class="post-item clearfix">
                                <img src="{{ asset('assets/img/news-2.jpg') }}" alt="">
                                <h4>
                                    Promotion sur les vitamines
                                </h4>
                                <p>
                                    Réduction spéciale cette semaine.
                                </p>
                            </div>

                            <div class="post-item clearfix">
                                <img src="{{ asset('assets/img/news-3.jpg') }}" alt="">
                                <h4>
                                    Mise à jour des stocks
                                </h4>
                                <p>
                                    Vérifiez les produits bientôt expirés.
                                </p>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

</main>

@endsection