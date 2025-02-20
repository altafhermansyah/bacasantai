<!-- partial:partials/_settings-panel.html -->
<div class="theme-setting-wrapper">
    <div id="settings-trigger"><i class="ti-settings"></i></div>
    <div id="theme-settings" class="settings-panel">
        <i class="settings-close ti-close"></i>
        <p class="settings-heading">SIDEBAR SKINS</p>
        <div class="sidebar-bg-options selected" id="sidebar-light-theme">
            <div class="img-ss rounded-circle bg-light border me-3"></div>Light
        </div>
        <div class="sidebar-bg-options" id="sidebar-dark-theme">
            <div class="img-ss rounded-circle bg-dark border me-3"></div>Dark
        </div>
        <p class="settings-heading mt-2">HEADER SKINS</p>
        <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
        </div>
    </div>
</div>
<!-- partial -->
<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item <?= $this->request->getPath() == '/' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= $this->Url->build('/') ?>">
                <i class="mdi mdi-newspaper menu-icon"></i>
                <span class="menu-title">Articles</span>
            </a>
        </li>
        <li class="nav-item  <?= $this->request->getPath() == '/tags' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= $this->Url->build('/tags') ?>">
                <i class="mdi mdi-tag menu-icon"></i>
                <span class="menu-title">Tags</span>
            </a>
        </li>
        <li class="nav-item  <?= $this->request->getPath() == '/myarticle' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Articles', 'action' => 'myarticle']) ?>">
                <i class="mdi mdi-file-document menu-icon"></i>
                <span class="menu-title">My Article</span>
            </a>
        </li>
    </ul>
</nav>
<!-- partial -->
