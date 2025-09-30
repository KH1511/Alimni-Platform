<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Alumni ENSR</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{asset('assets/plugins/bootstrap/css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/plugins/feather/feather.css')}}">

    <link rel="stylesheet" href="{{asset('assets/plugins/icons/flags/flags.css')}}">

    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/plugins/datatables/datatables.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>

<body>

    <div class="main-wrapper">

        <div class="header">

            <div class="header-left">
                <a href="userafterlogin.html" class="logo">
                    <img src="{{asset('assets/logo.png')}}" alt="Logo">
                </a>
                <a href="userafterlogin.html" class="logo logo-small">
                    <img src="{{asset('assets/logo.png')}}" alt="Logo" width="30" height="30">
                </a>
            </div>



            <ul class="nav user-menu">
                <li class="nav-item zoom-screen me-2">
                    <a href="#" class="nav-link header-nav-list win-maximize">
                        <img src="{{asset('assets/img/icons/header-icon-04.svg')}}" alt>
                    </a>
                </li>

                <li class="nav-item dropdown has-arrow new-user-menus">
                    <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                        <span class="user-img">
                            <img class="rounded-circle" src="{{asset('assets/img/profiles/avatar-01.jpg')}}" width="31"
                                alt="Ryan Taylor">
                            <div class="user-text">
                                <h6>Sourassi Bouchra</h6>
                                <p class="text-muted mb-0">Etudiant</p>
                            </div>
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="user-header">
                            <div class="avatar avatar-sm">
                                <img src="{{asset('assets/img/profiles/avatar-01.jpg')}}" alt="User Image"
                                    class="avatar-img rounded-circle">
                            </div>
                            <div class="user-text">
                                <h6>Sourassi Bouchra</h6>
                                <p class="text-muted mb-0">Etudiant</p>
                            </div>
                        </div>
                        <a class="dropdown-item" href="profileEtudiant.html">Mon Profile</a>
                        <a class="dropdown-item" href="login.html">Se Déconnecter</a>
                    </div>
                </li>

            </ul>

        </div>



        <div class="page-wrapper page-wrapper-user">
            <div class="content container-fluid">

                <div class="student-group-form">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="chercher par nom ...">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="chercher par promo ...">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="chercher par filière ...">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="search-student-btn">
                                <button type="btn" class="btn btn-primary">Chercher</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card card-table comman-shadow">
                            <div class="card-body pb-0">

                                <div class="page-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="page-title">Students</h3>
                                        </div>
                                        <div class="col-auto text-end float-end ms-auto download-grp">
                                            <a href="userafterlogin.html" class="btn btn-outline-gray me-2"><i
                                                    class="feather-list"></i></a>
                                            <a href="students-grid-user.html"
                                                class="btn btn-outline-gray me-2 active"><i
                                                    class="feather-grid "></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="student-pro-list">
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-03.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Malynne</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-04.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Levell Scott</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-05.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Minnie</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-06.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Lois A</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-07.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Calvin</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-08.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Charles Dickens</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-09.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Joe Kelley</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-4 col-md-6 d-flex">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="student-box flex-fill">
                                                        <div class="student-img">
                                                            <a href="student-details.html">
                                                                <img class="img-fluid" alt="Students Info"
                                                                    src="{{asset('assets/img/profiles/avatar-10.jpg')}}">
                                                            </a>
                                                        </div>
                                                        <div class="student-content pb-0">
                                                            <h5><a href="student-details.html">Charles Dickens</a></h5>
                                                            <h6>Student</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer>
                <p>Copyright © 2023 Alumni ENSR.</p>
            </footer>

        </div>

    </div>


    <script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>

    <script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset('assets/js/feather.min.js')}}"></script>

    <script src="{{asset('assets/plugins/slimscroll/jquery.slimscroll.min.js')}}"></script>

    <script src="{{asset('assets/plugins/datatables/datatables.min.js')}}"></script>

    <script src="{{asset('assets/js/script.js')}}"></script>
</body>



</html>