<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const logoUrl = '/dist/img/AdminLTELogo.png'
const userImgUrl = '/dist/img/user2-160x160.jpg'

const page = usePage()
const menus = page.props.menus
const translations = page.props.translations
</script>
<template>

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" :src="logoUrl" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <Link class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></Link>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <Link href="index3.html" class="nav-link">{{ translations.home }}</Link>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <Link href="#" class="nav-link">{{ translations.contact }}</Link>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <Link class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </Link>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>


      <li class="nav-item">
        <Link class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </Link>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <Link href="index3.html" class="brand-link">
      <img :src="logoUrl" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">{{ translations.app_name }}</span>
    </Link>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img :src="userImgUrl" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <Link href="#" class="d-block">Alexander Pierce</Link>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column"
          data-widget="treeview"
          role="menu"
          data-accordion="false">

          <li
              v-for="menu in menus"
              :key="menu.key"
              class="nav-item"
              :class="{ 'menu-open': menu.children }"
          >

              <Link
                  v-if="!menu.children"
                  :href="route(menu.route)"
                  class="nav-link"
              >
                  <i :class="['nav-icon', menu.icon]"></i>

                  <p>{{ menu.title }}</p>
              </Link>

              <a
                  v-else
                  href="#"
                  class="nav-link"
              >
                  <i :class="['nav-icon', menu.icon]"></i>

                  <p>
                      {{ menu.title }}
                      <i class="right fas fa-angle-left"></i>
                  </p>
              </a>

              <ul
                  v-if="menu.children"
                  class="nav nav-treeview"
              >
                  <li
                      v-for="child in menu.children"
                      :key="child.key"
                      class="nav-item"
                  >
                      <Link
                          :href="route(child.route)"
                          class="nav-link"
                      >
                          <i :class="['nav-icon', child.icon]"></i>
                          <p>{{ child.title }}</p>
                      </Link>
                  </li>
              </ul>

          </li>

      </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

</template>