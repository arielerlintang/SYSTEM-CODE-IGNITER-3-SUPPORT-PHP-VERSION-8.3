<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Template Admin">
    <meta name="author" content="Arif Nur Rohman, Ariel Erlintang">
    <title>Admin - Company Name</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.3.6/css/dataTables.bootstrap5.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <meta name="theme-color" content="#712cf9">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem
            }
        }

        .b-example-divider {
            width: 100%;
            height: 3rem;
            background-color: #0000001a;
            border: solid rgba(0, 0, 0, .15);
            border-width: 1px 0;
            box-shadow: inset 0 .5em 1.5em #0000001a, inset 0 .125em .5em #00000026
        }

        .b-example-vr {
            flex-shrink: 0;
            width: 1.5rem;
            height: 100vh
        }

        .bi {
            vertical-align: -.125em;
            fill: currentColor
        }

        .nav-scroller {
            position: relative;
            z-index: 2;
            height: 2.75rem;
            overflow-y: hidden
        }

        .nav-scroller .nav {
            display: flex;
            flex-wrap: nowrap;
            padding-bottom: 1rem;
            margin-top: -1px;
            overflow-x: auto;
            text-align: center;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch
        }

        .btn-bd-primary {
            --bd-violet-bg: #712cf9;
            --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
            --bs-btn-font-weight: 600;
            --bs-btn-color: var(--bs-white);
            --bs-btn-bg: var(--bd-violet-bg);
            --bs-btn-border-color: var(--bd-violet-bg);
            --bs-btn-hover-color: var(--bs-white);
            --bs-btn-hover-bg: #6528e0;
            --bs-btn-hover-border-color: #6528e0;
            --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
            --bs-btn-active-color: var(--bs-btn-hover-color);
            --bs-btn-active-bg: #5a23c8;
            --bs-btn-active-border-color: #5a23c8
        }

        .bd-mode-toggle {
            z-index: 1500
        }

        .bd-mode-toggle .bi {
            width: 1em;
            height: 1em
        }

        .bd-mode-toggle .dropdown-menu .active .bi {
            display: block !important
        }
        .bi {
          display: inline-block;
          width: 1rem;
          height: 1rem;
      }

/*
 * Sidebar
 */

 @media (min-width: 768px) {
  .sidebar .offcanvas-lg {
    position: -webkit-sticky;
    position: sticky;
    top: 48px;
}
.navbar-search {
    display: block;
}
}

.sidebar .nav-link {
  font-size: .875rem;
  font-weight: 500;
}

.sidebar .nav-link.active {
  color: #2470dc;
}

.sidebar-heading {
  font-size: .75rem;
}

/*
 * Navbar
 */

 .navbar-brand {
  padding-top: .75rem;
  padding-bottom: .75rem;
  background-color: rgba(0, 0, 0, .25);
  box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
}

.navbar .form-control {
  padding: .75rem 1rem;
}
</style>
</head>

<body> 
    <header class="navbar sticky-top bg-success flex-md-nowrap p-0 shadow"> <a
        class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Nama Aplikasi</a>
        <ul class="navbar-nav flex-row d-md-none">
            <li class="nav-item text-nowrap">

            </li>
            <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu"
                aria-expanded="false" aria-label="Toggle navigation"> 
                <i class="bi bi-list"></i>
            </button> </li>
        </ul>

    </header>
    <div class="container-fluid">
        <div class="row">
            <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
                <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu"
                aria-labelledby="sidebarMenuLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="sidebarMenuLabel">Company name</h5> <button type="button"
                    class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"
                    aria-label="Close"></button>
                </div>
                <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">

                    <ul class="nav flex-column m-0 p-0">
                        <p class="text-center m-0 p-0">
                            <img src="https://www.svgrepo.com/show/327465/person-circle.svg" width="75" class="p-0 m-0">
                        </p>    
                        <h6 class="text-center">Administrator</h6>
                    </ul>
                    <ul class="nav flex-column">
                     <li class="nav-item">
                       <a class="nav-link d-flex align-items-center gap-2 active"
                       aria-current="page" href="#">
                       <i class="bi bi-house"></i>
                       Dashboard
                   </a>
               </li>
               <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href=""> 
                <i class="bi bi-tags"></i>
                Kategori
            </a> 
        </li>
        <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="#"> 
            <i class="bi bi-box"></i>
            Produk
        </a> 
    </li>



    <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2" href="#"> 
            <i class="bi bi-filter"></i>
            Laporan
        </a> 
    </li>
</ul>
<hr class="my-3">
<ul class="nav flex-column mb-auto">
    <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="#"> 
        <i class="bi bi-person-circle"></i> Akun
    </a>
</li>
<li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="#"> 
    <i class="bi bi-box-arrow-right"></i> Sign out
</a> 
</li>
</ul>
</div>
</div>
</div>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="card mt-3">
        <div class="card-header bg-success">
            <h6 class="text-white">Data kategori</h6>
        </div>
        <div class="card-body table-responsive">
            <table  class="table table-bordered table-sm" id="example">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama</th>
                        
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Celana</td> 
                        <td>
                            <a href="#" class="btn btn-warning btn-sm">Ubah</a>
                            <a href="#" class="btn btn-danger btn-sm " onclick="return confirm('anda yakin ?')">Hapus</a>
                        </td>
                    </tr>

                </tbody>
            </table>
            <a href="" class="btn btn-primary">Tambah</a>
        </div>
    </div>
</main>
</div>
</div>
<script src="/docs/5.3/dist/js/bootstrap.bundle.min.js"
integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
class="astro-vvvwv3sm"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.2/dist/chart.umd.js"
integrity="sha384-eI7PSr3L1XLISH8JdDII5YN/njoSsxfbrkCTnJrzXt+ENP5MOVBxD+l6sEG4zoLp" crossorigin="anonymous"
class="astro-vvvwv3sm"></script>
<script src="dashboard.js" class="astro-vvvwv3sm"></script>
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap5.js"></script>
<script>
  new DataTable('#example');
</script>
</body>
</html>
