<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Profile</title>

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

    <div class="main-wrapper">

        <div class="header">

            <div class="header-left">
                <a href="userafterlogin.html" class="logo">
                    <img src="{{asset('assets/img/logo.png')}}" alt="Logo">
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
                                <h6>Amina Alaoui</h6>
                                <p class="text-muted mb-0">Etudiant(e)</p>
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
                                <h6>Amina Alaoui</h6>
                                <p class="text-muted mb-0">Etudiant(e)</p>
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

                <div class="page-header">
                    <div class="row">
                        <div class="col">
                            <h3 class="page-title">Profile</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item "><a href=" "><i
                                            class="fas fa-arrow-left"></i> Acceuil</a>
                                </li>

                            </ul>

                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="profile-header">
                            <div class="row align-items-center">
                                <div class="col-auto profile-image">
                                    <a href="#">
                                        <img class="rounded-circle" alt="User Image"
                                            src="{{asset('assets/img/profiles/avatar-01.jpg')}}">
                                    </a>
                                </div>
                                <div class="col ms-md-n2 profile-user-info">
                                    <h4 class="user-name mb-0"> {{$profile->prenom}} {{$profile->name}}</h4>
                                    <h6 class="text-muted">{{$profile->fonctionActuelle}}</h6>
                                    <div class="user-Location"><i class="fas fa-map-marker-alt"></i> ENS RABAT</div>
                                </div>
                                <div class="col-auto profile-btn">
                                    <a href="#per_details_tab" class="btn btn-primary">
                                        Modifier
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="profile-menu">
                            <ul class="nav nav-tabs nav-tabs-solid">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab"
                                        href="#per_details_tab">Informations</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#password_tab">Mot de passe </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content profile-tab-cont">

                            <div class="tab-pane fade show active" id="per_details_tab">

                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card comman-shadow">
                                            <div class="card-body">
                                                <form  method="POST" action="{{Route('admin.update',$profile->id)}}" >
                                                    @csrf
                                                    @METHOD('PUT')
                                                   
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <h5 class="form-title student-info">Informations
                                                                <span><a href="javascript:;"><i
                                                                            class="feather-more-vertical"></i></a></span>
                                                            </h5>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Nom <span class="login-danger">*</span></label>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Tapez votre nom" name="name"
                                                                    value="{{$profile->name}}">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Prénom <span
                                                                        class="login-danger">*</span></label>
                                                                <input class="form-control" type="text" name="prenom"
                                                                    placeholder="Tapez votre prénom"
                                                                    value="{{$profile->prenom}}">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Sexe <span class="login-danger">*</span></label>
                                                                <select class="form-control select" name="genre">
                                                                    <option>{{$profile->genre}}</option>
                                                                    <option>Féminin</option>
                                                                    <option>Masculin</option>

                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms calendar-icon">
                                                                <label>Date de naissancce <span
                                                                        class="login-danger">*</span></label>
                                                                <input class="form-control" type="date" name="dateNaissance"
                                                                    placeholder="DD/MM/YYYY" value="{{$profile->dateNaissance}}">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Filière </label>
                                                                <select class="form-control select" name="filiere">
                                                                    <option value="">{{$profile->filiere}}</option>
                                                                    <option value="">TMW</option>
                                                                    <option value="">Clé-informatique</option>
                                                                </select>

                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Promo <span class="login-danger">*</span></label>
                                                                <select class="form-control select" name="promo">
                                                                    <option>{{$profile->promo}}</option>
                                                                    <option>2021/2020</option>
                                                                    <option>2022/2021</option>
                                                                    <option>2023/2022</option>
                                                                    <option>2024/2023</option>
                                                                    <option>2025/2024</option>
                                                                    <option>2026/2025</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Site web personnel<span
                                                                        class="login-danger">*</span></label>
                                                                <input class="form-control" type="url"
                                                                    placeholder="Coller lien ici" value="{{$profile->sitewebpersonnel}}"
                                                                    name="sitewebpersonnel">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Statut Actuel <span
                                                                        class="login-danger">*</span></label>
                                                                <select class="form-control select" name="fonctionActuelle">
                                                                    <option>{{$profile->fonctionActuelle}}</option>
                                                                    <option>Etudiant</option>
                                                                    <option>En travail</option>
                                                                    <option>autre</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Ville actuelle <span
                                                                        class="login-danger">*</span></label>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Tapez votre ville" 
                                                                    name="villeActuelle"
                                                                    value="{{$profile->villeActuelle}}">

                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>E-Mail <span
                                                                        class="login-danger">*</span></label>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Tapez votre Email"
                                                                    name="email"
                                                                    value="{{$profile->email}}">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>Télephone </label>
                                                                <input class="form-control" type="text"
                                                                     name="telephone"
                                                                    placeholder="Tapez votre numéro de télephone"
                                                                    value="{{$profile->telephone}}">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group local-forms">
                                                                <label>A props </label>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Si vous avez quelque chose à ajouter ...">
                                                            </div>
                                                        </div>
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
                                                                <input type="submit" value="Enregistrer" class="btn btn-primary">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div id="password_tab" class="tab-pane fade">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Changer Mot de passe</h5>
                                        <div class="row">
                                            <div class="col-md-10 col-lg-6">
                                                <form>
                                                    <div class="form-group">
                                                        <label>Ancien mot de passe</label>
                                                        <input type="password" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nouveau mot de passe</label>
                                                        <input type="password" class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Confirmer mot de passe</label>
                                                        <input type="password" class="form-control">
                                                    </div>
                                                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                                                </form>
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

    <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>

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