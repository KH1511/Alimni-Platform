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

    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/plugins/select2/css/select2.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>

<body>

    @if($errors->any())
        <div class="alert alert-danger"  style="margin-top:100px; margin-left:400px; margin-right:300px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif 

    <div class="main-wrapper">

        <div class="header">

            <div class="header-left">
                <a href="index.html" class="logo">
                    <img src="{{asset('assets/logo.png')}}" alt="Logo">
                </a>
                <a href="index.html" class="logo logo-small">
                    <img src="{{asset('assets/logo.png')}}" alt="Logo" width="30" height="30">
                </a>
            </div>

            <div class="menu-toggle">
                <a href="javascript:void(0);" id="toggle_btn">
                    <i class="fas fa-bars"></i>
                </a>
            </div>

            <a class="mobile_btn" id="mobile_btn">
                <i class="fas fa-bars"></i>
            </a>


            <ul class="nav user-menu">
                <li class="nav-item zoom-screen me-2">
                    <a href="#" class="nav-link header-nav-list win-maximize">
                        <img src="{{asset('assets/img/icons/header-icon-04.svg')}}" alt>
                    </a>
                </li>

                <li class="nav-item dropdown has-arrow new-user-menus">
                    <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                        <span class="user-img">
                            <img class="rounded-circle" src="{{asset('assets/img/profiles/avatar-03.jpg')}}" width="31"
                                alt="Ryan Taylor">
                            <div class="user-text">
                                <h6>Mahmoudi abdelhak</h6>
                                <p class="text-muted mb-0">Administrateur</p>
                            </div>
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="user-header">
                            <div class="avatar avatar-sm">
                                <img src="{{asset('assets/img/profiles/avatar-03.jpg')}}" alt="User Image"
                                    class="avatar-img rounded-circle">
                            </div>
                            <div class="user-text">
                                <h6>Mahmoudi abdelhak</h6>
                                <p class="text-muted mb-0">Administrateur</p>
                            </div>
                        </div>
                        <a class="dropdown-item" href="#">Mon Profile</a>
                        <a class="dropdown-item" href="login.html">Se Déconnecter</a>
                    </div>
                </li>

            </ul>

        </div>


        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title">
                            <span>Menu Principale</span>
                        </li>
                        <li class="submenu ">
                            <a href="#"><i class="feather-grid"></i> <span> Dashboard</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="#">Statistques</a></li>
                                <li><a href="#">Profile</a></li>
                            </ul>
                        </li>
                        <li class=" submenu active">
                            <a href="#"><i class="fas fa-graduation-cap"></i> <span> Etudiants</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="#">Liste des étudiants</a></li>
                                <li><a href="#" class="active">Ajouter un étudiant</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>


        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-sm-12">
                            <div class="page-sub-header">
                                <h3 class="page-title">Ajouter étudiant(e)</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="students.html">Etudiant</a></li>
                                    <li class="breadcrumb-item active">Ajouter étudiant(e)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card comman-shadow">
                            <div class="card-body">
                                <form method="POST"  action="{{Route('admin.store')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <h5 class="form-title student-info">Les informations de
                                                l'étudiant(e)<span><a href="javascript:;"><i
                                                            class="feather-more-vertical"></i></a></span></h5>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Nom <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text" name="name" placeholder="Tapez votre nom">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Prénom <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text"  name="prenom"
                                                    placeholder="Tapez votre prénom">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Sexe <span class="login-danger">*</span></label>
                                                <select class="form-control select" name="genre" id="genre">
                                                    <option value="genre">Selectionner genre</option>
                                                    <option value="Féminin">Féminin</option>
                                                    <option value="Masculin">Masculin</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms calendar-icon">
                                                <label>Date de naissancce <span class="login-danger">*</span></label>
                                                <input class="form-control" type="date"
                                                  name="dateNaissance"  placeholder="DD-MM-YYYY">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Filière </label>
                                                <select class="form-control select" name="filiere" id="filiere">
                                                    <option value="filière">Sélectionner votre filière</option>
                                                    <option value="TMW">TMW</option>
                                                    <option value="Clé">Clé-informatique</option>
                                                </select>

                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Promo <span class="login-danger">*</span></label>
                                                <select class="form-control select" name="promo" id="promo">
                                                    <option value="promo">Sélectionnez votre promo </option>
                                                    <option value="2021/2020">2021/2020</option>
                                                    <option value="2022/2021">2022/2021</option>
                                                    <option value="2023/2022">2023/2022</option>
                                                    <option value="2024/2023">2024/2023</option>
                                                    <option value="2025/2024">2025/2024</option>
                                                    <option value="2026/2025">2026/2025</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Site web personnel <span class="login-danger">*</span></label>
                                                <input class="form-control" type="url" placeholder="Coller lien ici" name="sitewebpersonnel">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Statut Actuel <span class="login-danger">*</span></label>
                                                <select class="form-control select" name="fonctionActuelle" id="fonctionActuelle">
                                                    <option value="statut">Sélectionner votre statut </option>
                                                    <option value="Etudiant">Etudiant</option>
                                                    <option value="travail">En travail</option>
                                                    <option value="autre">autre</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Ville actuelle <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Tapez votre ville" name="villeActuelle">

                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>E-Mail <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Tapez votre Email" name="email">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Télephone </label>
                                                <input class="form-control" type="text"
                                                    placeholder="Tapez votre numéro de télephone" name="telephone">
                                            </div>
                                        </div>
                                     <!--   <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Mot de passe</label>
                                                <input class="form-control" type="text"
                                                    placeholder="Taper le mot de passe" name="password">
                                            </div>
                                        </div> -->
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group students-up-files">
                                                <label>Importer votre Photo (150px X 150px)</label>
                                                <div class="uplod">
                                                    <label class="file-upload image-upbtn mb-0">
                                                        Choisir un fichier <input type="file">
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="student-submit">
                                                <input type="submit" value="Ajouter" class="btn btn-primary">
                                               
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>

    <script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset('assets/js/feather.min.js')}}"></script>

    <script src="{{asset('assets/plugins/slimscroll/jquery.slimscroll.min.js')}}"></script>

    <script src="{{asset('assets/plugins/select2/js/select2.min.js')}}"></script>

    <script src="{{asset('assets/plugins/moment/moment.min.js')}}"></script>
    <script src="{{asset('assets/js/bootstrap-datetimepicker.min.js')}}"></script>


    <script src="{{asset('assets/js/script.js')}}"></script>
</body>


</html>