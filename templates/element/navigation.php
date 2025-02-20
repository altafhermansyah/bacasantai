    <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
            <div class="me-3">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
                    <span class="icon-menu"></span>
                </button>
            </div>
            <div>
                <a class="navbar-brand brand-logo" href="<?= $this->Url->build('/') ?>">
                    <img src="<?= $this->Url->webroot('images/logo.svg') ?>" alt="logo" />
                </a>
                <a class="navbar-brand brand-logo-mini" href="<?= $this->Url->build('/') ?>">
                    <img src="<?= $this->Url->webroot('images/logo-mini.svg') ?>" alt="logo" />
                </a>
            </div>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-top">
            <ul class="navbar-nav">
                <li class="nav-item font-weight-semibold d-none d-lg-block ms-0">
                    <?php if ($this->request->getAttribute('identity')) { ?>
                        <h1 class="welcome-text">Selamat Datang, <span class="text-black fw-bold"><?= $this->request->getAttribute('identity')->email ?></span></h1>
                    <?php } else { ?>
                        <h1 class="welcome-text">Selamat Datang, <span class="text-black fw-bold">Anomali</span></h1>
                    <?php } ?>
                    <h3 class="welcome-sub-text">Baca Santai, Tambah Wawasan!</h3>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if ($this->request->getAttribute('identity')) { ?>
                    <?= $this->Html->link('<i class="mdi mdi-plus btn-icon-prepend"></i> New Article', ['action' => 'add'], ['class' => 'nav-item btn btn-primary btn-rounded btn-icon-text m-3 d-flex align-items-center', 'escape' => false]) ?>

                    <li class="nav-item dropdown d-none d-lg-block user-dropdown">
                        <a class="nav-link fs-6 text-center" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-account-outline"></i>
                            <?php if ($this->request->getAttribute('identity')) { ?>
                                <p><?= $this->request->getAttribute('identity')->email ?></p>
                            <?php } else { ?>
                                <p>Anomali</p>
                            <?php } ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                            <div class="dropdown-header text-center">
                                <?php if ($this->request->getAttribute('identity')) { ?>
                                    <p class="mb-1 mt-3 font-weight-semibold"><?= $this->request->getAttribute('identity')->email ?></p>
                                <?php } else { ?>
                                    <p class="mb-1 mt-3 font-weight-semibold">Anomali</p>
                                <?php } ?>
                            </div>
                            <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Articles', 'action' => 'myarticle']) ?>"><i class="dropdown-item-icon mdi mdi-file-document text-primary me-2"></i> My Article</a>
                            <?= $this->Html->link('<i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i> Sign Out', ['controller' => 'users', 'action' => 'logout'], ['class' => 'dropdown-item', 'escape' => false]) ?>

                        </div>
                    </li>
                <?php } else { ?>
                    <div class="nav-item d-flex">
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn btn-primary btn-rounded btn-fw me-2 d-flex align-items-center">
                            <i class="mdi mdi-login me-2"></i>
                            <div>Login</div>
                        </a>
                        <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'add']) ?>" class="btn btn-primary btn-rounded btn-fw me-2 d-flex align-items-center">
                            <i class="mdi mdi-account-plus me-2"></i>
                            <div>Register</div>
                        </a>
                    </div>
                <?php } ?>
            </ul>
            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
                <span class="mdi mdi-menu"></span>
            </button>
        </div>
    </nav>
