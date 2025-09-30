<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Etudiant</title>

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

<!-------------------------------------------------------------------------------->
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
                                <li><a href="">Statistques</a></li>
                                <li><a href="#">Profile</a></li>
                            </ul>
                        </li>
                        <li class=" submenu active">
                            <a href="#"><i class="fas fa-graduation-cap"></i> <span> Etudiants</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{Route('admin.index')}}" class="active">Liste des étudiants</a></li>
                                <li><a href="{{Route('ajouterEtudiant')}}">Ajouter un étudiant</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!------------------------------------------------------------------------------------------->

        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-sub-header">
                                <h3 class="page-title">Etudiants</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="students.html">Etudiants</a></li>
                                    <li class="breadcrumb-item active">Liste des étudiants</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-sm-12">
                        <div class="card card-table comman-shadow">
                            <div class="card-body">

                                <div class="page-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="page-title">Etudiants</h3>
                                        </div>
                                        <div class="col-auto text-end float-end ms-auto download-grp">
                                            <a href="students.html" class="btn btn-outline-gray me-2 active"><i
                                                    class="feather-list"></i></a>
                                            <a href="students-grid.html" class="btn btn-outline-gray me-2"><i
                                                    class="feather-grid"></i></a>
                                            <a href="#" class="btn btn-outline-primary me-2"><i
                                                    class="fas fa-download"></i> Importer</a>
                                            <a href="add-student.html" class="btn btn-primary"><i
                                                    class="fas fa-plus"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table
                                        class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                                        <thead class="student-thread">
                                            <tr>
                                                <th>
                                                    <div class="form-check check-tables">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="something">
                                                    </div>
                                                </th>
                                               
                                                <th>Prenom</th>
                                                <th>Nom</th>
                                                <th>Promotion</th>
                                                <th>Filière</th>
                                                <th>Genre</th>
                                                <th>Site web personnel</th>
                                                <th>Télephone</th>
                                                <th>Email</th>
                                                <th class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($etudiants as $etudiant)
                                            
                                            <tr>
                                                <td>
                                                    <div class="form-check check-tables">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="something">
                                                    </div>
                                                </td>
                                                
                                            
                                                <td>{{$etudiant->prenom}}</td>
                                                <td> {{$etudiant->name}}</td>
                                                <td>{{$etudiant->promo}}</td>
                                                <td>{{$etudiant->filiere}}</td>
                                                <td>{{$etudiant->genre}}</td>
                                                <td>{{$etudiant->sitewebpersonnel}}</td>
                                                <td>{{$etudiant->telephone}}</td>
                                                <td>{{$etudiant->email}}</td>
                                                <td class="text-end">
                                                    <div class="actions ">
                                                        <a href="{{Route('admin.show',$etudiant->id)}}"
                                                            class="btn btn-sm bg-success-light me-2 ">
                                                            <i class="feather-eye"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" onclick="deletestudent({{$etudiant->id}})"
                                                            class="btn btn-sm bg-success-light me-2 ">
                                                            <i class="feather-trash-2"></i>
                                                        </a>
                                                        <a href="{{Route('admin.edit',$etudiant->id)}}" class="btn btn-sm bg-danger-light">
                                                            <i class="feather-edit"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>
                                                
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>

    </div>

    <!------------------------------------------------------------------------------------->
    <div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Supprimer Etudiant</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Voulez-vous vraiment supprimer cet Etudiant ?</p>
              <small class="font-weight-bold" style="color:#edb200;">
                  <i class="fas fa-exclamation-triangle"></i>
                  Cette action ne peut pas être annulée !
              </small>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <form id="deleteStudentForm" method="POST" action="{{Route('admin.destory',$etudiant->id)}}">
                  @csrf
                  
                  
                  <input type="submit" value="Supprimer" class="btn btn-danger">
                </form>
                
              </div>
            </div>
            
          </div>
        </div>
      </div>
      

    
      <script>
        
        function deletestudent(){
            $('#deleteStudentModal').modal('toggle');
            $('#deleteStudentForm').attr('action',"/admin/"+id)
        }
      </script>

    <script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>

    <script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{asset('assets/js/feather.min.js')}}"></script>

    <script src="{{asset('assets/plugins/slimscroll/jquery.slimscroll.min.js')}}"></script>

    <script src="{{asset('assets/plugins/datatables/datatables.min.js')}}"></script>

    <script src="{{asset('assets/js/script.js')}}"></script>

   
</body>


</html>

